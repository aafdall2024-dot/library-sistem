<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
   public function index(Request $request)
{
    $q = $request->input('q');
    
    // Gunakan tabel 'users'
    $users = DB::table('users')
        ->when($q, function ($query, $q) {
            return $query->where('name', 'like', '%' . $q . '%')
                         ->orWhere('email', 'like', '%' . $q . '%');
        })
        ->orderBy('id', 'desc')
        ->paginate(10)
        ->withQueryString();

    return view('pengguna.index', compact('users', 'q'));
}

public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'status' => 'required|in:active,inactive',
    ]);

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

public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'status' => 'required|in:active,inactive',
    ]);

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

public function destroy($id)
{
    DB::table('users')->where('id', $id)->delete();
    return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus!');
}
}