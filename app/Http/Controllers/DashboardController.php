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
        $totalPeminjaman = DB::table('peminjaman')->count();
        $totalDenda      = DB::table('denda')->sum('jumlah_denda') ?? 0;

        return view('profile.dashboard', compact('totalBuku', 'totalAnggota', 'totalPeminjaman', 'totalDenda'));
    }
}