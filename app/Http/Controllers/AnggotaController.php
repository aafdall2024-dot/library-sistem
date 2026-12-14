<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnggotaController extends Controller
{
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

        DB::transaction(function () use ($request, $user) {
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

            // Simpan ke tabel anggota menggunakan user_id
            DB::table('anggota')->insert([
                'user_id' => $userId,
                'nomor_kartu_anggota' => $request->nomor_kartu_anggota,
                'nomor_telepon' => $request->nomor_telepon,
                'alamat' => $request->alamat,
                'maksimal_peminjaman' => $request->maksimal_peminjaman,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->rules($id), $this->messages());

        $anggota = DB::table('anggota')->where('id', $id)->first();
        abort_if(!$anggota, 404);

        DB::transaction(function () use ($request, $id, $anggota) {
            // Update nama di tabel users
            DB::table('users')->where('id', $anggota->user_id)->update([
                'name' => $request->nama_user,
                'updated_at' => now(),
            ]);

            // Update data anggota
            DB::table('anggota')->where('id', $id)->update([
                'nomor_kartu_anggota' => $request->nomor_kartu_anggota,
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
     * Aturan validasi (dipakai store & update).
     */
    private function rules($id = null): array
    {
        return [
            'nama_user'           => ['required', 'string', 'max:255'],
            'nomor_kartu_anggota' => ['required', 'string', 'max:30', 'unique:anggota,nomor_kartu_anggota' . ($id ? ',' . $id : '')],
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
            'nomor_kartu_anggota.required' => 'Nomor kartu anggota wajib diisi.',
            'nomor_kartu_anggota.string'   => 'Nomor kartu anggota harus berupa teks.',
            'nomor_kartu_anggota.max'      => 'Nomor kartu anggota maksimal 30 karakter.',
            'nomor_kartu_anggota.unique'   => 'Nomor kartu anggota sudah terdaftar.',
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