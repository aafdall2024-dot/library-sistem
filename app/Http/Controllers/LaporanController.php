<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // Filter tanggal opsional jika ingin memfilter laporan
        $dari = $request->input('dari');
        $sampai = $request->input('sampai');

        // Mengambil statistik ringkasan kartu atas
        $totalBuku = DB::table('buku')->count();
        $totalAnggota = DB::table('anggota')->count();
        $totalPeminjaman = DB::table('peminjaman')->count();
        $totalDenda = DB::table('denda')->sum('jumlah_denda') ?? 0;

        // Mengambil data riwayat/rekapitulasi peminjaman untuk tabel laporan
        $query = DB::table('peminjaman')
            ->leftJoin('anggota', 'peminjaman.anggota_id', '=', 'anggota.id')
            ->leftJoin('users', 'anggota.user_id', '=', 'users.id')
            ->select('peminjaman.*', 'users.name as nama_anggota', 'anggota.nomor_kartu_anggota');

        if ($dari && $sampai) {
            $query->whereBetween('peminjaman.created_at', [$dari . ' 00:00:00', $sampai . ' 23:59:59']);
        }

        $laporanList = $query->orderBy('peminjaman.id', 'desc')->paginate(10)->withQueryString();

        return view('laporan.index', compact(
            'totalBuku', 
            'totalAnggota', 
            'totalPeminjaman', 
            'totalDenda', 
            'laporanList', 
            'dari', 
            'sampai'
        ));
    }
}