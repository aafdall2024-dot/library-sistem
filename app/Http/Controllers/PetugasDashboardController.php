<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Support\Facades\DB;

class PetugasDashboardController extends Controller
{
    public function index()
    {
        $hariIni = now()->toDateString();

        $stats = [
            'buku'      => Buku::count(),
            'anggota'   => DB::table('anggota')->whereNull('deleted_at')->count(),
            'dipinjam'  => DB::table('peminjaman')->where('status', 'Aktif')->count(),
            'terlambat' => DB::table('peminjaman')
                            ->where('status', 'Aktif')
                            ->whereDate('tanggal_jatuh_tempo', '<', $hariIni)
                            ->count(),
        ];

        // Peminjaman aktif, yang paling dekat/lewat jatuh tempo di atas
        $pinjamanAktif = DB::table('peminjaman as p')
            ->join('anggota as a', 'a.id', '=', 'p.anggota_id')
            ->join('users as u', 'u.id', '=', 'a.user_id')
            ->where('p.status', 'Aktif')
            ->orderBy('p.tanggal_jatuh_tempo')
            ->limit(8)
            ->select('p.id', 'p.kode_transaksi', 'p.tanggal_pinjam', 'p.tanggal_jatuh_tempo', 'u.name as nama_anggota')
            ->get();

        return view('dashboard.petugas', compact('stats', 'pinjamanAktif'));
    }
}