<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

/**
 * Mengelola data PETUGAS saja (bukan admin, bukan anggota).
 * Petugas disimpan di tabel `users` dengan role_id = ROLE_PETUGAS.
 */
class PetugasController extends Controller
{
    /**
     * ID role "petugas" di tabel roles.
     * SESUAIKAN dengan data kamu.
     */
    private const ROLE_PETUGAS = 2;

    public function index(Request $request)
    {
        $q = $request->input('q');

        $petugas = $this->query()
            ->when($q, function ($query, $q) {
                // Dikelompokkan supaya orWhere tidak merusak kondisi role_id
                return $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $totalPetugas  = $this->query()->count();
        $totalAktif    = $this->query()->where('status', 'active')->count();
        $totalNonaktif = $totalPetugas - $totalAktif;

        return view('petugas.index', compact('petugas', 'q', 'totalPetugas', 'totalAktif', 'totalNonaktif'));
    }

    /**
     * Tambah petugas = insert 1 baris ke tabel users dengan role_id petugas.
     */
    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        DB::table('users')->insert([
            'name'       => $request->name,
            'email'      => strtolower(trim($request->email)),
            'password'   => bcrypt($request->password),
            'role_id'    => self::ROLE_PETUGAS,
            'status'     => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        // Hanya akun petugas yang boleh diubah lewat halaman ini
        abort_if(! $this->query()->where('id', $id)->exists(), 404);

        $request->validate($this->rules($id), $this->messages());

        // Cegah akun yang sedang login menonaktifkan dirinya sendiri
        if ($id === (int) Auth::id() && $request->status === 'inactive') {
            return back()->withInput()->withErrors([
                'status' => 'Kamu tidak bisa menonaktifkan akunmu sendiri.',
            ]);
        }

        $data = [
            'name'       => $request->name,
            'email'      => strtolower(trim($request->email)),
            'status'     => $request->status,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        // role_id tetap dikunci lewat query() sehingga tidak bisa berubah
        $this->query()->where('id', $id)->update($data);

        return redirect()->route('petugas.index')->with('success', 'Data petugas berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        if ($id === (int) Auth::id()) {
            return redirect()->route('petugas.index')
                ->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        abort_if(! $this->query()->where('id', $id)->exists(), 404);

        try {
            $this->query()->where('id', $id)->delete();
        } catch (QueryException $e) {
            // Biasanya karena akun masih terpakai di tabel lain (mis. transaksi)
            return redirect()->route('petugas.index')
                ->with('error', 'Petugas tidak dapat dihapus karena masih memiliki data terkait. Nonaktifkan saja akunnya.');
        }

        return redirect()->route('petugas.index')->with('success', 'Petugas berhasil dihapus!');
    }

    /**
     * Query dasar: hanya user ber-role petugas.
     */
    private function query()
    {
        return DB::table('users')->where('role_id', self::ROLE_PETUGAS);
    }

    /**
     * Aturan validasi. Password wajib saat tambah, opsional saat edit.
     */
    private function rules(?int $id = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:6'],
            'status'   => ['required', 'in:active,inactive'],
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'     => 'Nama lengkap wajib diisi.',
            'name.string'       => 'Nama lengkap harus berupa teks.',
            'name.max'          => 'Nama lengkap maksimal 255 karakter.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'email.max'         => 'Email maksimal 255 karakter.',
            'email.unique'      => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.string'   => 'Password harus berupa teks.',
            'password.min'      => 'Password minimal 6 karakter.',
            'status.required'   => 'Status wajib dipilih.',
            'status.in'         => 'Status harus Active atau Inactive.',
        ];
    }
}