<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
    /** Awalan nomor kartu anggota, hasilnya mis. KRT-0001, KRT-0002, ... */
    private const PREFIX_KARTU = 'KRT-';

    public function index(Request $request)
    {
        $q = $request->input('q');

        // Melakukan join ke tabel users untuk mengambil nama pengguna
        $anggotaList = DB::table('anggota')
            ->leftJoin('users', 'anggota.user_id', '=', 'users.id')
            ->select('anggota.*', 'users.name as nama_user', 'users.email as email_user')
            ->when($q, function ($query, $q) {
                // Dikelompokkan supaya orWhere tidak merusak kondisi lain
                return $query->where(function ($sub) use ($q) {
                    $sub->where('users.name', 'like', '%' . $q . '%')
                        ->orWhere('anggota.nomor_kartu_anggota', 'like', '%' . $q . '%')
                        ->orWhere('anggota.nomor_telepon', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('anggota.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.index', compact('anggotaList', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        // Cek apakah user dengan nama tersebut sudah ada di tabel users
        $user = DB::table('users')->where('name', $request->nama_user)->first();

        // Satu pengguna hanya boleh terdaftar sebagai anggota satu kali
        if ($user && DB::table('anggota')->where('user_id', $user->id)->exists()) {
            return back()->withInput()->withErrors([
                'nama_user' => 'Pengguna dengan nama ini sudah terdaftar sebagai anggota.',
            ]);
        }

        $nomorKartu = null;

        DB::transaction(function () use ($request, $user, &$nomorKartu) {
            // Jika user belum ada, buat otomatis
            $userId = $user
                ? $user->id
                : DB::table('users')->insertGetId([
                    'name' => $request->nama_user,
                    'email' => strtolower(str_replace(' ', '', $request->nama_user)) . rand(100, 999) . '@library.com',
                    'password' => bcrypt('password123'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            // Nomor kartu dibuat otomatis (di dalam transaksi supaya aman dari bentrok)
            $nomorKartu = $this->generateNomorKartu();

            // Simpan ke tabel anggota menggunakan user_id
            DB::table('anggota')->insert([
                'user_id' => $userId,
                'nomor_kartu_anggota' => $nomorKartu,
                'nomor_telepon' => $request->nomor_telepon,
                'alamat' => $request->alamat,
                'maksimal_peminjaman' => $request->maksimal_peminjaman,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan dengan nomor kartu ' . $nomorKartu . '.');
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->rules(), $this->messages());

        $anggota = DB::table('anggota')->where('id', $id)->first();
        abort_if(!$anggota, 404);

        DB::transaction(function () use ($request, $id, $anggota) {
            // Update nama di tabel users
            DB::table('users')->where('id', $anggota->user_id)->update([
                'name' => $request->nama_user,
                'updated_at' => now(),
            ]);

            // Update data anggota (nomor kartu TIDAK diubah, sekali dibuat tetap)
            DB::table('anggota')->where('id', $id)->update([
                'nomor_telepon' => $request->nomor_telepon,
                'alamat' => $request->alamat,
                'maksimal_peminjaman' => $request->maksimal_peminjaman,
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('anggota')->where('id', $id)->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }

    /**
     * Buat nomor kartu berikutnya: KRT-0001, KRT-0002, dst.
     * Mengambil angka terbesar dari nomor yang ada lalu menambah 1.
     * Harus dipanggil di dalam DB::transaction().
     */
    private function generateNomorKartu(): string
    {
        $terbesar = DB::table('anggota')
            ->where('nomor_kartu_anggota', 'like', self::PREFIX_KARTU . '%')
            ->lockForUpdate()
            ->pluck('nomor_kartu_anggota')
            ->map(fn ($nomor) => preg_match('/(\d+)$/', $nomor, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return self::PREFIX_KARTU . str_pad($terbesar + 1, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Aturan validasi (dipakai store & update).
     * Nomor kartu tidak ada di sini karena dibuat otomatis oleh sistem.
     */
    private function rules(): array
    {
        return [
            'nama_user'           => ['required', 'string', 'max:255'],
            'nomor_telepon'       => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'alamat'              => ['nullable', 'string', 'max:500'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_user.required'           => 'Nama anggota wajib diisi.',
            'nama_user.string'             => 'Nama anggota harus berupa teks.',
            'nama_user.max'                => 'Nama anggota maksimal 255 karakter.',
            'nomor_telepon.string'         => 'Nomor telepon harus berupa teks.',
            'nomor_telepon.max'            => 'Nomor telepon maksimal 20 karakter.',
            'nomor_telepon.regex'          => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + dan -.',
            'alamat.string'                => 'Alamat harus berupa teks.',
            'alamat.max'                   => 'Alamat maksimal 500 karakter.',
            'maksimal_peminjaman.required' => 'Maksimal peminjaman wajib diisi.',
            'maksimal_peminjaman.integer'  => 'Maksimal peminjaman harus berupa angka.',
            'maksimal_peminjaman.min'      => 'Maksimal peminjaman minimal 1 buku.',
            'maksimal_peminjaman.max'      => 'Maksimal peminjaman tidak boleh lebih dari 20 buku.',
        ];
    }
}