<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AnggotaController extends Controller
{
    /** Awalan nomor kartu anggota, hasilnya mis. KRT-0001, KRT-0002, ... */
    private const PREFIX_KARTU = 'KRT-';

    /**
     * ID role "anggota" di tabel roles.
     * SESUAIKAN dengan data kamu.
     */
    private const ROLE_ANGGOTA = 3;

    public function index(Request $request)
    {
        $q = $request->input('q');

        $anggotaList = DB::table('anggota')
            ->join('users', 'anggota.user_id', '=', 'users.id')
            ->select(
                'anggota.*',
                'users.name as nama_user',
                'users.email as email_user',
                'users.status as status_user'
            )
            ->when($q, function ($query, $q) {
                return $query->where(function ($sub) use ($q) {
                    $sub->where('users.name', 'like', '%' . $q . '%')
                        ->orWhere('users.email', 'like', '%' . $q . '%')
                        ->orWhere('anggota.nomor_kartu_anggota', 'like', '%' . $q . '%')
                        ->orWhere('anggota.nomor_telepon', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('anggota.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.index', compact('anggotaList', 'q'));
    }

    /**
     * Tambah anggota = insert ke 2 tabel sekaligus dalam satu transaksi:
     *  1) users   -> akun login (nama, email, password, role anggota, status)
     *  2) anggota -> biodata (nomor kartu, telepon, alamat, maks. pinjam)
     */
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        $nomorKartu = null;

        DB::transaction(function () use ($request, &$nomorKartu) {
            // 1) Tabel users
            $userId = DB::table('users')->insertGetId([
                'name'       => $request->nama_user,
                'email'      => strtolower(trim($request->email)),
                'password'   => bcrypt($request->password),
                'role_id'    => self::ROLE_ANGGOTA,
                'status'     => $request->status,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Nomor kartu dibuat otomatis (di dalam transaksi supaya aman dari bentrok)
            $nomorKartu = $this->generateNomorKartu();

            // 2) Tabel anggota (biodata), terhubung lewat user_id
            DB::table('anggota')->insert([
                'user_id'             => $userId,
                'nomor_kartu_anggota' => $nomorKartu,
                'nomor_telepon'       => $request->nomor_telepon,
                'alamat'              => $request->alamat,
                'maksimal_peminjaman' => $request->maksimal_peminjaman,
                'created_at'          => now(),
                'updated_at'          => now(),
            ]);
        });

        return redirect()->route('anggota.index')
            ->with('success', 'Anggota berhasil ditambahkan dengan nomor kartu ' . $nomorKartu . '.');
    }

    public function update(Request $request, $id)
    {
        $anggota = DB::table('anggota')->where('id', $id)->first();
        abort_if(!$anggota, 404);

        // Email harus unik, kecuali milik akun anggota ini sendiri
        $request->validate($this->rules($anggota->user_id), $this->messages());

        DB::transaction(function () use ($request, $id, $anggota) {
            // Update akun di tabel users
            $userData = [
                'name'       => $request->nama_user,
                'email'      => strtolower(trim($request->email)),
                'status'     => $request->status,
                'updated_at' => now(),
            ];

            if ($request->filled('password')) {
                $userData['password'] = bcrypt($request->password);
            }

            DB::table('users')->where('id', $anggota->user_id)->update($userData);

            // Update biodata di tabel anggota (nomor kartu TIDAK diubah)
            DB::table('anggota')->where('id', $id)->update([
                'nomor_telepon'       => $request->nomor_telepon,
                'alamat'              => $request->alamat,
                'maksimal_peminjaman' => $request->maksimal_peminjaman,
                'updated_at'          => now(),
            ]);
        });

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    /**
     * Hapus anggota = hapus biodata (anggota) lalu akunnya (users).
     */
    public function destroy($id)
    {
        $anggota = DB::table('anggota')->where('id', $id)->first();
        abort_if(!$anggota, 404);

        try {
            DB::transaction(function () use ($id, $anggota) {
                DB::table('anggota')->where('id', $id)->delete();

                // Hanya hapus akun jika memang akun anggota
                DB::table('users')
                    ->where('id', $anggota->user_id)
                    ->where('role_id', self::ROLE_ANGGOTA)
                    ->delete();
            });
        } catch (QueryException $e) {
            // Biasanya karena anggota masih punya data peminjaman (foreign key)
            return redirect()->route('anggota.index')
                ->with('error', 'Anggota tidak dapat dihapus karena masih memiliki data terkait (mis. peminjaman).');
        }

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }

    /**
     * Buat nomor kartu berikutnya: KRT-0001, KRT-0002, dst.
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
     * $userId diisi saat edit supaya email milik sendiri tidak dianggap duplikat.
     * Password wajib saat tambah, opsional saat edit.
     */
    private function rules(?int $userId = null): array
    {
        return [
            'nama_user'           => ['required', 'string', 'max:255'],
            'email'               => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'password'            => [$userId ? 'nullable' : 'required', 'string', 'min:6'],
            'status'              => ['required', Rule::in(['active', 'inactive'])],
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
            'email.required'               => 'Email wajib diisi.',
            'email.email'                  => 'Format email tidak valid.',
            'email.max'                    => 'Email maksimal 255 karakter.',
            'email.unique'                 => 'Email sudah terdaftar.',
            'password.required'            => 'Password wajib diisi.',
            'password.string'              => 'Password harus berupa teks.',
            'password.min'                 => 'Password minimal 6 karakter.',
            'status.required'              => 'Status wajib dipilih.',
            'status.in'                    => 'Status harus Active atau Inactive.',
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