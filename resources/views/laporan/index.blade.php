@extends('layouts.app')

@section('title', 'Laporan & Statistik — Library Sistem')

@section('content')
<div class="space-y-6 max-w-7xl w-full mx-auto">
    
    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-xl font-extrabold text-slate-900 tracking-tight">Laporan & Statistik Sistem</h1>
            <p class="text-sm text-slate-500 mt-0.5">Rekapitulasi data peminjaman, sirkulasi, dan ringkasan aktivitas perpustakaan.</p>
        </div>
        <div class="flex items-center gap-2">
            <button type="button" onclick="window.print()" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-xs px-4 py-2.5 rounded-xl shadow-md shadow-indigo-600/20 transition-all transform hover:-translate-y-0.5">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                Cetak / PDF
            </button>
        </div>
    </div>

    <!-- Stat Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xl shadow-inner flex-shrink-0">📚</div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Judul Buku</p>
                <h3 class="text-xl font-black text-slate-900 mt-0.5">{{ number_format($totalBuku) }}</h3>
            </div>
        </div>
        <!-- Card 2 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold text-xl shadow-inner flex-shrink-0">👥</div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Anggota</p>
                <h3 class="text-xl font-black text-slate-900 mt-0.5">{{ number_format($totalAnggota) }}</h3>
            </div>
        </div>
        <!-- Card 3 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold text-xl shadow-inner flex-shrink-0">🔄</div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Peminjaman</p>
                <h3 class="text-xl font-black text-slate-900 mt-0.5">{{ number_format($totalPeminjaman) }}</h3>
            </div>
        </div>
        <!-- Card 4 -->
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center gap-4 transition-all hover:shadow-md">
            <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center font-bold text-xl shadow-inner flex-shrink-0">💰</div>
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Akumulasi Denda</p>
                <h3 class="text-xl font-black text-slate-900 mt-0.5">Rp {{ number_format($totalDenda, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>

    <!-- Filter Card & Form Section -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-bold text-slate-900">Riwayat Sirkulasi Peminjaman</h2>
            <p class="text-xs text-slate-500 mt-0.5">Data transaksi peminjaman buku oleh anggota perpustakaan.</p>
        </div>
        <form method="GET" action="{{ url('/admin/laporan') }}" class="flex items-center gap-2 w-full md:w-auto flex-wrap">
            <div class="flex items-center gap-2 bg-slate-50 p-1.5 rounded-xl border border-slate-200">
                <input type="date" name="dari" value="{{ $dari ?? '' }}" class="bg-transparent text-xs text-slate-700 px-2 py-1 focus:outline-none" title="Dari Tanggal">
                <span class="text-slate-400 text-xs">s/d</span>
                <input type="date" name="sampai" value="{{ $sampai ?? '' }}" class="bg-transparent text-xs text-slate-700 px-2 py-1 focus:outline-none" title="Sampai Tanggal">
            </div>
            <button type="submit" class="px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs rounded-xl transition shadow-sm">
                Filter Data
            </button>
        </form>
    </div>

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between bg-slate-50/50">
            <h4 class="font-bold text-slate-800 text-xs tracking-wider uppercase">Tabel Rekapitulasi Peminjaman</h4>
            <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full border border-indigo-100">
                Total: {{ isset($laporanList) && method_exists($laporanList, 'total') ? $laporanList->total() : count($laporanList ?? []) }} Transaksi
            </span>
        </div>

        @if (isset($laporanList) && count($laporanList))
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/70 border-b border-slate-200 text-[11px] font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3.5 px-6">No</th>
                            <th class="py-3.5 px-6">No. Kartu</th>
                            <th class="py-3.5 px-6">Nama Anggota</th>
                            <th class="py-3.5 px-6">Tanggal Pinjam</th>
                            <th class="py-3.5 px-6">Batas Kembali</th>
                            <th class="py-3.5 px-6">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                    @foreach ($laporanList as $lap)
                        <tr class="hover:bg-slate-50/60 transition-all">
                            <td class="py-4 px-6 font-bold text-indigo-600">{{ $loop->iteration }}</td>
                            <td class="py-4 px-6 text-slate-600 font-semibold text-xs">{{ $lap->nomor_kartu_anggota ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-900 font-medium">{{ $lap->nama_anggota ?? 'Umum / Tamu' }}</td>
                            <td class="py-4 px-6 text-slate-600 text-xs">{{ $lap->created_at ?? '-' }}</td>
                            <td class="py-4 px-6 text-slate-600 text-xs">{{ $lap->tanggal_kembali ?? '-' }}</td>
                            <td class="py-4 px-6">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold border 
                                    {{ ($lap->status ?? '') == 'selesai' ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200' }}">
                                    {{ ucfirst($lap->status ?? 'dipinjam') }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if (method_exists($laporanList, 'hasPages') && $laporanList->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500 bg-slate-50/30">
                    <span>Halaman {{ $laporanList->currentPage() }} dari {{ $laporanList->lastPage() }}</span>
                    <div class="flex items-center gap-1.5">
                        @if ($laporanList->onFirstPage()) 
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-medium cursor-not-allowed">Sebelumnya</span>
                        @else 
                            <a href="{{ $laporanList->previousPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-medium transition">Sebelumnya</a> 
                        @endif

                        @if ($laporanList->hasMorePages()) 
                            <a href="{{ $laporanList->nextPageUrl() }}" class="px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-slate-700 hover:bg-slate-50 font-medium transition">Berikutnya</a>
                        @else 
                            <span class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-medium cursor-not-allowed">Berikutnya</span> 
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="py-16 px-6 text-center text-slate-400">
                <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3 text-lg font-bold">📋</div>
                <h5 class="text-slate-700 font-bold text-sm mb-1">Belum ada data transaksi laporan</h5>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">Data rekapitulasi akan muncul secara otomatis saat ada aktivitas peminjaman buku.</p>
            </div>
        @endif
    </div>

</div>
@endsection