<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RakBukuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $rakList = DB::table('rak')
            ->when($q, function ($query, $q) {
                return $query->where('nama_rak', 'like', '%' . $q . '%')
                    ->orWhere('kode_rak', 'like', '%' . $q . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('rak.index', compact('rakList', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_rak' => 'required|string|max:20|unique:rak,kode_rak',
            'nama_rak' => 'required|string|max:100',
            'deskripsi_lokasi' => 'nullable|integer',
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.unique' => 'Kode rak sudah terdaftar.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
        ]);

        DB::table('rak')->insert([
            'kode_rak' => $request->kode_rak,         // Contoh: RAK-A1
            'nama_rak' => $request->nama_rak,         // Contoh: Buku Fiksi (Bukan angka lokasi!)
            'lokasi'   => $request->lokasi,           // Contoh: Lantai 1 / Ruang Baca
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('rak.index')->with('success', 'Rak buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_rak' => 'required|string|max:20|unique:rak,kode_rak,' . $id,
            'nama_rak' => 'required|string|max:100',
            'deskripsi_lokasi' => 'nullable|integer',
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.unique' => 'Kode rak sudah terdaftar.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
        ]);

        DB::table('rak')->where('id', $id)->update([
            'kode_rak' => $request->kode_rak,
            'nama_rak' => $request->nama_rak,
            'deskripsi_lokasi' => $request->deskripsi_lokasi ?? 1,
        ]);

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('rak')->where('id', $id)->delete();

        return redirect()->route('rak.index')->with('success', 'Rak buku berhasil dihapus!');
    }
}
