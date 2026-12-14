@extends('layouts.app')

@section('title', 'Dashboard Administrator — Library Sistem')

@section('content')

@php
    $peminjamanTerbaru   = $peminjamanTerbaru   ?? collect();
    $peminjamanTerlambat = $peminjamanTerlambat ?? collect();
    $bukuPopuler         = $bukuPopuler         ?? collect();
    $anggotaTerbaru      = $anggotaTerbaru      ?? collect();
    $grafikPeminjaman    = $grafikPeminjaman    ?? collect();
    $jumlahTerlambat     = $jumlahTerlambat     ?? 0;

    $maxPopuler = max(1, (int) ($bukuPopuler->max('total') ?? 1));
    $maxGrafik  = max(1, (int) ($grafikPeminjaman->max('total') ?? 1));
    $adaGrafik  = $grafikPeminjaman->sum('total') > 0;
    $lastIndex  = $grafikPeminjaman->count() - 1;

    $persenDipinjam = ($totalBuku ?? 0) > 0
        ? min(100, round(($totalPeminjaman ?? 0) / $totalBuku * 100))
        : 0;

    // SVG sparkline mini (0..100) untuk tiap kartu KPI
    $sparkKoleksi   = '0,72 18,64 36,68 54,44 72,48 90,26 100,18';
    $sparkAnggota   = '0,78 20,70 40,58 60,62 80,38 100,28';
    $sparkPinjam    = '0,40 20,55 40,32 60,48 80,25 100,35';
    $sparkDenda     = ($totalDenda ?? 0) > 0
        ? '0,75 25,60 50,52 75,30 100,15'
        : '0,35 25,45 50,50 75,68 100,78';

    $badge = fn ($status) => match (strtolower((string) $status)) {
        'dipinjam'                => 'bg-sky-50 text-sky-700 border-sky-200',
        'dikembalikan', 'kembali' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
        'terlambat'               => 'bg-amber-50 text-amber-700 border-amber-200',
        default                   => 'bg-slate-100 text-slate-600 border-slate-200',
    };

    $kartu = 'bg-white rounded-2xl border border-slate-200/80 shadow-[0_2px_10px_-4px_rgba(15,23,42,0.06)] transition hover:border-slate-300';
@endphp

