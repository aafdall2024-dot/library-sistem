<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // ── Statistik utama (query asli) ───────────────────────────────────
        $totalBuku       = DB::table('buku')->count();
        $totalAnggota    = DB::table('anggota')->count();
        $totalPeminjaman = DB::table('detail_peminjaman')->where('status', 'Dipinjam')->count();
        $totalDenda      = DB::table('denda')->where('status', 'BELUM_BAYAR')->sum('jumlah_denda');

        // ── Data tambahan ──────────────────────────────────────────────────
        // CATATAN: nama tabel/kolom di bawah adalah ASUMSI. Kalau satu bagian
        // dashboard kosong padahal datanya ada, buka storage/logs/laravel.log:
        // pesan "Unknown column ..." / "Base table ... not found" menunjukkan
        // nama mana yang perlu diganti.

        // 6 peminjaman terbaru
        $peminjamanTerbaru = $this->safe(fn () => DB::table('detail_peminjaman as d')
            ->join('peminjaman as p', 'p.id_peminjaman', '=', 'd.id_peminjaman')
            ->join('anggota as a', 'a.id_anggota', '=', 'p.id_anggota')
            ->join('buku as b', 'b.id_buku', '=', 'd.id_buku')
            ->select('a.nama as nama_anggota', 'b.judul', 'p.tanggal_pinjam', 'd.status')
            ->orderByDesc('p.tanggal_pinjam')
            ->limit(6)
            ->get());

        // Buku lewat jatuh tempo dan belum dikembalikan
        $peminjamanTerlambat = $this->safe(fn () => DB::table('detail_peminjaman as d')
            ->join('peminjaman as p', 'p.id_peminjaman', '=', 'd.id_peminjaman')
            ->join('anggota as a', 'a.id_anggota', '=', 'p.id_anggota')
            ->join('buku as b', 'b.id_buku', '=', 'd.id_buku')
            ->where('d.status', 'Dipinjam')
            ->whereDate('d.tanggal_jatuh_tempo', '<', now()->toDateString())
            ->select('a.nama as nama_anggota', 'b.judul', 'd.tanggal_jatuh_tempo')
            ->orderBy('d.tanggal_jatuh_tempo')
            ->limit(5)
            ->get());

        $jumlahTerlambat = $this->safe(fn () => DB::table('detail_peminjaman')
            ->where('status', 'Dipinjam')
            ->whereDate('tanggal_jatuh_tempo', '<', now()->toDateString())
            ->count(), 0);

        // 5 buku paling sering dipinjam
        $bukuPopuler = $this->safe(fn () => DB::table('detail_peminjaman as d')
            ->join('buku as b', 'b.id_buku', '=', 'd.id_buku')
            ->select('b.judul', DB::raw('COUNT(*) as total'))
            ->groupBy('b.id_buku', 'b.judul')
            ->orderByDesc('total')
            ->limit(5)
            ->get());

        // 5 anggota terbaru
        $anggotaTerbaru = $this->safe(fn () => DB::table('anggota')
            ->orderByDesc('id_anggota')
            ->limit(5)
            ->get());

        // Grafik: jumlah peminjaman per bulan (6 bulan terakhir)
        $grafikPeminjaman = $this->safe(function () {
            $mulai = now()->startOfMonth()->subMonths(5);

            $perBulan = DB::table('peminjaman')
                ->where('tanggal_pinjam', '>=', $mulai->toDateString())
                ->pluck('tanggal_pinjam')
                ->countBy(fn ($tgl) => Carbon::parse($tgl)->format('Y-m'));

            return collect(range(0, 5))->map(function ($i) use ($mulai, $perBulan) {
                $bulan = $mulai->copy()->addMonths($i);
                return [
                    'label' => $bulan->locale('id')->translatedFormat('M'),
                    'total' => (int) ($perBulan[$bulan->format('Y-m')] ?? 0),
                ];
            });
        });

        return view('profile.dashboard', compact(
            'totalBuku',
            'totalAnggota',
            'totalPeminjaman',
            'totalDenda',
            'peminjamanTerbaru',
            'peminjamanTerlambat',
            'jumlahTerlambat',
            'bukuPopuler',
            'anggotaTerbaru',
            'grafikPeminjaman',
        ));
    }

    /**
     * Jalankan query; kalau gagal, catat error dan kembalikan nilai default.
     */
    private function safe(callable $query, $default = null)
    {
        try {
            return $query();
        } catch (\Throwable $e) {
            report($e);
            return $default ?? collect();
        }
    }
}