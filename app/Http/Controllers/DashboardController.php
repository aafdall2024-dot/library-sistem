<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku       = DB::table('buku')->count();
        $totalAnggota    = DB::table('anggota')->count();
        $totalPeminjaman = DB::table('detail_peminjaman')->where('status', 'Dipinjam')->count();
        $totalDenda = DB::table('denda')->where('status', 'BELUM_BAYAR')->sum('jumlah_denda');


        return view('profile.dashboard', compact('totalBuku', 'totalAnggota', 'totalPeminjaman', 'totalDenda',));
    }
}
