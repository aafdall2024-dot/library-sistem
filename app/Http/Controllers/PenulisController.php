<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PenulisController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $penulis = DB::table('penulis')
            ->when($q, function ($query, $q) {
                return $query->where('nama_penulis', 'like', '%' . $q . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('penulis.index', compact('penulis', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_penulis' => 'required|string|max:100|unique:penulis,nama_penulis',
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max' => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique' => 'Nama penulis sudah terdaftar di database.',
        ]);

        DB::table('penulis')->insert([
            'nama_penulis' => $request->nama_penulis,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('penulis.index')->with('success', 'Penulis berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_penulis' => 'required|string|max:100|unique:penulis,nama_penulis,' . $id,
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.max' => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique' => 'Nama penulis sudah terdaftar di database.',
        ]);

        DB::table('penulis')->where('id', $id)->update([
            'nama_penulis' => $request->nama_penulis,
            'updated_at' => now(),
        ]);

        return redirect()->route('penulis.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    public function destroy($id)
    {
        DB::table('penulis')->where('id', $id)->delete();

        return redirect()->route('penulis.index')->with('success', 'Penulis berhasil dihapus.');
    }
}