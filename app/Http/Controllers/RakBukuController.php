<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RakBukuController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');

        $rakList = DB::table('rak')
            ->when($q, function ($query, $q) {
                // Dikelompokkan supaya orWhere tidak merusak kondisi lain
                return $query->where(function ($sub) use ($q) {
                    $sub->where('nama_rak', 'like', '%' . $q . '%')
                        ->orWhere('kode_rak', 'like', '%' . $q . '%');
                });
            })
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('rak.index', compact('rakList', 'q'));
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages());

        DB::transaction(function () use ($request) {
            DB::table('rak')->insert([
                'kode_rak'         => $this->generateKode($request->nama_rak), // Contoh: RAK-NOV-01
                'nama_rak'         => $request->nama_rak,
                'deskripsi_lokasi' => $request->filled('deskripsi_lokasi') ? $request->deskripsi_lokasi : null,
            ]);
        });

        return redirect()->route('rak.index')->with('success', 'Rak buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
{
    $request->validate($this->rules(), $this->messages());

    DB::transaction(function () use ($request, $id) {
        $rak = DB::table('rak')->where('id', $id)->first();
        abort_if(! $rak, 404);
        $kode = $rak->kode_rak;

        // Kode hanya dibuat ulang kalau awalan dari nama rak berubah
        // (misal "Novel" -> "Komik"). Kalau tidak, kode lama dipertahankan.
        if (! Str::startsWith($kode, 'RAK-' . $this->prefixDariNama($request->nama_rak) . '-')) {
            $kode = $this->generateKode($request->nama_rak);
        }

        DB::table('rak')->where('id', $id)->update([
            'kode_rak'         => $kode,
            'nama_rak'         => $request->nama_rak,
            'deskripsi_lokasi' => $request->filled('deskripsi_lokasi') ? $request->deskripsi_lokasi : null,
        ]);
    });

    return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil diperbarui!');
}

    public function destroy($id)
    {
        if (DB::table('eksemplar_buku')->where('rak_id', $id)->exists()) {
            return redirect()->route('rak.index')
                ->with('error', 'Rak masih dipakai eksemplar buku. Pindahkan eksemplarnya ke rak lain dulu.');
        }

        DB::table('rak')->where('id', $id)->delete();

        return redirect()->route('rak.index')->with('success', 'Rak buku berhasil dihapus!');
    }

   /**
 * Ambil 3 karakter awal dari nama rak (huruf/angka saja), huruf besar.
 * Kata "Rak" di depan diabaikan.
 * "Novel" => NOV, "Rak Komik" => KOM, "Ab" => ABX
 */
private function prefixDariNama(string $nama): string
{
    $kata = preg_split('/\s+/', trim(Str::ascii($nama)), -1, PREG_SPLIT_NO_EMPTY);

    if (count($kata) > 1 && strtolower($kata[0]) === 'rak') {
        array_shift($kata);
    }

    $bersih = preg_replace('/[^A-Za-z0-9]/', '', implode('', $kata));

    return str_pad(strtoupper(substr($bersih, 0, 3)), 3, 'X');
}

/**
 * Kode otomatis: RAK-{3 huruf nama}-{urutan 2 digit}
 * Contoh: RAK-NOV-01, RAK-NOV-02, RAK-KOM-01
 */
private function generateKode(string $nama): string
{
    $prefix = 'RAK-' . $this->prefixDariNama($nama) . '-';

    $kodeAda = DB::table('rak')
        ->where('kode_rak', 'like', $prefix . '%')
        ->lockForUpdate()
        ->pluck('kode_rak');

    $max = 0;
    foreach ($kodeAda as $kode) {
        // hanya hitung kode yang benar-benar berformat PREFIX + angka
        if (preg_match('/^' . preg_quote($prefix, '/') . '(\d+)$/', $kode, $m)) {
            $max = max($max, (int) $m[1]);
        }
    }

    return $prefix . str_pad($max + 1, 2, '0', STR_PAD_LEFT);
}

    /**
     * Aturan validasi (dipakai store & update).
     * kode_rak tidak lagi diinput user.
     */
    private function rules(): array
    {
        return [
            'nama_rak'         => ['required', 'string', 'max:100'],
            'deskripsi_lokasi' => ['nullable', 'string', 'max:150'],
        ];
    }

    private function messages(): array
    {
        return [
            'nama_rak.required'         => 'Nama rak wajib diisi.',
            'nama_rak.string'           => 'Nama rak harus berupa teks.',
            'nama_rak.max'              => 'Nama rak maksimal 100 karakter.',
            'deskripsi_lokasi.string'   => 'Lokasi rak harus berupa teks.',
            'deskripsi_lokasi.max'      => 'Lokasi rak maksimal 150 karakter.',
        ];
    }
}