<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EksemplarBukuController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->input('q'));

        $eksemplarList = DB::table('eksemplar_buku')
            ->join('buku', 'eksemplar_buku.buku_id', '=', 'buku.id')
            ->leftJoin('rak', 'eksemplar_buku.rak_id', '=', 'rak.id')
            ->select('eksemplar_buku.*', 'buku.judul as judul_buku', 'rak.nama_rak')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('eksemplar_buku.kode_barcode', 'like', "%{$q}%")
                        ->orWhere('buku.judul', 'like', "%{$q}%")
                        ->orWhere('rak.nama_rak', 'like', "%{$q}%");
                });
            })
            ->orderBy('eksemplar_buku.id', 'desc')
            ->paginate(10)
            ->withQueryString();

        $bukuList = DB::table('buku')->select('id', 'judul')->orderBy('judul')->get();
        $rakList = DB::table('rak')->select('id', 'nama_rak', 'kode_rak')->orderBy('kode_rak')->get();

        return view('eksemplar.index', compact('eksemplarList', 'bukuList', 'rakList', 'q'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());

        DB::table('eksemplar_buku')->insert($data);

        return back()->with('success', 'Eksemplar buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules($id), $this->messages());

        DB::table('eksemplar_buku')->where('id', $id)->update($data);

        return back()->with('success', 'Data eksemplar buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $eksemplar = DB::table('eksemplar_buku')->where('id', $id)->first();

        if (!$eksemplar) {
            return back()->with('error', 'Eksemplar tidak ditemukan.');
        }

        if (strtolower($eksemplar->status) === 'dipinjam') {
            return back()->with('error', 'Eksemplar sedang dipinjam, tidak bisa dihapus.');
        }

        try {
            DB::table('eksemplar_buku')->where('id', $id)->delete();
        } catch (QueryException $e) {
            return back()->with('error', 'Eksemplar masih dipakai data lain (misalnya riwayat peminjaman).');
        }

        return back()->with('success', 'Eksemplar buku berhasil dihapus!');
    }

    private function rules($id = null): array
    {
        return [
            'buku_id'      => ['required', 'exists:buku,id'],
            'rak_id'       => ['required', 'exists:rak,id'],
            'kode_barcode' => ['required', 'string', 'max:50', 'unique:eksemplar_buku,kode_barcode' . ($id ? ',' . $id : '')],
            'kondisi'      => ['required', 'in:baik,rusak,hilang'],
            'status'       => ['required', 'in:tersedia,dipinjam,diproses'],
        ];
    }

    private function messages(): array
    {
        return [
            'buku_id.required'      => 'Judul buku wajib dipilih.',
            'buku_id.exists'        => 'Buku tidak ditemukan.',
            'rak_id.required'       => 'Rak buku wajib dipilih.',
            'rak_id.exists'         => 'Rak yang dipilih tidak valid.',
            'kode_barcode.required' => 'Kode eksemplar wajib diisi.',
            'kode_barcode.string'   => 'Kode eksemplar harus berupa teks.',
            'kode_barcode.max'      => 'Kode eksemplar maksimal 50 karakter.',
            'kode_barcode.unique'   => 'Kode eksemplar sudah terdaftar.',
            'kondisi.required'      => 'Kondisi wajib dipilih.',
            'kondisi.in'            => 'Kondisi tidak valid.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ];
    }
}