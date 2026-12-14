<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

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
                // Dikelompokkan supaya orWhere tidak merusak kondisi lain
                return $query->where(function ($sub) use ($q) {
                    $sub->where('buku.judul', 'like', '%' . $q . '%')
                        ->orWhere('berkas_digital.lokasi_berkas', 'like', '%' . $q . '%')
                        ->orWhere('berkas_digital.file_format', 'like', '%' . $q . '%');
                });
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
        $request->validate($this->rules(true), $this->messages());

        $file = $request->file('lokasi_berkas');
        $fileFormat = strtolower($file->getClientOriginalExtension());

        // Satu buku hanya boleh punya satu berkas per format
        if ($this->sudahAda($request->buku_id, $fileFormat)) {
            return back()->withInput()->withErrors([
                'lokasi_berkas' => 'Buku ini sudah punya berkas ' . strtoupper($fileFormat) . '. Gunakan Edit untuk menggantinya.',
            ]);
        }

        $ukuranBerkas = round($file->getSize() / (1024 * 1024), 2);

        $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
        $file->move(public_path('uploads/files'), $filename);

        DB::table('berkas_digital')->insert([
            'buku_id' => $request->buku_id,
            'file_format' => $fileFormat,
            'ukuran_berkas' => $ukuranBerkas,
            'lokasi_berkas' => 'uploads/files/' . $filename,
            'created_at' => now(),
        ]);

        return redirect()->route('file-digital.index')->with('success', 'Berkas digital berhasil diunggah!');
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->rules(false), $this->messages());

        $berkasLama = DB::table('berkas_digital')->where('id', $id)->first();
        abort_if(!$berkasLama, 404);

        $adaFileBaru = $request->hasFile('lokasi_berkas');

        // Format akhir: dari file baru kalau ada, kalau tidak pakai format lama
        $formatAkhir = $adaFileBaru
            ? strtolower($request->file('lokasi_berkas')->getClientOriginalExtension())
            : $berkasLama->file_format;

        // Satu buku hanya boleh punya satu berkas per format (berkas ini dikecualikan)
        if ($this->sudahAda($request->buku_id, $formatAkhir, $id)) {
            return back()->withInput()->withErrors([
                ($adaFileBaru ? 'lokasi_berkas' : 'buku_id')
                    => 'Buku ini sudah punya berkas ' . strtoupper($formatAkhir) . '.',
            ]);
        }

        $dataUpdate = [
            'buku_id' => $request->buku_id,
        ];

        if ($adaFileBaru) {
            $file = $request->file('lokasi_berkas');

            $dataUpdate['file_format'] = $formatAkhir;
            $dataUpdate['ukuran_berkas'] = round($file->getSize() / (1024 * 1024), 2);

            $filename = time() . '_' . preg_replace('/\s+/', '_', $file->getClientOriginalName());
            $file->move(public_path('uploads/files'), $filename);

            $dataUpdate['lokasi_berkas'] = 'uploads/files/' . $filename;

            if ($berkasLama->lokasi_berkas && file_exists(public_path($berkasLama->lokasi_berkas))) {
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

    /**
     * Cek apakah buku sudah punya berkas dengan format yang sama.
     * $kecualiId dipakai saat edit supaya berkas yang sedang diedit tidak dihitung.
     */
    private function sudahAda($bukuId, string $format, $kecualiId = null): bool
    {
        return DB::table('berkas_digital')
            ->where('buku_id', $bukuId)
            ->where('file_format', $format)
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->exists();
    }

    /**
     * Aturan validasi. File wajib saat tambah, opsional saat edit.
     */
    private function rules(bool $fileWajib): array
    {
        return [
            'buku_id'       => ['required', 'exists:buku,id'],
            'lokasi_berkas' => [$fileWajib ? 'required' : 'nullable', 'file', 'mimes:pdf,epub,mobi', 'max:20480'],
        ];
    }

    private function messages(): array
    {
        return [
            'buku_id.required'         => 'Judul buku wajib dipilih.',
            'buku_id.exists'           => 'Buku yang dipilih tidak valid.',
            'lokasi_berkas.required'   => 'File berkas digital wajib diunggah.',
            'lokasi_berkas.file'       => 'Berkas yang diunggah tidak valid.',
            'lokasi_berkas.uploaded'   => 'Berkas gagal diunggah. Ukurannya mungkin melebihi batas server.',
            'lokasi_berkas.mimes'      => 'Format file harus berjenis PDF, EPUB, atau MOBI.',
            'lokasi_berkas.max'        => 'Ukuran berkas maksimal adalah 20MB.',
        ];
    }
}