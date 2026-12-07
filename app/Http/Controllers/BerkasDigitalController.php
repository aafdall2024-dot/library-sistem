<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class BerkasDigitalController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        // Mengambil data berkas digital beserta judul buku
        $berkasList = DB::table('berkas_digital')
            ->join('buku', 'berkas_digital.buku_id', '=', 'buku.id')
            ->select(
                'berkas_digital.*',
                'buku.judul as judul_buku'
            )
            ->when($q, function ($query, $q) {
                return $query->where('buku.judul', 'like', '%' . $q . '%')
                             ->orWhere('berkas_digital.lokasi_berkas', 'like', '%' . $q . '%')
                             ->orWhere('berkas_digital.file_format', 'like', '%' . $q . '%');
            })
            ->orderBy('berkas_digital.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        // Data buku untuk dropdown di Modal
        $bukuList = DB::table('buku')->select('id', 'judul')->get();

        return view('berkas-digital.index', compact('berkasList', 'bukuList', 'q'));
    }

   public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'lokasi_berkas' => 'required|file|mimes:pdf,epub,mobi|max:20480',
        ], [
            'buku_id.required' => 'Judul buku wajib dipilih.',
            'lokasi_berkas.required' => 'File berkas digital wajib diunggah.',
            'lokasi_berkas.mimes' => 'Format file harus berjenis PDF, EPUB, atau MOBI.',
            'lokasi_berkas.max' => 'Ukuran berkas maksimal adalah 20MB.',
        ]);

        $filePath = null;
        $fileFormat = 'pdf';
        $ukuranBerkas = 0;

        if ($request->hasFile('lokasi_berkas')) {
            $file = $request->file('lokasi_berkas');
            $fileFormat = strtolower($file->getClientOriginalExtension());
            $ukuranBerkas = round($file->getSize() / (1024 * 1024), 2);
            
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/files'), $filename);
            
            $filePath = 'uploads/files/' . $filename;
        }

        DB::table('berkas_digital')->insert([
            'buku_id' => $request->buku_id,
            'file_format' => $fileFormat,
            'ukuran_berkas' => $ukuranBerkas,
            'lokasi_berkas' => $filePath,
            'created_at' => now(),
        ]);

        return redirect()->route('file-digital.index')->with('success', 'Berkas digital berhasil diunggah!');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
            'lokasi_berkas' => 'nullable|file|mimes:pdf,epub,mobi|max:20480',
        ]);

        $berkasLama = DB::table('berkas_digital')->where('id', $id)->first();

        $dataUpdate = [
            'buku_id' => $request->buku_id,
        ];

        if ($request->hasFile('lokasi_berkas')) {
            $file = $request->file('lokasi_berkas');
            
            $dataUpdate['file_format'] = strtolower($file->getClientOriginalExtension());
            $dataUpdate['ukuran_berkas'] = round($file->getSize() / (1024 * 1024), 2);
            
            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/files'), $filename);
            
            $dataUpdate['lokasi_berkas'] = 'uploads/files/' . $filename;

            if ($berkasLama && $berkasLama->lokasi_berkas && file_exists(public_path($berkasLama->lokasi_berkas))) {
                @unlink(public_path($berkasLama->lokasi_berkas));
            }
        }

        DB::table('berkas_digital')->where('id', $id)->update($dataUpdate);

        return redirect()->route('file-digital.index')->with('success', 'Data berkas digital berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berkas = DB::table('berkas_digital')->where('id', $id)->first();

        if ($berkas && $berkas->lokasi_berkas && file_exists(public_path($berkas->lokasi_berkas))) {
            @unlink(public_path($berkas->lokasi_berkas));
        }

        DB::table('berkas_digital')->where('id', $id)->delete();

        return redirect()->route('file-digital.index')->with('success', 'Berkas digital berhasil dihapus!');
    }
}