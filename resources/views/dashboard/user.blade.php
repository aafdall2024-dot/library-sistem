@extends('layouts.anggota')

@section('title', 'Beranda')

@section('content')
@php
    $nama            = Auth::user()->name ?? 'Anggota';
    $sedangDipinjam  = $sedangDipinjam ?? 0;
    $totalRiwayat    = $totalRiwayat ?? 0;
    $totalDenda      = $totalDenda ?? 0;
    $pinjamanAktif   = $pinjamanAktif ?? collect();
    $bukuTerbaru     = $bukuTerbaru ?? collect();

    // Tanggal selalu berbahasa Indonesia
    $tgl = fn ($d, $fmt = 'd M Y') => !empty($d) ? \Carbon\Carbon::parse($d)->locale('id')->translatedFormat($fmt) : '-';

    // [label, nilai, keterangan, ikon, warna chip ikon, warna garis aksen]
    $stats = [
        ['Sedang dipinjam',    number_format($sedangDipinjam),                      'Buku dalam masa peminjaman',
            'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
            'bg-indigo-50 text-indigo-600', 'bg-indigo-500'],
        ['Riwayat peminjaman', number_format($totalRiwayat),                        'Total buku yang pernah dipinjam',
            'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z',
            'bg-emerald-50 text-emerald-600', 'bg-emerald-500'],
        ['Total denda',        'Rp ' . number_format($totalDenda, 0, ',', '.'),     'Akumulasi denda keterlambatan',
            'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            $totalDenda > 0 ? 'bg-rose-50 text-rose-600' : 'bg-slate-100 text-slate-500',
            $totalDenda > 0 ? 'bg-rose-500' : 'bg-slate-300'],
    ];

    $akses = [
        ['Katalog buku',    'Cari dan pinjam buku koleksi', url('/katalog'),
            'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['Peminjaman saya', 'Pantau buku yang sedang dipinjam', '#pinjaman',
            'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
        ['Koleksi terbaru', 'Buku yang baru masuk perpustakaan', '#terbaru',
            'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
    ];
@endphp

<div class="space-y-12" x-data="{ pinjam: null, pinjamUrl: @js(url('/anggota/pinjam')) }">

    <!-- Header -->
    <div class="relative overflow-hidden rounded-3xl border border-indigo-100 bg-gradient-to-br from-indigo-50 via-white to-sky-50 px-7 py-8 sm:px-10 sm:py-10 shadow-sm">
        <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-200/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-20 right-24 h-48 w-48 rounded-full bg-sky-200/30 blur-3xl"></div>

        <div class="relative flex flex-col sm:flex-row sm:items-end sm:justify-between gap-5">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full bg-white/80 border border-indigo-100 px-3 py-1 text-sm text-slate-600">
                    <svg class="w-4 h-4 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                    {{ now()->locale('id')->translatedFormat('l, j F Y') }}
                </p>
                <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">Selamat datang, {{ $nama }}</h1>
                <p class="mt-2 text-sm text-slate-500">Ringkasan peminjaman dan koleksi buku untukmu.</p>
            </div>
            <a href="{{ url('/katalog') }}" class="group inline-flex items-center gap-2 self-start sm:self-auto rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 hover:bg-indigo-700 hover:-translate-y-0.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2">
                Lihat katalog buku
                <svg class="w-4 h-4 transition group-hover:translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
            </a>
        </div>
    </div>

    <!-- Statistik -->
    <section class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        @foreach ($stats as [$label, $value, $hint, $icon, $chip, $bar])
            <div class="relative overflow-hidden bg-white rounded-2xl border border-slate-200/80 shadow-sm px-7 py-6 hover:shadow-md transition">
                <span class="absolute inset-x-0 top-0 h-1 {{ $bar }}"></span>
                <div class="flex items-start justify-between gap-3">
                    <p class="text-sm font-medium text-slate-600">{{ $label }}</p>
                    <span class="grid place-items-center w-10 h-10 rounded-xl {{ $chip }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $icon }}" /></svg>
                    </span>
                </div>
                <p class="mt-3 text-4xl font-extrabold text-slate-900 tracking-tight">{{ $value }}</p>
                <p class="mt-2 text-sm text-slate-400">{{ $hint }}</p>
            </div>
        @endforeach
    </section>

    <!-- Akses cepat -->
    <section>
        <div class="flex items-center gap-3 pb-4 border-b border-slate-200">
            <span class="h-6 w-1.5 rounded-full bg-indigo-500"></span>
            <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Akses cepat</h2>
        </div>
        <div class="mt-5 grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($akses as [$judul, $desc, $href, $icon])
                <a href="{{ $href }}" class="group flex items-center gap-4 rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm hover:border-indigo-300 hover:shadow-md hover:-translate-y-0.5 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400">
                    <span class="grid place-items-center w-12 h-12 shrink-0 rounded-xl bg-slate-100 text-slate-500 group-hover:bg-indigo-600 group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="{{ $icon }}" /></svg>
                    </span>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-slate-900">{{ $judul }}</p>
                        <p class="text-sm text-slate-500">{{ $desc }}</p>
                    </div>
                    <svg class="w-4 h-4 text-slate-300 group-hover:text-indigo-500 group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Peminjaman aktif -->
    <section id="pinjaman" class="scroll-mt-24">
        <div class="flex items-end justify-between gap-3 pb-4 border-b border-slate-200">
            <div class="flex items-center gap-3">
                <span class="h-6 w-1.5 rounded-full bg-indigo-500"></span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Peminjaman aktif</h2>
            </div>
            <a href="{{ url('/katalog') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Cari buku baru →</a>
        </div>

        @if (count($pinjamanAktif))
            <ul class="mt-5 space-y-3">
                @foreach ($pinjamanAktif as $p)
                    @php
                        $jt   = !empty($p->jatuh_tempo) ? \Carbon\Carbon::parse($p->jatuh_tempo)->startOfDay() : null;
                        $sisa = $jt ? (int) now()->startOfDay()->diffInDays($jt, false) : null;
                        if ($sisa === null)      { $badge = 'bg-slate-100 text-slate-600';  $teks = 'Aktif';          $stripe = 'bg-slate-300'; }
                        elseif ($sisa < 0)       { $badge = 'bg-rose-50 text-rose-700';     $teks = 'Terlambat ' . abs($sisa) . ' hari'; $stripe = 'bg-rose-500'; }
                        elseif ($sisa <= 2)      { $badge = 'bg-amber-50 text-amber-700';   $teks = $sisa === 0 ? 'Jatuh tempo hari ini' : 'Sisa ' . $sisa . ' hari'; $stripe = 'bg-amber-500'; }
                        else                     { $badge = 'bg-indigo-50 text-indigo-700'; $teks = 'Sisa ' . $sisa . ' hari'; $stripe = 'bg-indigo-500'; }
                    @endphp
                    <li class="relative overflow-hidden flex items-center gap-4 flex-wrap rounded-2xl border border-slate-200/80 bg-white p-4 pl-5 shadow-sm hover:shadow-md transition">
                        <span class="absolute inset-y-0 left-0 w-1 {{ $stripe }}"></span>
                        <div class="relative w-12 h-[4.5rem] shrink-0 rounded-lg overflow-hidden bg-slate-100 border border-slate-200 grid place-items-center shadow-sm">
                            <span class="font-bold text-slate-400">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($p->judul ?? '?', 0, 1)) }}</span>
                            @if (!empty($p->cover))
                                <img src="{{ asset($p->cover) }}" alt="" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="font-semibold text-slate-900 truncate">{{ $p->judul ?? '-' }}</p>
                            <p class="text-sm text-slate-500 mt-0.5">Dipinjam {{ $tgl($p->tanggal_pinjam ?? null) }} · Jatuh tempo {{ $tgl($p->jatuh_tempo ?? null) }}</p>
                        </div>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $badge }}">
                            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>{{ $teks }}
                        </span>
                    </li>
                @endforeach
            </ul>
        @else
            <div class="mt-5 rounded-2xl border border-dashed border-slate-300 bg-white/70 py-14 text-center">
                <span class="mx-auto grid place-items-center w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-500">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </span>
                <p class="mt-4 font-semibold text-slate-800">Belum ada buku yang dipinjam</p>
                <p class="text-sm text-slate-400 mt-1">Pilih buku dari katalog, lalu klik Pinjam.</p>
                <a href="{{ url('/katalog') }}" class="mt-5 inline-flex rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2">Buka katalog</a>
            </div>
        @endif
    </section>

    <!-- Koleksi terbaru -->
    <section id="terbaru" class="scroll-mt-24">
        <div class="flex items-end justify-between gap-3 pb-4 border-b border-slate-200 mb-5">
            <div class="flex items-center gap-3">
                <span class="h-6 w-1.5 rounded-full bg-indigo-500"></span>
                <h2 class="text-2xl font-extrabold text-slate-900 tracking-tight">Koleksi terbaru</h2>
            </div>
            <a href="{{ url('/katalog') }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-700">Lihat semua →</a>
        </div>

        @if (count($bukuTerbaru))
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
                @foreach ($bukuTerbaru as $buku)
                    @include('partials.buku-card', ['buku' => $buku])
                @endforeach
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white py-12 text-center text-sm text-slate-400">Belum ada buku di koleksi.</div>
        @endif
    </section>

    @include('partials.pinjam-modal')
</div>
@endsection