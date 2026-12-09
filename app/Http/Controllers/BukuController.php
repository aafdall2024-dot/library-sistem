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
                DB::raw("(SELECT COUNT(*) FROM eksemplar_buku WHERE eksemplar_buku.buku_id = buku.id AND LOWER(eksemplar_buku.status) = 'tersedia') as stok_tersedia"),
                // Id kategori tiap buku (dipisah koma) dari tabel buku_kategori
                DB::raw("(SELECT GROUP_CONCAT(bk.kategori_id) FROM buku_kategori bk WHERE bk.buku_id = buku.id) as kategori_ids")
            )
            ->get();

        $penerbitList = DB::table('penerbit')->orderBy('nama_penerbit')->get();

        // Daftar kategori untuk dropdown filter & pilihan di form
        $urut = Schema::hasColumn('kategori', 'nama_kategori')
            ? 'nama_kategori'
            : (Schema::hasColumn('kategori', 'nama') ? 'nama' : 'id');

        $kategoriList = DB::table('kategori')->orderBy($urut)->get();

        return view('buku.index', compact('bukuList', 'penerbitList', 'kategoriList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'isbn' => 'required|string|max:50',
            'judul' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer',
            'publisher_id' => 'required|integer',
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'kategori_ids' => 'nullable|array',
            'kategori_ids.*' => 'integer',
        ]);

        $coverPath = null;

        // Proses upload file cover jika ada
        if ($request->hasFile('cover')) {
            $file = $request->file('cover');
            $filename = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/covers'), $filename);
            $coverPath = 'uploads/covers/' . $filename;
        }

        DB::transaction(function () use ($request, $coverPath) {
            $bukuId = DB::table('buku')->insertGetId([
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
                'stok_tersedia' => 0,    // Ditambahkan untuk menghindari error database
            ]);

            $this->syncKategori($bukuId, $request->input('kategori_ids', []));
        });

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
            'kategori_ids' => 'nullable|array',
            'kategori_ids.*' => 'integer',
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

        DB::transaction(function () use ($request, $id, $data) {
            DB::table('buku')->where('id', $id)->update($data);
            $this->syncKategori($id, $request->input('kategori_ids', []));
        });

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil diperbarui!');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            DB::table('buku_kategori')->where('buku_id', $id)->delete();
            DB::table('buku')->where('id', $id)->delete();
        });

        return redirect()->route('buku.index')->with('success', 'Data buku berhasil dihapus!');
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
    public function bulkStore(Request $request)
    {
        $request->validate(['rows' => 'required|json']);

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

        $kolomKat = Schema::hasColumn('kategori', 'nama_kategori')
            ? 'nama_kategori'
            : (Schema::hasColumn('kategori', 'nama') ? 'nama' : 'id');

        $kategori = DB::table('kategori')->get()
            ->mapWithKeys(fn($k) => [mb_strtolower(trim($k->$kolomKat)) => $k->id]);

        $isbnAda = DB::table('buku')->pluck('isbn')
            ->map(fn($i) => mb_strtolower(trim($i)))->flip();

        $berhasil = 0;
        $dilewati = [];
        $seen = [];

        DB::transaction(function () use ($rows, $penerbit, $kategori, $isbnAda, &$berhasil, &$dilewati, &$seen) {
            foreach ($rows as $i => $r) {
                $no   = $i + 1;
                $isbn = trim($r['isbn'] ?? '');
                $judul = trim($r['judul'] ?? '');
                $tahun = trim($r['tahun_terbit'] ?? '');
                $pubId = $penerbit[mb_strtolower(trim($r['penerbit'] ?? ''))] ?? null;

                if ($isbn === '' || $judul === '') {
                    $dilewati[] = "Baris $no: ISBN/judul kosong";
                    continue;
                }
                if (!preg_match('/^\d{4}$/', $tahun)) {
                    $dilewati[] = "Baris $no: tahun tidak valid";
                    continue;
                }
                if (!$pubId) {
                    $dilewati[] = "Baris $no: penerbit \"" . ($r['penerbit'] ?? '') . "\" tidak ditemukan";
                    continue;
                }
                $key = mb_strtolower($isbn);
                if (isset($isbnAda[$key]) || isset($seen[$key])) {
                    $dilewati[] = "Baris $no: ISBN $isbn sudah ada";
                    continue;
                }
                $seen[$key] = true;

                $bukuId = DB::table('buku')->insertGetId([
                    'isbn'           => $isbn,
                    'judul'          => $judul,
                    'deskripsi'      => $r['deskripsi'] ?? null,
                    'tahun_terbit'   => (int) $tahun,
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

                $this->syncKategori($bukuId, $katIds);
                $berhasil++;
            }
        });

        $redirect = redirect()->route('buku.index')
            ->with('success', "$berhasil buku berhasil ditambahkan.");

        return $dilewati ? $redirect->with('warning', $dilewati) : $redirect;
    }
}
