<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        $jumlah = (int) ($data['jumlah'] ?? 1);
        $manual = trim($data['kode_barcode'] ?? '');
        unset($data['jumlah'], $data['kode_barcode']);

        $kodeList = DB::transaction(function () use ($data, $jumlah, $manual) {
            // Kunci baris buku supaya nomor urut tidak dobel kalau disimpan bersamaan
            $buku = DB::table('buku')->where('id', $data['buku_id'])->lockForUpdate()->first();

            // Kode manual hanya dipakai kalau diisi dan jumlahnya 1
            $kodeList = ($manual !== '' && $jumlah === 1)
                ? [$manual]
                : $this->buatKode($buku, $jumlah);

            DB::table('eksemplar_buku')->insert(
                array_map(fn($kode) => $data + ['kode_barcode' => $kode], $kodeList)
            );

            return $kodeList;
        });

        $rentang = count($kodeList) > 1
            ? $kodeList[0] . ' sampai ' . end($kodeList)
            : $kodeList[0];

        return back()->with('success', count($kodeList) . " eksemplar berhasil ditambahkan ($rentang).");
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate($this->rules($id), $this->messages());
        unset($data['jumlah']);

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

    /**
     * Buat kode eksemplar berurutan: HURUF-ANGKA-01, HURUF-ANGKA-02, dst.
     * ANGKA = ISBN buku, atau angka acak 1-9 kalau buku tidak punya ISBN.
     * HURUF = 3 huruf pertama judul.
     */
    private function buatKode(object $buku, int $jumlah): array
    {
        $isbn = trim((string) $buku->isbn);
        $angka = $isbn !== '' ? mb_substr($isbn, 0, 40) : $this->awalanAcak($buku->id);
        $huruf = strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', Str::ascii($buku->judul)), 0, 3)) ?: 'BKU';

        // Kode format lama ikut dihitung supaya nomor tetap berlanjut
        $pola = '/^(?:[A-Z0-9]{1,3}-)?' . preg_quote($angka, '/') . '-(?:[A-Z0-9]{1,3}-)?(\d+)$/';

        $terakhir = DB::table('eksemplar_buku')
            ->where('kode_barcode', 'like', '%' . addcslashes($angka, '%_\\') . '-%')
            ->pluck('kode_barcode')
            ->map(fn($kode) => preg_match($pola, $kode, $m) ? (int) $m[1] : 0)
            ->max() ?? 0;

        return array_map(
            fn($no) => $huruf . '-' . $angka . '-' . str_pad($no, 2, '0', STR_PAD_LEFT),
            range($terakhir + 1, $terakhir + $jumlah)
        );
    }

    /**
     * Awalan 6 angka (1-9) untuk buku tanpa ISBN.
     * Buku yang sama memakai awalan yang sama.
     */
    private function awalanAcak($bukuId): string
    {
        $lama = DB::table('eksemplar_buku')->where('buku_id', $bukuId)->pluck('kode_barcode');

        foreach ($lama as $kode) {
            if (preg_match('/^(?:[A-Z0-9]{1,3}-)?([1-9]{6})-(?:[A-Z0-9]{1,3}-)?\d+$/', $kode, $m)) {
                return $m[1];
            }
        }

        do {
            $awalan = '';
            for ($i = 0; $i < 6; $i++) {
                $awalan .= random_int(1, 9);
            }
        } while (
            DB::table('eksemplar_buku')->where('kode_barcode', 'like', '%' . $awalan . '-%')->exists()
            || DB::table('buku')->where('isbn', $awalan)->exists()
        );

        return $awalan;
    }

    private function rules($id = null): array
    {
        return [
            'buku_id'      => ['required', 'exists:buku,id'],
            'rak_id'       => ['required', 'exists:rak,id'],
            // Saat tambah boleh kosong (dibuat otomatis), saat edit wajib
            'kode_barcode' => [$id ? 'required' : 'nullable', 'string', 'max:50', 'unique:eksemplar_buku,kode_barcode' . ($id ? ',' . $id : '')],
            'jumlah'       => ['nullable', 'integer', 'min:1', 'max:100'],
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
            'jumlah.integer'        => 'Jumlah unit harus berupa angka.',
            'jumlah.min'            => 'Jumlah unit minimal 1.',
            'jumlah.max'            => 'Jumlah unit maksimal 100 sekali simpan.',
            'kondisi.required'      => 'Kondisi wajib dipilih.',
            'kondisi.in'            => 'Kondisi tidak valid.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ];
    }
}