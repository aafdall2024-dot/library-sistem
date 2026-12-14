<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends Controller
{
    // Lama pinjam default (hari)
    private const LAMA_DEFAULT = 7;

    // Denda keterlambatan: Rp per buku per hari
    private const TARIF_DENDA_PER_HARI = 1000;

    // Denda buku rusak: Rp per buku (0 = tidak ada denda)
    private const DENDA_BUKU_RUSAK = 0;

    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');
        $today  = now()->toDateString();

        // Nama anggota ada di tabel users (anggota.user_id -> users.id)
        $query = DB::table('peminjaman as p')
            ->join('anggota as a', 'a.id', '=', 'p.anggota_id')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->select('p.*', 'u.name as nama_anggota', 'a.nomor_kartu_anggota')
            ->orderByDesc('p.id');

        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->where('p.kode_transaksi', 'like', "%{$q}%")
                  ->orWhere('u.name', 'like', "%{$q}%")
                  ->orWhere('a.nomor_kartu_anggota', 'like', "%{$q}%");
            });
        }

        if ($status === 'Terlambat') {
            $query->where('p.status', 'Aktif')->where('p.tanggal_jatuh_tempo', '<', $today);
        } elseif (in_array($status, ['Aktif', 'Selesai'], true)) {
            $query->where('p.status', $status);
        }

        $peminjamanList = $query->paginate(10)->withQueryString();

        // Daftar buku per transaksi (satu query untuk semua baris di halaman ini)
        $detail = DB::table('detail_peminjaman as d')
            ->join('eksemplar_buku as e', 'e.id', '=', 'd.eksemplar_id')
            ->join('buku as b', 'b.id', '=', 'e.buku_id')
            ->whereIn('d.peminjaman_id', $peminjamanList->pluck('id'))
            ->select('d.peminjaman_id', 'b.judul', 'e.kode_barcode', 'd.status')
            ->get()
            ->groupBy('peminjaman_id');

        // Denda per transaksi (satu query untuk semua baris di halaman ini)
        $denda = DB::table('denda')
            ->whereIn('id_peminjaman', $peminjamanList->pluck('id'))
            ->get()
            ->keyBy('id_peminjaman');

        // Anggota aktif beserta sisa kuota pinjam
        $anggotaList = DB::table('anggota as a')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->whereNull('a.deleted_at')
            ->orderBy('u.name')
            ->selectRaw("a.id, u.name as nama, a.nomor_kartu_anggota as kartu, a.maksimal_peminjaman as maks,
                (select count(*) from detail_peminjaman d
                   join peminjaman p on p.id = d.peminjaman_id
                  where p.anggota_id = a.id and d.status = 'Dipinjam') as sedang_dipinjam")
            ->get()
            ->map(fn ($a) => (object) [
                'id'   => $a->id,
                'nama' => $a->nama,
                'kartu' => $a->kartu,
                'sisa' => max(0, (int) $a->maks - (int) $a->sedang_dipinjam),
            ]);

        $eksemplarTersedia = DB::table('eksemplar_buku as e')
            ->join('buku as b', 'b.id', '=', 'e.buku_id')
            ->where('e.status', 'tersedia')
            ->where('e.kondisi', 'baik')
            ->orderBy('b.judul')
            ->select('e.id', 'e.kode_barcode', 'b.judul')
            ->get();

        return view('peminjaman.index', [
            'peminjamanList'    => $peminjamanList,
            'detail'            => $detail,
            'denda'             => $denda,
            'anggotaList'       => $anggotaList,
            'eksemplarTersedia' => $eksemplarTersedia,
            'q'                 => $q,
            'status'            => $status,
            'lamaDefault'       => self::LAMA_DEFAULT,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'anggota_id'     => ['required', 'integer', Rule::exists('anggota', 'id')->whereNull('deleted_at')],
            'eksemplar_id'   => ['required', 'array', 'min:1'],
            'eksemplar_id.*' => ['integer', 'distinct'],
            'lama_hari'      => ['required', 'integer', 'min:1', 'max:30'],
        ], [
            'anggota_id.required'   => 'Pilih anggota peminjam.',
            'anggota_id.exists'     => 'Anggota tidak ditemukan atau sudah tidak aktif.',
            'eksemplar_id.required' => 'Pilih minimal satu buku.',
        ]);

        $ids = array_map('intval', $data['eksemplar_id']);

        $kode = DB::transaction(function () use ($data, $ids) {
            // Cek kuota pinjam anggota
            $anggota = DB::table('anggota')->where('id', $data['anggota_id'])->lockForUpdate()->first();

            $sedangDipinjam = DB::table('detail_peminjaman as d')
                ->join('peminjaman as p', 'p.id', '=', 'd.peminjaman_id')
                ->where('p.anggota_id', $anggota->id)
                ->where('d.status', 'Dipinjam')
                ->count();

            $sisa = max(0, (int) $anggota->maksimal_peminjaman - $sedangDipinjam);

            if (count($ids) > $sisa) {
                throw ValidationException::withMessages([
                    'eksemplar_id' => "Kuota pinjam anggota ini tersisa {$sisa} buku "
                        . "(maksimal {$anggota->maksimal_peminjaman}, sedang dipinjam {$sedangDipinjam}).",
                ]);
            }

            // Kunci baris eksemplar agar tidak dipinjam dua kali bersamaan
            $tersedia = DB::table('eksemplar_buku')
                ->whereIn('id', $ids)
                ->where('status', 'tersedia')
                ->where('kondisi', 'baik')
                ->lockForUpdate()
                ->pluck('id');

            if ($tersedia->count() !== count($ids)) {
                throw ValidationException::withMessages([
                    'eksemplar_id' => 'Ada buku yang sudah tidak tersedia. Muat ulang halaman lalu pilih lagi.',
                ]);
            }

            $kode   = $this->buatKodeTransaksi();
            $pinjam = now();

            $peminjamanId = DB::table('peminjaman')->insertGetId([
                'kode_transaksi'      => $kode,
                'anggota_id'          => $anggota->id,
                'petugas_id'          => Auth::id(),
                'tanggal_pinjam'      => $pinjam->toDateString(),
                'tanggal_jatuh_tempo' => $pinjam->copy()->addDays((int) $data['lama_hari'])->toDateString(),
                'tanggal_kembali'     => null,
                'status'              => 'Aktif',
            ]);

            DB::table('detail_peminjaman')->insert(
                array_map(fn ($eid) => [
                    'peminjaman_id' => $peminjamanId,
                    'eksemplar_id'  => $eid,
                    'status'        => 'Dipinjam',
                ], $ids)
            );

            DB::table('eksemplar_buku')->whereIn('id', $ids)->update(['status' => 'dipinjam']);

            return $kode;
        });

        return redirect()->route('peminjaman.index')
            ->with('success', "Peminjaman {$kode} berhasil dicatat.");
    }

    // Halaman form pengembalian
    public function formKembali($id)
    {
        $peminjaman = DB::table('peminjaman as p')
            ->leftJoin('anggota as a', 'a.id', '=', 'p.anggota_id')
            ->leftJoin('users as u', 'u.id', '=', 'a.user_id')
            ->where('p.id', $id)
            ->select('p.*', 'u.name as nama_anggota', 'a.nomor_kartu_anggota')
            ->first();

        abort_if(!$peminjaman, 404);

        $items = DB::table('detail_peminjaman as d')
            ->join('eksemplar_buku as e', 'e.id', '=', 'd.eksemplar_id')
            ->join('buku as b', 'b.id', '=', 'e.buku_id')
            ->where('d.peminjaman_id', $id)
            ->where('d.status', 'Dipinjam')
            ->orderBy('b.judul')
            ->select('d.id as detail_id', 'd.eksemplar_id', 'e.kode_barcode', 'b.judul')
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('peminjaman.index')
                ->with('success', "Semua buku pada transaksi {$peminjaman->kode_transaksi} sudah dikembalikan.");
        }

        return view('peminjaman.kembali', [
            'peminjaman' => $peminjaman,
            'items'      => $items,
            'tarif'      => self::TARIF_DENDA_PER_HARI,
            'dendaRusak' => self::DENDA_BUKU_RUSAK,
        ]);
    }

    // Proses pengembalian (boleh sebagian)
    public function kembali(Request $request, $id)
    {
        $request->validate([
            'detail_id'    => ['required', 'array', 'min:1'],
            'detail_id.*'  => ['integer', 'distinct'],
            'kondisi'      => ['nullable', 'array'],
            'kondisi.*'    => ['in:baik,rusak'],
            'catatan'      => ['nullable', 'array'],
            'catatan.*'    => ['nullable', 'string', 'max:500'],
        ], [
            'detail_id.required' => 'Pilih minimal satu buku yang dikembalikan.',
        ]);

        $detailIds = array_map('intval', $request->input('detail_id'));
        $kondisi   = (array) $request->input('kondisi', []);
        $catatan   = (array) $request->input('catatan', []);

        [$statusBaik, $statusRusak] = $this->statusDetailPengembalian();

        [$kode, $denda] = DB::transaction(function () use ($id, $detailIds, $kondisi, $catatan, $statusBaik, $statusRusak) {
            $peminjaman = DB::table('peminjaman')->where('id', $id)->lockForUpdate()->first();

            if (!$peminjaman) {
                throw ValidationException::withMessages(['detail_id' => 'Transaksi tidak ditemukan.']);
            }

            // Hanya buku yang memang masih berstatus dipinjam di transaksi ini
            $rows = DB::table('detail_peminjaman')
                ->where('peminjaman_id', $id)
                ->whereIn('id', $detailIds)
                ->where('status', 'Dipinjam')
                ->lockForUpdate()
                ->get();

            if ($rows->count() !== count($detailIds)) {
                throw ValidationException::withMessages([
                    'detail_id' => 'Ada buku yang sudah dikembalikan. Muat ulang halaman lalu pilih lagi.',
                ]);
            }

            $hariIni = now()->toDateString();
            $kode    = $this->buatKodePengembalian();

            $pengembalianId = DB::table('pengembalian')->insertGetId([
                'code_pengembalian' => $kode,
                'petugas_id'        => Auth::id(),
                'loan_id'           => $id,
                'tanggal_kembali'   => $hariIni,
            ]);

            $jumlahRusak = 0;

            foreach ($rows as $row) {
                $rusak = ($kondisi[$row->id] ?? 'baik') === 'rusak';
                if ($rusak) {
                    $jumlahRusak++;
                }

                DB::table('detail_pengembalian')->insert([
                    'pengembaliian_id'      => $pengembalianId, // ejaan kolom mengikuti tabelmu
                    'detail_peminjaman_id'  => $row->id,
                    'eksemplar_id'          => $row->eksemplar_id,
                    'status'                => $rusak ? $statusRusak : $statusBaik,
                    'catatan'               => $catatan[$row->id] ?? null,
                ]);

                DB::table('detail_peminjaman')->where('id', $row->id)->update(['status' => 'Dikembalikan']);

                // Eksemplar kembali ke rak. Kalau rusak, kondisinya ditandai rusak
                // sehingga tidak ikut daftar tersedia (kondisi harus 'baik').
                $update = ['status' => 'tersedia'];
                if ($rusak) {
                    $update['kondisi'] = 'rusak';
                }
                DB::table('eksemplar_buku')->where('id', $row->eksemplar_id)->update($update);
            }

            // Denda: hari terlambat x tarif x jumlah buku yang dikembalikan sekarang (+ denda buku rusak)
            $jatuhTempo = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
            $hariTelat  = max(0, (int) floor($jatuhTempo->diffInDays(now()->startOfDay(), false)));
            $denda      = ($hariTelat * self::TARIF_DENDA_PER_HARI * $rows->count())
                        + ($jumlahRusak * self::DENDA_BUKU_RUSAK);

            if ($denda > 0) {
                $ada = DB::table('denda')->where('id_peminjaman', $id)->lockForUpdate()->first();

                if ($ada) {
                    DB::table('denda')->where('id', $ada->id)->update([
                        'jumlah_denda' => $ada->jumlah_denda + $denda,
                        'status'       => 'BELUM_BAYAR',
                    ]);
                } else {
                    DB::table('denda')->insert([
                        'id_peminjaman' => $id,
                        'jumlah_denda'  => $denda,
                        'status'        => 'BELUM_BAYAR',
                    ]);
                }
            }

            // Transaksi selesai kalau tidak ada lagi buku yang dipinjam
            $sisa = DB::table('detail_peminjaman')
                ->where('peminjaman_id', $id)
                ->where('status', 'Dipinjam')
                ->count();

            if ($sisa === 0) {
                DB::table('peminjaman')->where('id', $id)->update([
                    'status'          => 'Selesai',
                    'tanggal_kembali' => $hariIni,
                ]);
            }

            return [$kode, $denda];
        });

        $pesan = "Pengembalian {$kode} berhasil dicatat.";
        if ($denda > 0) {
            $pesan .= ' Denda: Rp ' . number_format($denda, 0, ',', '.') . '.';
        }

        return redirect()->route('pengembalian.index')->with('success', 'Pengembalian berhasil diproses.');
    }

    // Tandai denda sebuah transaksi sebagai lunas ($id = id peminjaman)
    public function lunasi($id)
    {
        $diubah = DB::table('denda')
            ->where('id_peminjaman', $id)
            ->where('status', 'BELUM_BAYAR')
            ->update(['status' => 'LUNAS']);

        return back()->with('success', $diubah ? 'Denda ditandai lunas.' : 'Tidak ada denda yang belum dibayar.');
    }

    // Kode unik: KMB-20261209143005-42
    private function buatKodePengembalian(): string
    {
        do {
            $kode = 'KMB-' . now()->format('YmdHis') . '-' . random_int(10, 99);
        } while (DB::table('pengembalian')->where('code_pengembalian', $kode)->exists());

        return $kode;
    }

    // Baca nilai enum kolom status di detail_pengembalian, supaya tidak salah ketik
    private function statusDetailPengembalian(): array
    {
        $kolom = DB::selectOne("SHOW COLUMNS FROM detail_pengembalian LIKE 'status'");
        preg_match_all("/'([^']+)'/", $kolom->Type ?? '', $m);
        $opsi = collect($m[1] ?? []);

        $baik  = $opsi->first(fn ($o) => stripos($o, 'baik') !== false)  ?? 'Dikembalikan_baik';
        $rusak = $opsi->first(fn ($o) => stripos($o, 'rusak') !== false) ?? 'Dikembalikan_rusak';

        return [$baik, $rusak];
    }

    // Format: PJM-20261208-001 (nomor urut reset tiap hari)
    private function buatKodeTransaksi(): string
    {
        $prefix = 'PJM-' . now()->format('Ymd') . '-';

        $terakhir = DB::table('peminjaman')
            ->where('kode_transaksi', 'like', $prefix . '%')
            ->orderByDesc('kode_transaksi')
            ->lockForUpdate()
            ->value('kode_transaksi');

        $urut = $terakhir ? ((int) substr($terakhir, -3)) + 1 : 1;

        return $prefix . str_pad((string) $urut, 3, '0', STR_PAD_LEFT);
    }
}