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
                return $query->where('users.name', 'like', '%' . $q . '%')
                    ->orWhere('anggota.nomor_kartu_anggota', 'like', '%' . $q . '%')
                    ->orWhere('anggota.nomor_telepon', 'like', '%' . $q . '%');
            })
            ->orderBy('anggota.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('anggota.index', compact('anggotaList', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'nomor_kartu_anggota' => 'required|string|max:30',
            'nomor_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'maksimal_peminjaman' => 'required|integer|min:1',
        ]);

        // Cek apakah user dengan nama tersebut sudah ada di tabel users, jika belum buat otomatis
        $user = DB::table('users')->where('name', $request->nama_user)->first();
        
        if (!$user) {
            $userId = DB::table('users')->insertGetId([
                'name' => $request->nama_user,
                'email' => strtolower(str_replace(' ', '', $request->nama_user)) . rand(100, 999) . '@library.com',
                'password' => bcrypt('password123'),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $userId = $user->id;
        }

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

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_user' => 'required|string|max:255',
            'nomor_kartu_anggota' => 'required|string|max:30',
            'nomor_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'maksimal_peminjaman' => 'required|integer|min:1',
        ]);

        $anggota = DB::table('anggota')->where('id', $id)->first();
        if ($anggota) {
            // Update nama di tabel users
            DB::table('users')->where('id', $anggota->user_id)->update([
                'name' => $request->nama_user,
                'updated_at' => now(),
            ]);
        }

        // Update data anggota
        DB::table('anggota')->where('id', $id)->update([
            'nomor_kartu_anggota' => $request->nomor_kartu_anggota,
            'nomor_telepon' => $request->nomor_telepon,
            'alamat' => $request->alamat,
            'maksimal_peminjaman' => $request->maksimal_peminjaman,
            'updated_at' => now(),
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('anggota')->where('id', $id)->delete();
        
        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }
}