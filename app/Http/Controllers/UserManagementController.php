<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserManagementController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        // Gunakan tabel 'users'
        $users = DB::table('users')
            ->when($q, function ($query, $q) {
                // Dikelompokkan supaya orWhere tidak merusak kondisi lain
                return $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%' . $q . '%')
                        ->orWhere('email', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', compact('users', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        DB::table('users')->insert([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role_id' => 2, // Sesuaikan role default (misal 2 untuk petugas/member)
            'status' => $request->status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan!');
    }

    public function update(Request $request, int $id)
    {
        $request->validate($this->rules($id), $this->messages());

        abort_if(!DB::table('users')->where('id', $id)->exists(), 404);

        // Cegah admin menonaktifkan akunnya sendiri (bisa terkunci dari sistem)
        if ($id === (int) Auth::id() && $request->status === 'inactive') {
            return back()->withInput()->withErrors([
                'status' => 'Kamu tidak bisa menonaktifkan akunmu sendiri.',
            ]);
        }

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'status' => $request->status,
            'updated_at' => now(),
        ];

        if ($request->filled('password')) {
            $data['password'] = bcrypt($request->password);
        }

        DB::table('users')->where('id', $id)->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui!');
    }

    public function destroy(int $id)
    {
        // Cegah admin menghapus akunnya sendiri
        if ($id === (int) Auth::id()) {
            return redirect()->route('pengguna.index')
                ->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        DB::table('users')->where('id', $id)->delete();

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus!');
    }

    /**
     * Aturan validasi. Password wajib saat tambah, opsional saat edit.
     */
    private function rules(?int $id = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email' . ($id ? ',' . $id : '')],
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