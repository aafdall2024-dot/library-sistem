<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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
                DB::raw("(SELECT COUNT(*) FROM eksemplar_buku WHERE eksemplar_buku.buku_id = buku.id AND LOWER(eksemplar_buku.status) = 'tersedia' AND LOWER(eksemplar_buku.kondisi) = 'baik') as stok_tersedia"),
                // Id kategori tiap buku (dipisah koma) dari tabel buku_kategori
                DB::raw("(SELECT GROUP_CONCAT(bk.kategori_id) FROM buku_kategori bk WHERE bk.buku_id = buku.id) as kategori_ids"),
                // Id penulis tiap buku (dipisah koma) dari tabel buku_penulis
                DB::raw("(SELECT GROUP_CONCAT(bp.penulis_id) FROM buku_penulis bp WHERE bp.buku_id = buku.id) as penulis_ids")
            )
            ->get();

        $penerbitList = DB::table('penerbit')->orderBy('nama_penerbit')->get();

        // Daftar kategori untuk dropdown filter & pilihan di form
        $kategoriList = DB::table('kategori')->orderBy($this->kolomKategori())->get();

        // Daftar penulis untuk pilihan di form
        $kolomPenulis = $this->kolomPenulis();

        $penulisList = DB::table('penulis')
            ->select('id', DB::raw("$kolomPenulis as nama_penulis"), DB::raw('COALESCE(email, no_telepon) as kontak'))
            ->orderBy($kolomPenulis)
            ->get();

        return view('buku.index', compact('bukuList', 'penerbitList', 'kategoriList', 'penulisList'));
    }

    /**
     * Aturan validasi form buku (dipakai store & update).
     * ISBN, penerbit, dan tahun terbit tidak wajib.
     */
    private function rules($id = null): array
    {
        return [
            'isbn' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^(?=(?:-*\d){1,15}-*$)\d+(-\d+)*$/',
                'unique:buku,isbn' . ($id ? ',' . $id : ''),
            ],
            'judul'            => ['required', 'string', 'max:255'],
            'publisher_id'     => ['nullable', 'integer', 'exists:penerbit,id'],
            'kategori_ids'     => ['required', 'array', 'min:1'],
            'kategori_ids.*'   => ['integer', 'exists:kategori,id'],
            'penulis_ids'      => ['required', 'array', 'min:1'],
            'penulis_ids.*'    => ['integer', 'exists:penulis,id'],
            'tahun_terbit'     => ['nullable', 'integer', 'digits:4'],
            'edisi'            => ['nullable', 'string', 'max:50'],
            'bahasa'           => ['nullable', 'string', 'max:50'],
            'jumlah_halaman'   => ['required', 'integer', 'min:1'],
            'deskripsi'        => ['nullable', 'string'],
            'cover'            => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ];
    }

    private function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'isbn.regex' => 'Format ISBN tidak sesuai. Contoh: 978-602-03-3295-6.',
            'string'         => ':attribute harus berupa teks.',
            'integer'        => ':attribute harus berupa angka.',
            'digits'         => ':attribute harus terdiri dari :digits digit.',
            'max.string'     => ':attribute maksimal :max karakter.',
            'max.file'       => ':attribute maksimal :max KB.',
            'min.array'      => 'Pilih minimal :min :attribute.',
            'min.numeric'    => ':attribute minimal :min.',
            'unique'         => ':attribute sudah terdaftar.',
            'exists'         => ':attribute yang dipilih tidak valid.',
            'image'          => ':attribute harus berupa gambar.',
            'mimes'          => ':attribute harus berformat jpeg, png, jpg, atau webp.',
        ];
    }

    private function attributes(): array
    {
        return [
            'isbn'           => 'Nomor ISBN',
            'judul'          => 'Judul',
            'publisher_id'   => 'Penerbit',
            'kategori_ids'   => 'kategori',
            'kategori_ids.*' => 'Kategori',
            'penulis_ids'    => 'penulis',
            'penulis_ids.*'  => 'Penulis',
            'tahun_terbit'   => 'Tahun terbit',
            'edisi'          => 'Edisi',
            'bahasa'         => 'Bahasa',
            'jumlah_halaman' => 'Jumlah halaman',
            'deskripsi'      => 'Deskripsi',
            'cover'          => 'Cover',
        ];
    }

    /**
     * Ambil data kolom buku dari form (dipakai store & update).
     */
    private function dataBuku(Request $request): array
    {
        return [
            'isbn'           => $request->filled('isbn') ? trim($request->isbn) : null,
            'judul'          => $request->judul,
            'deskripsi'      => $request->deskripsi,
            'tahun_terbit'   => $request->filled('tahun_terbit') ? (int) $request->tahun_terbit : null,
            'edisi'          => $request->edisi,
            'bahasa'         => $request->bahasa,
            'jumlah_halaman' => $request->jumlah_halaman,
            'publisher_id'   => $request->filled('publisher_id') ? (int) $request->publisher_id : null,
        ];
    }

    private function uploadCover(Request $request): ?string
    {
        if (!$request->hasFile('cover')) {
            return null;
        }

        $file = $request->file('cover');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/covers'), $filename);

        return 'uploads/covers/' . $filename;
    }

    public function store(Request $request)
    {
        $request->validate($this->rules(), $this->messages(), $this->attributes());

        $coverPath = $this->uploadCover($request);

        DB::transaction(function () use ($request, $coverPath) {
            $bukuId = DB::table('buku')->insertGetId($this->dataBuku($request) + [
                'cover'         => $coverPath,
                'total_stok'    => 0,
                'stok_tersedia' => 0,
            ]);

            $this->syncKategori($bukuId, $request->input('kategori_ids', []));
            $this->syncPenulis($bukuId, $request->input('penulis_ids', []));
        });

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $request->validate($this->rules($id), $this->messages(), $this->attributes());

        $data = $this->dataBuku($request);

        // Cover hanya diganti kalau ada file baru
        if ($coverPath = $this->uploadCover($request)) {
            $data['cover'] = $coverPath;
        }

        DB::transaction(function () use ($request, $id, $data) {
            DB::table('buku')->where('id', $id)->update($data);
            $this->syncKategori($id, $request->input('kategori_ids', []));
            $this->syncPenulis($id, $request->input('penulis_ids', []));
        });

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        // Tolak jika buku masih punya eksemplar (hindari error foreign key / data yatim)
        if (DB::table('eksemplar_buku')->where('buku_id', $id)->exists()) {
            return redirect()->route('buku.index')
                ->withErrors(['hapus' => 'Buku masih punya eksemplar. Hapus eksemplarnya dulu.']);
        }

        if (DB::table('berkas_digital')->where('buku_id', $id)->exists()) {
            return redirect()->route('buku.index')
                ->withErrors(['hapus' => 'Buku masih punya berkas digital. Hapus berkas digitalnya dulu.']);
        }

        DB::transaction(function () use ($id) {
            DB::table('buku_kategori')->where('buku_id', $id)->delete();
            DB::table('buku_penulis')->where('buku_id', $id)->delete();
            DB::table('buku')->where('id', $id)->delete();
        });

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
    }

    /**
     * Nama kolom penulis yang dipakai di tabel penulis.
     */
    private function kolomPenulis(): string
    {
        return Schema::hasColumn('penulis', 'nama_penulis')
            ? 'nama_penulis'
            : (Schema::hasColumn('penulis', 'nama') ? 'nama' : 'id');
    }

    /**
     * Nama kolom kategori yang dipakai di tabel kategori.
     */
    private function kolomKategori(): string
    {
        return Schema::hasColumn('kategori', 'nama_kategori')
            ? 'nama_kategori'
            : (Schema::hasColumn('kategori', 'nama') ? 'nama' : 'id');
    }

    /**
     * Simpan ulang kategori sebuah buku ke tabel buku_kategori.
     */
    private function syncKategori($bukuId, array $kategoriIds): void
    {
        DB::table('buku_kategori')->where('buku_id', $bukuId)->delete();

        $rows = collect($kategoriIds)
            ->filter()
            ->unique()
            ->map(fn($kid) => ['buku_id' => $bukuId, 'kategori_id' => (int) $kid])
            ->values()
            ->all();

        if ($rows) {
            DB::table('buku_kategori')->insert($rows);
        }
    }

    /**
     * Simpan ulang penulis sebuah buku ke tabel buku_penulis.
     */
    private function syncPenulis($bukuId, array $penulisIds): void
    {
        DB::table('buku_penulis')->where('buku_id', $bukuId)->delete();

        $rows = collect($penulisIds)
            ->filter()
            ->unique()
            ->map(fn($pid) => ['buku_id' => $bukuId, 'penulis_id' => (int) $pid])
            ->values()
            ->all();

        if ($rows) {
            DB::table('buku_penulis')->insert($rows);
        }
    }

    public function show($id)
    {
        $buku = DB::table('buku')
            ->leftJoin('penerbit', 'penerbit.id', '=', 'buku.publisher_id')
            ->select('buku.*', 'penerbit.nama_penerbit')
            ->where('buku.id', $id)
            ->firstOrFail();

        // Ambil nama kategori dari tabel pivot buku_kategori
        $kolomKat = $this->kolomKategori();

        $kategoriNama = DB::table('buku_kategori as bk')
            ->join('kategori as k', 'k.id', '=', 'bk.kategori_id')
            ->where('bk.buku_id', $id)
            ->pluck("k.$kolomKat")
            ->filter()
            ->implode(', ');

        // Ambil nama penulis dari tabel pivot buku_penulis
        $penulisNama = '';
        if (Schema::hasTable('buku_penulis') && Schema::hasTable('penulis')) {
            $kolomPenulis = $this->kolomPenulis();

            $penulisNama = DB::table('buku_penulis as bp')
                ->join('penulis as p', 'p.id', '=', 'bp.penulis_id')
                ->where('bp.buku_id', $id)
                ->pluck("p.$kolomPenulis")
                ->filter()
                ->implode(', ');
        }

        $buku->nama_kategori = $kategoriNama;
        $buku->nama_penulis  = $penulisNama;

        $eksemplarList = DB::table('eksemplar_buku')
            ->leftJoin('rak', 'rak.id', '=', 'eksemplar_buku.rak_id')
            ->select('eksemplar_buku.*', 'rak.nama_rak')
            ->where('eksemplar_buku.buku_id', $id)
            ->get();

        $rakList = DB::table('rak')->select('id', 'nama_rak', 'kode_rak')->get();

        [$awalanKode, $nomorMulai] = EksemplarBukuController::awalanKode($buku);

        return view('buku.show', compact('buku', 'eksemplarList', 'rakList', 'awalanKode', 'nomorMulai'));
    }

    public function bulkStore(Request $request)
    {
        $request->validate(
            ['rows' => 'required|json'],
            [
                'rows.required' => 'Tidak ada data yang bisa disimpan.',
                'rows.json'     => 'Format data tempelan tidak valid.',
            ]
        );

        $rows = json_decode($request->rows, true);

        if (!is_array($rows) || count($rows) === 0) {
            return back()->withErrors(['rows' => 'Tidak ada data yang bisa disimpan.']);
        }
        if (count($rows) > 500) {
            return back()->withErrors(['rows' => 'Maksimal 500 baris per sekali tempel.']);
        }

        // Lookup nama -> id
        $penerbit = DB::table('penerbit')->get()
            ->mapWithKeys(fn($p) => [mb_strtolower(trim($p->nama_penerbit)) => $p->id]);

        $kolomKat = $this->kolomKategori();

        $kategori = DB::table('kategori')->get()
            ->mapWithKeys(fn($k) => [mb_strtolower(trim($k->$kolomKat)) => $k->id]);

        $kolomPenulis = $this->kolomPenulis();

        $penulis = DB::table('penulis')->get()
            ->mapWithKeys(fn($p) => [mb_strtolower(trim($p->$kolomPenulis)) => $p->id]);

        // Hanya ISBN yang terisi (buku tanpa ISBN dilewati)
        $isbnAda = DB::table('buku')->whereNotNull('isbn')->pluck('isbn')
            ->map(fn($i) => mb_strtolower(trim($i)))->flip();

        $berhasil = 0;
        $dilewati = [];
        $seen = [];

        DB::transaction(function () use ($rows, $penerbit, $kategori, $penulis, $isbnAda, &$berhasil, &$dilewati, &$seen) {
            foreach ($rows as $i => $r) {
                $no      = $i + 1;
                $isbn    = trim($r['isbn'] ?? '');
                $judul   = trim($r['judul'] ?? '');
                $tahun   = trim($r['tahun_terbit'] ?? '');
                $namaPub = trim($r['penerbit'] ?? '');
                $pubId   = $namaPub !== '' ? ($penerbit[mb_strtolower($namaPub)] ?? null) : null;

                if ($judul === '') {
                    $dilewati[] = "Baris $no: judul kosong";
                    continue;
                }
                if ($isbn !== '' && (strlen($isbn) > 20 || !preg_match('/^(?=(?:-*\d){1,15}-*$)\d+(-\d+)*$/', $isbn))) {
                    $dilewati[] = "Baris $no: ISBN tidak valid";
                    continue;
                }
                // Tahun boleh kosong, tapi kalau diisi harus 4 digit
                if ($tahun !== '' && !preg_match('/^\d{4}$/', $tahun)) {
                    $dilewati[] = "Baris $no: tahun tidak valid";
                    continue;
                }
                // Penerbit boleh kosong, tapi kalau diisi harus terdaftar
                if ($namaPub !== '' && !$pubId) {
                    $dilewati[] = "Baris $no: penerbit \"$namaPub\" tidak ditemukan";
                    continue;
                }

                // ISBN boleh kosong; cek duplikat hanya kalau diisi
                if ($isbn === '') {
                    $isbn = null;
                } else {
                    $key = mb_strtolower($isbn);
                    if (isset($isbnAda[$key]) || isset($seen[$key])) {
                        $dilewati[] = "Baris $no: ISBN $isbn sudah ada";
                        continue;
                    }
                    $seen[$key] = true;
                }

                $bukuId = DB::table('buku')->insertGetId([
                    'isbn'           => $isbn,
                    'judul'          => $judul,
                    'deskripsi'      => $r['deskripsi'] ?? null,
                    'tahun_terbit'   => $tahun !== '' ? (int) $tahun : null,
                    'edisi'          => $r['edisi'] ?? null,
                    'bahasa'         => $r['bahasa'] ?? null,
                    'jumlah_halaman' => is_numeric($r['jumlah_halaman'] ?? null) ? (int) $r['jumlah_halaman'] : null,
                    'cover'          => null,
                    'publisher_id'   => $pubId,
                    'total_stok'     => 0,
                    'stok_tersedia'  => 0,
                ]);

                $katIds = collect(preg_split('/[|;]/', $r['kategori'] ?? ''))
                    ->map(fn($n) => $kategori[mb_strtolower(trim($n))] ?? null)
                    ->filter()->all();

                $penIds = collect(preg_split('/[|;]/', $r['penulis'] ?? ''))
                    ->map(fn($n) => $penulis[mb_strtolower(trim($n))] ?? null)
                    ->filter()->all();

                $this->syncKategori($bukuId, $katIds);
                $this->syncPenulis($bukuId, $penIds);
                $berhasil++;
            }
        });

        $redirect = redirect()->route('buku.index')
            ->with('success', "$berhasil buku berhasil ditambahkan.");

        return $dilewati ? $redirect->with('warning', $dilewati) : $redirect;
    }
}
