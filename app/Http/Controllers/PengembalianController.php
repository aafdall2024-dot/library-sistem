<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        // Riwayat pengembalian
        $riwayat = DB::table('pengembalian as k')
            ->join('peminjaman as p', 'p.id', '=', 'k.loan_id')
            ->join('anggota as a', 'a.id', '=', 'p.anggota_id')
            ->join('users as ua', 'ua.id', '=', 'a.user_id')          // nama anggota
            ->leftJoin('users as u', 'u.id', '=', 'k.petugas_id')     // nama petugas
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('k.code_pengembalian', 'like', "%$q%")
                        ->orWhere('p.kode_transaksi', 'like', "%$q%")
                        ->orWhere('ua.name', 'like', "%$q%")
                        ->orWhere('a.nomor_kartu_anggota', 'like', "%$q%");
                });
            })
            ->select(
                'k.id',
                'k.code_pengembalian',
                'k.tanggal_kembali',
                'k.loan_id',
                'p.kode_transaksi',
                'p.tanggal_jatuh_tempo',
                'p.status',
                'ua.name as nama_anggota',
                'a.nomor_kartu_anggota',
                'u.name as nama_petugas'
            )
            ->orderByDesc('k.id')
            ->paginate(10)
            ->withQueryString();

        $loanIds = $riwayat->pluck('loan_id')->unique();

        // Buku yang sudah dikembalikan per peminjaman
        $detail = DB::table('detail_peminjaman as d')
            ->join('eksemplar_buku as e', 'e.id', '=', 'd.eksemplar_id')
            ->join('buku as b', 'b.id', '=', 'e.buku_id')
            ->whereIn('d.peminjaman_id', $loanIds)
            ->where('d.status', 'Dikembalikan')
            ->select('d.peminjaman_id', 'b.judul', 'e.kode_barcode')
            ->get()
            ->groupBy('peminjaman_id');
        $denda = DB::table('denda')
            ->whereIn('id_peminjaman', $loanIds)
            ->get()
            ->keyBy('id_peminjaman');

        // Peminjaman yang belum dikembalikan
       $belumKembali = DB::table('peminjaman as p')
    ->join('anggota as a', 'a.id', '=', 'p.anggota_id')
    ->join('users as ua', 'ua.id', '=', 'a.user_id')
    ->where('p.status', 'Aktif')
    ->when($q !== '', function ($query) use ($q) {
        $query->where(function ($w) use ($q) {
            $w->where('p.kode_transaksi', 'like', "%$q%")
              ->orWhere('ua.name', 'like', "%$q%")
              ->orWhere('a.nomor_kartu_anggota', 'like', "%$q%");
        });
    })
    ->select('p.id', 'p.kode_transaksi', 'p.tanggal_jatuh_tempo',
             'ua.name as nama_anggota', 'a.nomor_kartu_anggota')
    ->orderBy('p.tanggal_jatuh_tempo')
    ->limit(10)
    ->get();

        return view('pengembalian.index', compact('riwayat', 'detail', 'denda', 'belumKembali', 'q'));
    }
}
