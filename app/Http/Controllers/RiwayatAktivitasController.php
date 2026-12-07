<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RiwayatAktivitasController extends Controller
{
    public function index(Request $request)
    {
        // Mengambil data langsung dari tabel peminjaman tanpa join yang error
        $query = DB::table('peminjaman');

        if ($request->filled('q')) {
            $query->where('id', 'like', '%' . $request->q . '%');
        }

        $riwayatList = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('riwayat-aktivitas.index', compact('riwayatList'));
    }
}