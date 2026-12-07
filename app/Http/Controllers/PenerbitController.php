<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenerbitController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $penerbit = DB::table('penerbit')
            ->when($q, function ($query, $q) {
                return $query->where('nama_penerbit', 'like', '%' . $q . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Diubah dari 'dashboard-penerbit' menjadi 'penerbit.index'
        return view('penerbit.index', compact('penerbit', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penerbit' => 'required|string|max:100|unique:penerbit,nama_penerbit',
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',
        ]);

        DB::table('penerbit')->insert([
            'nama_penerbit' => $request->nama_penerbit,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Penerbit berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_penerbit' => 'required|string|max:100|unique:penerbit,nama_penerbit,' . $id,
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.max' => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique' => 'Nama penerbit sudah terdaftar.',
        ]);

        DB::table('penerbit')->where('id', $id)->update([
            'nama_penerbit' => $request->nama_penerbit,
            'updated_at' => now(),
        ]);

        return redirect()->route('penerbit.index')->with('success', 'Data penerbit berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('penerbit')->where('id', $id)->delete();

        return redirect()->route('penerbit.index')->with('success', 'Penerbit berhasil dihapus!');
    }
}