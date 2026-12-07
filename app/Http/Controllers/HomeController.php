<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $totalBuku      = DB::table('buku')->count();
        $totalEksemplar = DB::table('eksemplar_buku')->count();
        $totalDigital   = DB::table('berkas_digital')->count();
        $totalAnggota   = DB::table('anggota')->count();

        // Lakukan join ke tabel eksemplar_buku dan rak untuk mengambil kode_rak
        $query = DB::table('buku')
            ->leftJoin('eksemplar_buku', 'buku.id', '=', 'eksemplar_buku.buku_id')
            ->leftJoin('rak', 'eksemplar_buku.rak_id', '=', 'rak.id')
            ->select('buku.*', 'rak.kode_rak as kode_rak');

        if ($request->filled('q')) {
            $query->where('buku.judul', 'like', '%' . $request->q . '%'); // Sesuaikan 'judul' dengan nama kolom asli di tabel buku
        }

        $bukuTerbaru = $query->latest('buku.id')->take(8)->get();

        return view('welcome', compact(
            'totalBuku',
            'totalEksemplar',
            'totalDigital',
            'totalAnggota',
            'bukuTerbaru'
        ));
    }
}
