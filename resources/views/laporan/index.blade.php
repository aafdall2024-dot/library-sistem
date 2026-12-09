@extends('layouts.app')

@section('title', 'Laporan & Statistik — Library Sistem')

@push('styles')
<style>
    @media print {
        aside, header, .no-print { display: none !important; }
        body { display: block !important; height: auto !important; overflow: visible !important; background: #fff !important; }
        main { padding: 0 !important; }
    }
</style>
@endpush

@section('content')
@php
    // Format tanggal; menerima null / string / Carbon
    $fmt = function ($d) {
        if (empty($d)) return null;
        try { return \Carbon\Carbon::parse($d)->translatedFormat('d M Y'); } catch (\Throwable $e) { return (string) $d; }
    };

    $stats = [
        ['Total Judul Buku',  number_format($totalBuku),
            'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['Total Anggota',     number_format($totalAnggota),
            'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['Total Peminjaman',  number_format($totalPeminjaman),
            'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
        ['Akumulasi Denda',   'Rp ' . number_format($totalDenda, 0, ',', '.'),
            'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    $filterAktif = !empty($dari ?? null) || !empty($sampai ?? null);
    $total = isset($laporanList) && method_exists($laporanList, 'total') ? $laporanList->total() : count($laporanList ?? []);
@endphp

<div class="space-y-6 max-w-7xl w-full mx-auto">

    <!-- Header Page -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Laporan & Statistik</h1>
            <p class="text-sm text-slate-500 mt-1">Rekapitulasi data peminjaman, sirkulasi, dan ringkasan aktivitas perpustakaan.</p>
        </div>
        <button type="button" onclick="window.print()" class="no-print inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-600/25 transition-all hover:-translate-y-0.5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
            </svg>
            Cetak / PDF
        </button>
    </div>

    <!-- Kartu statistik (ikon monokrom) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($stats as [$label, $value, $icon])
            <div class="group bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm transition-all hover:shadow-md hover:-translate-y-0.5">
                <div class="flex items-start justify-between">
                    <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">{{ $label }}</p>
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center transition-colors group-hover:bg-indigo-600 group-hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}" />
                        </svg>
                    </div>
                </div>
                <h3 class="text-3xl font-extrabold text-slate-900 mt-3 tracking-tight">{{ $value }}</h3>
            </div>
        @endforeach
    </div>

    <!-- Filter -->
    <div class="no-print bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col lg:flex-row lg:items-end justify-between gap-5">
        <div>
            <h2 class="text-base font-bold text-slate-900">Riwayat Sirkulasi Peminjaman</h2>
            <p class="text-xs text-slate-500 mt-1">Data transaksi peminjaman buku oleh anggota perpustakaan.</p>
        </div>
        <form method="GET" action="{{ url('/admin/laporan') }}" class="flex items-end gap-3 flex-wrap">
            <div>
                <label for="dari" class="block text-[11px] font-semibold text-slate-500 mb-1">Dari tanggal</label>
                <input id="dari" type="date" name="dari" value="{{ $dari ?? '' }}"
                       class="text-sm text-slate-700 bg-white border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500">
            </div>
            <div>
                <label for="sampai" class="block text-[11px] font-semibold text-slate-500 mb-1">Sampai tanggal</label>
                <input id="sampai" type="date" name="sampai" value="{{ $sampai ?? '' }}"
                       class="text-sm text-slate-700 bg-white border border-slate-200 rounded-xl px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500">
            </div>
            <button type="submit" class="px-5 py-2.5 bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm rounded-xl transition shadow-sm">
                Filter Data
            </button>
            @if ($filterAktif)
                <a href="{{ url('/admin/laporan') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold text-sm rounded-xl transition">Reset</a>
            @endif
        </form>
    </div>

    <!-- Tabel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between gap-3 flex-wrap">
            <h4 class="font-bold text-slate-800 text-xs tracking-wider uppercase">Tabel Rekapitulasi Peminjaman</h4>
            <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                Total: {{ $total }} Transaksi
            </span>
        </div>

        @if (isset($laporanList) && count($laporanList))
            <div class="overflow-x-auto">
                <table class="w-full text-left border-separate border-spacing-0 min-w-[760px]">
                    <thead>
                        <tr class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="py-3.5 pl-6 pr-3 bg-slate-50 border-b border-slate-100">No</th>
                            <th class="py-3.5 px-3 bg-slate-50 border-b border-slate-100">Anggota</th>
                            <th class="py-3.5 px-3 bg-slate-50 border-b border-slate-100">No. Kartu</th>
                            <th class="py-3.5 px-3 bg-slate-50 border-b border-slate-100">Tanggal Pinjam</th>
                            <th class="py-3.5 px-3 bg-slate-50 border-b border-slate-100">Batas Kembali</th>
                            <th class="py-3.5 pl-3 pr-6 bg-slate-50 border-b border-slate-100">Status</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                    @foreach ($laporanList as $lap)
                        @php
                            $no     = method_exists($laporanList, 'firstItem') ? $laporanList->firstItem() + $loop->index : $loop->iteration;
                            $nama   = $lap->nama_anggota ?? 'Umum / Tamu';
                            $pinjam = $fmt($lap->tanggal_pinjam ?? $lap->created_at ?? null);
                            $batas  = $fmt($lap->tanggal_jatuh_tempo ?? $lap->jatuh_tempo ?? $lap->tanggal_kembali ?? null);
                            $status = strtolower($lap->status ?? 'aktif');
                            $cls = in_array($status, ['selesai', 'dikembalikan'])
                                ? 'bg-emerald-50 text-emerald-700'
                                : ($status === 'terlambat' ? 'bg-rose-50 text-rose-700' : 'bg-indigo-50 text-indigo-700');
                        @endphp
                        <tr class="group">
                            <td class="py-4 pl-6 pr-3 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition">
                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-slate-100 text-slate-600 text-xs font-bold">{{ $no }}</span>
                            </td>
                            <td class="py-4 px-3 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                                        {{ strtoupper(mb_substr($nama, 0, 1)) }}
                                    </div>
                                    <span class="font-semibold text-slate-900">{{ $nama }}</span>
                                </div>
                            </td>
                            <td class="py-4 px-3 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition">
                                <span class="inline-block font-mono text-xs font-bold text-slate-600 border border-dashed border-slate-300 rounded-lg px-2.5 py-1">
                                    {{ $lap->nomor_kartu_anggota ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-3 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition text-slate-600">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $pinjam ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 px-3 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition text-slate-600">
                                <span class="inline-flex items-center gap-2">
                                    <svg class="w-4 h-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    {{ $batas ?? '-' }}
                                </span>
                            </td>
                            <td class="py-4 pl-3 pr-6 border-b border-slate-100 group-last:border-0 group-hover:bg-slate-50/70 transition">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $cls }}">
                                    <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
                                    {{ ucfirst($status) }}
                                </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            @if (method_exists($laporanList, 'hasPages') && $laporanList->hasPages())
                @php $pg = $laporanList->appends(request()->query()); @endphp
                <div class="no-print px-6 py-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-500">
                    <span>Halaman {{ $pg->currentPage() }} dari {{ $pg->lastPage() }}</span>
                    <div class="flex items-center gap-2">
                        @if ($pg->onFirstPage())
                            <span class="px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-medium cursor-not-allowed">Sebelumnya</span>
                        @else
                            <a href="{{ $pg->previousPageUrl() }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium transition">Sebelumnya</a>
                        @endif
                        @if ($pg->hasMorePages())
                            <a href="{{ $pg->nextPageUrl() }}" class="px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-700 hover:bg-slate-200 font-medium transition">Berikutnya</a>
                        @else
                            <span class="px-3.5 py-1.5 rounded-lg bg-slate-100 text-slate-400 font-medium cursor-not-allowed">Berikutnya</span>
                        @endif
                    </div>
                </div>
            @endif
        @else
            <div class="py-16 px-6 text-center">
                <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-4">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                </div>
                <h5 class="text-slate-800 font-bold text-sm mb-1">Belum ada data transaksi laporan</h5>
                <p class="text-xs text-slate-400 max-w-sm mx-auto">Data rekapitulasi akan muncul secara otomatis saat ada aktivitas peminjaman buku.</p>
            </div>
        @endif
    </div>

</div>
@endsection