<div class="max-w-7xl w-full mx-auto pb-12 space-y-5 bg-[#f4f6f9] -m-4 sm:-m-6 p-4 sm:p-6 min-h-screen">

    {{-- ============ TOP BAR / HEADER BERSIH ============ --}}
    <header class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 pb-1">
        <div>
            <div class="flex items-center gap-2.5">
                <h1 class="text-2xl sm:text-[26px] font-bold tracking-tight text-slate-900">Dashboard</h1>
                <span class="hidden sm:inline-flex items-center rounded-full bg-white px-2.5 py-0.5 text-xs font-medium text-slate-500 border border-slate-200/80">
                    {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}
                </span>
            </div>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">
                Halo, <span class="font-semibold text-slate-700">{{ \Illuminate\Support\Str::before(Auth::user()->name ?? 'Administrator', ' ') }}</span> — ringkasan sirkulasi &amp; koleksi perpustakaan.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ url('/admin/peminjaman') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-[#0e3a5d] px-3.5 py-2 text-xs sm:text-sm font-semibold text-white shadow-sm hover:bg-[#092942] transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Peminjaman baru
            </a>
            <a href="{{ route('buku.index') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200/90 hover:bg-slate-50 transition">
                Data buku
            </a>
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-1.5 rounded-xl bg-white px-3.5 py-2 text-xs sm:text-sm font-semibold text-slate-700 border border-slate-200/90 hover:bg-slate-50 transition">
                Katalog
                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </a>
        </div>
    </header>

    {{-- ============ 4 KARTU KPI + SPARKLINE ============ --}}
    <section aria-label="Statistik utama" class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">

        {{-- 1. Koleksi buku --}}
        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-sky-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                    Koleksi Buku
                </span>
                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500">Judul</span>
            </div>

            <div class="mt-3 flex items-end justify-between gap-3">
                <div>
                    <p class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tabular-nums leading-none">
                        {{ number_format($totalBuku ?? 0) }}
                    </p>
                    <p class="mt-2.5 text-xs text-slate-400">
                        <span class="font-semibold text-emerald-600">Aktif</span> di katalog sistem
                    </p>
                </div>
                <svg viewBox="0 0 100 85" class="w-20 h-12 shrink-0 overflow-visible">
                    <defs>
                        <linearGradient id="gradSky" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#0284c7" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#0284c7" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <polygon points="0,85 {{ $sparkKoleksi }} 100,85" fill="url(#gradSky)"/>
                    <polyline points="{{ $sparkKoleksi }}" fill="none" stroke="#0284c7" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        {{-- 2. Anggota terdaftar --}}
        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-indigo-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    Anggota Terdaftar
                </span>
                <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[11px] font-medium text-slate-500">Member</span>
            </div>

            <div class="mt-3 flex items-end justify-between gap-3">
                <div>
                    <p class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tabular-nums leading-none">
                        {{ number_format($totalAnggota ?? 0) }}
                    </p>
                    <p class="mt-2.5 text-xs text-slate-400">
                        <span class="font-semibold text-indigo-600">Terverifikasi</span> aktif
                    </p>
                </div>
                <svg viewBox="0 0 100 85" class="w-20 h-12 shrink-0 overflow-visible">
                    <defs>
                        <linearGradient id="gradIndigo" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#4f46e5" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#4f46e5" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <polygon points="0,85 {{ $sparkAnggota }} 100,85" fill="url(#gradIndigo)"/>
                    <polyline points="{{ $sparkAnggota }}" fill="none" stroke="#4f46e5" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        {{-- 3. Sedang dipinjam --}}
        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-orange-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    </svg>
                    Sedang Dipinjam
                </span>
                <span class="rounded-md bg-orange-50 px-2 py-0.5 text-[11px] font-semibold text-orange-700 tabular-nums">{{ $persenDipinjam }}%</span>
            </div>

            <div class="mt-3 flex items-end justify-between gap-3">
                <div>
                    <p class="text-2xl sm:text-[28px] font-extrabold text-slate-900 tabular-nums leading-none">
                        {{ number_format($totalPeminjaman ?? 0) }}
                    </p>
                    <p class="mt-2.5 text-xs text-slate-400">
                        Dari <span class="font-semibold text-slate-600 tabular-nums">{{ number_format($totalBuku ?? 0) }}</span> total judul
                    </p>
                </div>
                <svg viewBox="0 0 100 85" class="w-20 h-12 shrink-0 overflow-visible">
                    <defs>
                        <linearGradient id="gradOrange" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ea580c" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#ea580c" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <polygon points="0,85 {{ $sparkPinjam }} 100,85" fill="url(#gradOrange)"/>
                    <polyline points="{{ $sparkPinjam }}" fill="none" stroke="#ea580c" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

        {{-- 4. Denda belum dibayar --}}
        <div class="{{ $kartu }} p-5">
            <div class="flex items-center justify-between gap-2">
                <span class="inline-flex items-center gap-1.5 text-[11px] font-bold uppercase tracking-wider text-rose-600">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Denda Tertunggak
                </span>
                @if(($totalDenda ?? 0) > 0)
                    <span class="rounded-md bg-rose-50 px-2 py-0.5 text-[11px] font-semibold text-rose-700">Tagih</span>
                @else
                    <span class="rounded-md bg-emerald-50 px-2 py-0.5 text-[11px] font-semibold text-emerald-700">Lunas</span>
                @endif
            </div>

            <div class="mt-3 flex items-end justify-between gap-3">
                <div class="min-w-0">
                    <p class="text-2xl sm:text-[26px] font-extrabold text-slate-900 tabular-nums leading-none whitespace-nowrap">
                        <span class="text-sm font-semibold text-slate-400 mr-0.5">Rp</span>{{ number_format($totalDenda ?? 0, 0, ',', '.') }}
                    </p>
                    <p class="mt-2.5 text-xs text-slate-400 truncate">
                        {{ $jumlahTerlambat > 0 ? $jumlahTerlambat . ' transaksi terlambat' : 'Tidak ada tunggakan' }}
                    </p>
                </div>
                <svg viewBox="0 0 100 85" class="w-20 h-12 shrink-0 overflow-visible">
                    <defs>
                        <linearGradient id="gradRose" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#e11d48" stop-opacity="0.22"/>
                            <stop offset="100%" stop-color="#e11d48" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    <polygon points="0,85 {{ $sparkDenda }} 100,85" fill="url(#gradRose)"/>
                    <polyline points="{{ $sparkDenda }}" fill="none" stroke="#e11d48" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </div>
        </div>

    </section>

    {{-- ============ BARIS TENGAH (GRAFIK KIRI + BUKU TERPOPULER KANAN) ============ --}}
    <section class="grid lg:grid-cols-12 gap-4">

        {{-- Grafik Peminjaman 6 Bulan (7 kolom) --}}
        <div class="{{ $kartu }} lg:col-span-7 p-5 sm:p-6 flex flex-col justify-between">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Analitik Peminjaman</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Jumlah transaksi peminjaman 6 bulan terakhir</p>
                </div>
                @if($adaGrafik)
                    <span class="rounded-lg bg-slate-100 px-3 py-1.5 text-xs font-semibold text-slate-700 tabular-nums">
                        Total: {{ number_format($grafikPeminjaman->sum('total')) }}
                    </span>
                @endif
            </div>

            @if(! $adaGrafik)
                <div class="mt-6 flex items-center justify-center rounded-xl bg-slate-50 border border-dashed border-slate-200 py-12 text-xs text-slate-400">
                    Grafik akan tampil setelah ada transaksi peminjaman.
                </div>
            @else
                <div class="mt-6">
                    <div class="relative pt-4">
                        <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-4 bottom-0 flex flex-col justify-between">
                            <div class="border-b border-dashed border-slate-100"></div>
                            <div class="border-b border-dashed border-slate-100"></div>
                            <div class="border-b border-dashed border-slate-100"></div>
                            <div class="border-b border-slate-100"></div>
                        </div>

                        <div class="relative flex items-end gap-3 sm:gap-5 h-44">
                            @foreach($grafikPeminjaman as $i => $bln)
                                @php
                                    $tinggi = $bln['total'] > 0 ? max(10, round($bln['total'] / $maxGrafik * 100)) : 3;
                                    $isLast = $i === $lastIndex;
                                @endphp
                                <div class="group flex-1 flex flex-col items-center justify-end h-full">
                                    <span class="mb-1.5 rounded-md px-1.5 py-0.5 text-[11px] font-bold tabular-nums {{ $isLast ? 'bg-orange-500 text-white' : 'text-slate-500 group-hover:text-slate-900' }}">
                                        {{ $bln['total'] }}
                                    </span>
                                    <div class="w-full max-w-[3rem] rounded-t-lg transition-all duration-300 {{ $isLast ? 'bg-gradient-to-t from-orange-500 to-amber-400 shadow-sm shadow-orange-500/25' : 'bg-sky-100 group-hover:bg-sky-200' }}"
                                         @style(['height: ' . $tinggi . '%'])></div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="mt-2.5 flex gap-3 sm:gap-5 pt-2">
                        @foreach($grafikPeminjaman as $i => $bln)
                            <span class="flex-1 text-center text-xs {{ $i === $lastIndex ? 'font-bold text-slate-900' : 'text-slate-400' }}">
                                {{ $bln['label'] }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Buku Terpopuler (5 kolom) --}}
        <div class="{{ $kartu }} lg:col-span-5 p-5 sm:p-6 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-slate-900">Buku Terpopuler</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Peringkat berdasarkan frekuensi pinjam</p>
                    </div>
                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-500">Top</span>
                </div>

                @if($bukuPopuler->isEmpty())
                    <div class="flex items-center justify-center rounded-xl bg-slate-50 border border-dashed border-slate-200 py-12 text-xs text-slate-400">
                        Belum ada data peringkat buku.
                    </div>
                @else
                    <ol class="space-y-3.5">
                        @foreach($bukuPopuler->take(5) as $buku)
                            @php
                                $total = (int) data_get($buku, 'total', 0);
                                $persen = round($total / $maxPopuler * 100);
                                $warnaDot = match ($loop->index) {
                                    0 => 'bg-sky-500',
                                    1 => 'bg-orange-500',
                                    2 => 'bg-amber-400',
                                    3 => 'bg-indigo-500',
                                    default => 'bg-slate-400',
                                };
                            @endphp
                            <li>
                                <div class="flex items-center justify-between gap-2 text-xs">
                                    <div class="flex items-center gap-2 min-w-0">
                                        <span class="h-2.5 w-2.5 rounded-full shrink-0 {{ $warnaDot }}"></span>
                                        <span class="font-semibold text-slate-800 truncate">{{ data_get($buku, 'judul', '-') }}</span>
                                    </div>
                                    <span class="shrink-0 font-bold text-slate-700 tabular-nums">{{ number_format($total) }}x</span>
                                </div>
                                <div class="mt-1.5 ml-4.5 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-full rounded-full {{ $warnaDot }}" @style(['width: ' . $persen . '%'])></div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @endif
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <span>Rasio sirkulasi aktif</span>
                <span class="font-bold text-slate-700 tabular-nums">{{ $persenDipinjam }}%</span>
            </div>
        </div>

    </section>

    {{-- ============ BARIS BAWAH (TABEL TERBARU KIRI + PANEL SAMPING KANAN) ============ --}}
    <section class="grid lg:grid-cols-12 gap-4">

        {{-- Peminjaman Terbaru (8 kolom) --}}
        <div class="{{ $kartu }} lg:col-span-8 overflow-hidden">
            <div class="flex items-center justify-between px-5 sm:px-6 py-4 border-b border-slate-100">
                <div>
                    <h2 class="text-base sm:text-lg font-bold text-slate-900">Peminjaman Terbaru</h2>
                    <p class="text-xs text-slate-400 mt-0.5">Transaksi peminjaman buku terkini</p>
                </div>
                <a href="{{ url('/admin/peminjaman') }}"
                   class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-600 hover:bg-slate-50 transition">
                    Lihat semua
                </a>
            </div>

            @if($peminjamanTerbaru->isEmpty())
                <div class="m-5 flex items-center justify-center rounded-xl bg-slate-50 border border-dashed border-slate-200 py-10 text-xs text-slate-400">
                    Belum ada transaksi peminjaman terbaru.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50/80 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                            <tr>
                                <th class="px-5 sm:px-6 py-3">Anggota</th>
                                <th class="px-5 sm:px-6 py-3">Judul Buku</th>
                                <th class="px-5 sm:px-6 py-3 whitespace-nowrap">Tanggal</th>
                                <th class="px-5 sm:px-6 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach($peminjamanTerbaru as $row)
                                @php $namaPeminjam = data_get($row, 'nama_anggota', '-'); @endphp
                                <tr class="hover:bg-slate-50/70 transition-colors">
                                    <td class="px-5 sm:px-6 py-3.5">
                                        <div class="flex items-center gap-2.5">
                                            <span class="grid place-items-center w-8 h-8 shrink-0 rounded-xl bg-[#0e3a5d]/10 text-xs font-bold text-[#0e3a5d]">
                                                {{ strtoupper(mb_substr($namaPeminjam, 0, 1)) }}
                                            </span>
                                            <span class="font-semibold text-slate-800 whitespace-nowrap">{{ $namaPeminjam }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 sm:px-6 py-3.5 text-slate-600 max-w-[15rem] truncate">{{ data_get($row, 'judul', '-') }}</td>
                                    <td class="px-5 sm:px-6 py-3.5 text-slate-500 text-xs whitespace-nowrap tabular-nums">
                                        {{ data_get($row, 'tanggal_pinjam') ? \Carbon\Carbon::parse(data_get($row, 'tanggal_pinjam'))->locale('id')->translatedFormat('j M Y') : '-' }}
                                    </td>
                                    <td class="px-5 sm:px-6 py-3.5">
                                        <span class="inline-flex items-center rounded-md border px-2.5 py-0.5 text-[11px] font-semibold {{ $badge(data_get($row, 'status')) }}">
                                            {{ data_get($row, 'status', '-') }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>

        {{-- Kolom Kanan: Terlambat & Anggota Terbaru (4 kolom) --}}
        <div class="lg:col-span-4 space-y-4">

            {{-- Terlambat dikembalikan --}}
            <div class="{{ $kartu }} p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-slate-900">Terlambat Dikembalikan</h2>
                    @if($jumlahTerlambat > 0)
                        <span class="rounded-md bg-rose-50 border border-rose-200 px-2 py-0.5 text-[11px] font-bold text-rose-700 tabular-nums">{{ $jumlahTerlambat }}</span>
                    @endif
                </div>

                @if($peminjamanTerlambat->isEmpty())
                    <div class="flex items-center gap-2.5 rounded-xl bg-emerald-50/80 border border-emerald-200/70 px-3.5 py-3">
                        <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <p class="text-xs font-medium text-emerald-800">Semua buku masih dalam batas waktu.</p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach($peminjamanTerlambat as $row)
                            @php
                                $hari = data_get($row, 'tanggal_jatuh_tempo')
                                    ? (int) \Carbon\Carbon::parse(data_get($row, 'tanggal_jatuh_tempo'))->startOfDay()->diffInDays(now()->startOfDay())
                                    : 0;
                            @endphp
                            <li class="py-2.5 first:pt-0 last:pb-0 flex items-center justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ data_get($row, 'nama_anggota', '-') }}</p>
                                    <p class="text-[11px] text-slate-400 truncate">{{ data_get($row, 'judul', '-') }}</p>
                                </div>
                                <span class="shrink-0 rounded-md bg-rose-50 border border-rose-200 px-2 py-0.5 text-[11px] font-semibold text-rose-700 tabular-nums">{{ $hari }}h</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Anggota terbaru --}}
            <div class="{{ $kartu }} p-5">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-sm font-bold text-slate-900">Anggota Terbaru</h2>
                    <a href="{{ url('/admin/anggota') }}" class="text-xs font-semibold text-[#0e3a5d] hover:underline">Semua</a>
                </div>

                @if($anggotaTerbaru->isEmpty())
                    <p class="rounded-xl bg-slate-50 border border-dashed border-slate-200 px-3.5 py-4 text-xs text-slate-400 text-center">
                        Belum ada anggota baru.
                    </p>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach($anggotaTerbaru->take(4) as $anggota)
                            @php $nama = data_get($anggota, 'nama', data_get($anggota, 'name', '-')); @endphp
                            <li class="py-2.5 first:pt-0 last:pb-0 flex items-center gap-2.5">
                                <span class="grid place-items-center w-8 h-8 shrink-0 rounded-full bg-sky-100 text-xs font-bold text-sky-800">
                                    {{ strtoupper(mb_substr($nama, 0, 1)) }}
                                </span>
                                <div class="min-w-0">
                                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $nama }}</p>
                                    @if(data_get($anggota, 'email'))
                                        <p class="text-[11px] text-slate-400 truncate">{{ data_get($anggota, 'email') }}</p>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

        </div>

    </section>

</div>
@endsection