<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $bukuList = DB::table('buku')
            ->leftJoin('penerbit', 'buku.publisher_id', '=', 'penerbit.id')
            ->select(
                'buku.*', 
                'penerbit.nama_penerbit',
                DB::raw("(SELECT COUNT(*) FROM eksemplar_buku WHERE eksemplar_buku.buku_id = buku.id) as total_eksemplar"),
                DB::raw("(SELECT COUNT(*) FROM eksemplar_buku WHERE eksemplar_buku.buku_id = buku.id AND LOWER(eksemplar_buku.status) = 'tersedia') as stok_tersedia")
            )
            ->get();

        $penerbitList = DB::table('penerbit')->get();

        return view('buku.index', compact('bukuList', 'penerbitList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|max:50',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'publisher_id' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $coverPath = null;

        // Proses upload file cover jika ada
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $coverPath = 'uploads/covers/' . $filename;
        }

        DB::table('buku')->insert([
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tahun_terbit' => $request->tahun_terbit,
            'edisi' => $request->edisi,
            'bahasa' => $request->bahasa,
            'jumlah_halaman' => $request->jumlah_halaman,
            'cover' => $coverPath,
            'publisher_id' => $request->publisher_id,
            'total_stok' => 0,       // Ditambahkan untuk menghindari error database
            'stok_tersedia' => 0,    // Ditambahkan untuk menghindari error database)
        ]);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'isbn' => 'required|string|max:50',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'publisher_id' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = [
            'isbn' => $request->isbn,
            'judul' => $request->judul,
            'tahun_terbit' => $request->tahun_terbit,
            'edisi' => $request->edisi,
            'bahasa' => $request->bahasa,
            'jumlah_halaman' => $request->jumlah_halaman,
            'publisher_id' => $request->publisher_id,
            'deskripsi' => $request->deskripsi,
        ];

        // Jika user mengunggah file cover baru
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $data['cover'] = 'uploads/covers/' . $filename;
        }

        DB::table('buku')->where('id', $id)->update($data);

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::table('buku')->where('id', $id)->delete();

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }
}