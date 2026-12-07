<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EksemplarBukuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        // Mengambil data eksemplar beserta relasi judul buku dan nama rak
        $eksemplarList = DB::table('eksemplar_buku')
            ->join('buku', 'eksemplar_buku.buku_id', '=', 'buku.id')
            ->join('rak', 'eksemplar_buku.rak_id', '=', 'rak.id')
            ->select(
                'eksemplar_buku.*',
                'buku.judul as judul_buku',
                'rak.nama_rak as nama_rak'
            )
            ->when($q, function ($query, $q) {
                return $query->where('eksemplar_buku.kode_barcode', 'like', '%' . $q . '%')
                             ->orWhere('buku.judul', 'like', '%' . $q . '%')
                             ->orWhere('rak.nama_rak', 'like', '%' . $q . '%');
            })
            ->orderBy('eksemplar_buku.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Data pendukung untuk pilihan di Modal (Dropdown Buku & Rak)
        $bukuList = DB::table('buku')->select('id', 'judul')->get();
        $rakList = DB::table('rak')->select('id', 'nama_rak', 'kode_rak')->get();

        return view('eksemplar.index', compact('eksemplarList', 'bukuList', 'rakList', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'rak_id' => 'required|exists:rak,id',
            'kode_barcode' => 'required|string|max:50|unique:eksemplar_buku,kode_barcode',
            'kondisi' => 'required|in:baik,rusak,hilang',
            'status' => 'required|in:tersedia,dipinjam,diproses',
        ], [
            'buku_id.required' => 'Judul buku wajib dipilih.',
            'rak_id.required' => 'Rak buku wajib dipilih.',
            'kode_barcode.required' => 'Kode barcode wajib diisi.',
            'kode_barcode.unique' => 'Kode barcode sudah terdaftar.',
        ]);

        DB::table('eksemplar_buku')->insert([
            'buku_id' => $request->buku_id,
            'rak_id' => $request->rak_id,
            'kode_barcode' => $request->kode_barcode,
            'kondisi' => $request->kondisi,
            'status' => $request->status,
        ]);

        return redirect()->route('eksemplar.index')->with('success', 'Eksemplar buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'rak_id' => 'required|exists:rak,id',
            'kode_barcode' => 'required|string|max:50|unique:eksemplar_buku,kode_barcode,' . $id,
            'kondisi' => 'required|in:baik,rusak,hilang',
            'status' => 'required|in:tersedia,dipinjam,diproses',
        ], [
            'buku_id.required' => 'Judul buku wajib dipilih.',
            'rak_id.required' => 'Rak buku wajib dipilih.',
            'kode_barcode.required' => 'Kode barcode wajib diisi.',
            'kode_barcode.unique' => 'Kode barcode sudah terdaftar.',
        ]);

        DB::table('eksemplar_buku')->where('id', $id)->update([
            'buku_id' => $request->buku_id,
            'rak_id' => $request->rak_id,
            'kode_barcode' => $request->kode_barcode,
            'kondisi' => $request->kondisi,
            'status' => $request->status,
        ]);

        return redirect()->route('eksemplar.index')->with('success', 'Data eksemplar buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('eksemplar_buku')->where('id', $id)->delete();

        return redirect()->route('eksemplar.index')->with('success', 'Eksemplar buku berhasil dihapus!');
    }
}