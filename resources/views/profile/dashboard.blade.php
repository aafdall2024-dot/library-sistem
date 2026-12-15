@extends('layouts.app')

@section('title', 'Dashboard Administrator — Library Sistem')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    body.bg-slate-50 { background: #f1f3f8 !important; }
    header.sticky { background: #fff !important; border-bottom-color: #e6e9f0 !important; }
    .dsh { --green: #58bf95; --purple: #a58adb; --blue: #4ba6ed; --salmon: #ec9a7c; --ink: #2b3445; }
    @keyframes dsh-in { from { opacity: 0; transform: translateY(8px); } to { opacity: 1; transform: none; } }
    .dsh-in { animation: dsh-in .45s ease both; }
    @keyframes dsh-draw { from { stroke-dashoffset: 1; } to { stroke-dashoffset: 0; } }
    .dsh-line { stroke-dasharray: 1; animation: dsh-draw 1.2s ease-out both; }
</style>
@endpush

@section('content')

@php
    $peminjamanTerbaru   = $peminjamanTerbaru   ?? collect();
    $peminjamanTerlambat = $peminjamanTerlambat ?? collect();
    $bukuPopuler         = $bukuPopuler         ?? collect();
    $anggotaTerbaru      = $anggotaTerbaru      ?? collect();
    $grafikPeminjaman    = ($grafikPeminjaman ?? collect())->values();
    $jumlahTerlambat     = $jumlahTerlambat     ?? 0;

    $maxPopuler = max(1, (int) ($bukuPopuler->max('total') ?? 1));
    $maxGrafik  = max(1, (int) ($grafikPeminjaman->max('total') ?? 1));
    $adaGrafik  = $grafikPeminjaman->sum('total') > 0;
    $n          = $grafikPeminjaman->count();
    $lebarZona  = round(100 / max(1, $n), 2);

    $persenDipinjam = ($totalBuku ?? 0) > 0
        ? min(100, round(($totalPeminjaman ?? 0) / $totalBuku * 100))
        : 0;

    // ---------- Grafik garis ----------
    $top   = max(4, (int) (ceil($maxGrafik / 4) * 4));
    $ticks = [];
    for ($k = 0; $k <= 4; $k++) { $ticks[] = [$k * $top / 4, 100 - $k * 25]; }

    $pts = [];
    foreach ($grafikPeminjaman as $i => $b) {
        $pts[] = [
            $n > 1 ? round($i / ($n - 1) * 100, 2) : 50,
            round(100 - ($b['total'] / $top) * 100, 2),
        ];
    }
    $garis = '';
    $area  = '';
    if (count($pts) > 1) {
        $garis = 'M' . $pts[0][0] . ',' . $pts[0][1];
        for ($i = 1; $i < count($pts); $i++) {
            $cx = round(($pts[$i - 1][0] + $pts[$i][0]) / 2, 2);
            $garis .= " C{$cx},{$pts[$i-1][1]} {$cx},{$pts[$i][1]} {$pts[$i][0]},{$pts[$i][1]}";
        }
        $area = $garis . ' L' . end($pts)[0] . ',100 L' . $pts[0][0] . ',100 Z';
    }

    // ---------- Donat sirkulasi ----------
    $dipinjam  = (int) ($totalPeminjaman ?? 0);
    $terlambat = min((int) $jumlahTerlambat, $dipinjam);
    $tepat     = $dipinjam - $terlambat;
    $tersedia  = max(0, (int) ($totalBuku ?? 0) - $dipinjam);
    $denom     = $tepat + $terlambat + $tersedia;
    $C         = 251.33;
    $segmen    = [];
    $cum       = 0;
    foreach ([[$tepat, '#4ba6ed'], [$terlambat, '#ec9a7c'], [$tersedia, '#58bf95']] as [$v, $warnaSeg]) {
        if ($v > 0 && $denom > 0) {
            $len = round($v / $denom * $C, 2);
            $segmen[] = [$len, round(-$cum, 2), $warnaSeg];
            $cum += $len;
        }
    }

    $card   = 'bg-white shadow-[0_1px_3px_rgba(43,52,69,.06)]';
    $head   = 'flex items-center justify-between border-b border-slate-100 px-6 py-4';
    $judul  = 'text-[15px] font-semibold text-[var(--ink)]';
    $empty  = 'rounded-md bg-slate-50 px-4 py-8 text-center text-sm text-slate-400';

    $ikonBuku = 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253';

    $kpi = [
        ['bg' => '#58bf95', 'nilai' => number_format($totalBuku ?? 0), 'label' => 'Koleksi buku',
         'info' => 'Judul terdaftar', 'panah' => 'up',
         'ikon' => $ikonBuku],
        ['bg' => '#a58adb', 'nilai' => number_format($totalAnggota ?? 0), 'label' => 'Anggota',
         'info' => 'Anggota aktif', 'panah' => 'up',
         'ikon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['bg' => '#4ba6ed', 'nilai' => number_format($totalPeminjaman ?? 0), 'label' => 'Sedang dipinjam',
         'info' => $persenDipinjam . '% dari koleksi', 'panah' => 'up',
         'ikon' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
        ['bg' => '#ec9a7c', 'nilai' => 'Rp' . number_format($totalDenda ?? 0, 0, ',', '.'), 'label' => 'Denda belum dibayar',
         'info' => ($totalDenda ?? 0) > 0 ? 'Perlu ditagih' : 'Semua lunas', 'panah' => ($totalDenda ?? 0) > 0 ? 'up' : 'down',
         'ikon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    $tile = ['#6c63c9', '#e879b9', '#4ba6ed', '#58bf95', '#ec9a7c'];
@endphp

<div class="dsh mx-auto w-full max-w-7xl space-y-6 pb-12">

    {{-- ============ HEADER ============ --}}
    <header class="dsh-in flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-[var(--ink)]">Selamat datang, {{ \Illuminate\Support\Str::before(Auth::user()->name ?? 'Administrator', ' ') }}</h1>
            <p class="mt-0.5 text-sm text-slate-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }} · Ringkasan koleksi, anggota, dan sirkulasi.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ url('/admin/peminjaman') }}" class="inline-flex items-center gap-2 rounded bg-[var(--blue)] px-4 py-2.5 text-sm font-medium text-white transition hover:brightness-95">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 5v14M5 12h14"/></svg>
                Peminjaman baru
            </a>
            <a href="{{ route('buku.index') }}" class="rounded border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Data buku</a>
            <a href="{{ url('/') }}" class="rounded border border-slate-200 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50">Beranda katalog</a>
        </div>
    </header>

    {{-- ============ KARTU STATISTIK ============ --}}
    <section aria-label="Statistik perpustakaan" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ($kpi as $k)
            <div class="dsh-in relative overflow-hidden px-6 py-6 text-white shadow-sm"
                 @style(['background: ' . $k['bg'], 'animation-delay: ' . ($loop->index * 60) . 'ms'])>
                <svg class="absolute right-5 top-1/2 h-16 w-16 -translate-y-1/2 text-white/25" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $k['ikon'] }}"/></svg>

                <p class="relative whitespace-nowrap text-[1.9rem] font-bold leading-tight">{{ $k['nilai'] }}</p>
                <p class="relative mt-1 text-xs font-medium uppercase tracking-wider text-white/85">{{ $k['label'] }}</p>

                <span class="relative mt-4 inline-flex items-center gap-1.5 rounded bg-white/15 px-2.5 py-1 text-xs font-medium">
                    <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="{{ $k['panah'] === 'up' ? 'M12 19V5m0 0l-6 6m6-6l6 6' : 'M12 5v14m0 0l-6-6m6 6l6-6' }}"/></svg>
                    {{ $k['info'] }}
                </span>
            </div>
        @endforeach
    </section>

    {{-- ============ GRAFIK + DONAT ============ --}}
    <section class="dsh-in grid gap-6 lg:grid-cols-12" style="animation-delay:120ms">

        {{-- Ikhtisar peminjaman --}}
        <div class="{{ $card }} lg:col-span-8">
            <div class="{{ $head }}">
                <h2 class="{{ $judul }}">Ikhtisar Peminjaman</h2>
                @if ($adaGrafik)
                    <span class="text-sm text-slate-500"><strong class="font-semibold text-[var(--ink)]">{{ number_format($grafikPeminjaman->sum('total')) }}</strong> transaksi · 6 bulan</span>
                @endif
            </div>

            <div class="p-6">
                @if (! $adaGrafik)
                    <div class="{{ $empty }}">Grafik muncul setelah ada data peminjaman.</div>
                @else
                    <div class="flex gap-3">
                        {{-- Sumbu Y --}}
                        <div class="relative h-64 w-9 shrink-0 text-right text-xs text-slate-500">
                            @foreach ($ticks as [$val, $pos])
                                <span class="absolute right-0 -translate-y-1/2" @style(['top: ' . $pos . '%'])>{{ $val }}</span>
                            @endforeach
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="relative mx-4" x-data="{ h: null }">
                                <div class="relative h-64">
                                    @foreach ($ticks as [$val, $pos])
                                        <div aria-hidden="true" class="absolute inset-x-0 border-t border-slate-100" @style(['top: ' . $pos . '%'])></div>
                                    @endforeach

                                    <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                                        <path d="{{ $area }}" fill="#4ba6ed" fill-opacity=".12"/>
                                        <path d="{{ $garis }}" pathLength="1" class="dsh-line" fill="none" stroke="#4ba6ed" stroke-width="2"
                                              stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                                    </svg>

                                    @foreach ($pts as $i => $p)
                                        {{-- garis penunjuk --}}
                                        <div x-cloak x-show="h === Number($el.dataset.i)" data-i="{{ $i }}"
                                             class="absolute inset-y-0 w-px bg-slate-200"
                                             @style(['left: ' . $p[0] . '%'])></div>

                                        {{-- titik --}}
                                        <span data-i="{{ $i }}"
                                              class="absolute h-2.5 w-2.5 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-[var(--blue)] bg-white transition"
                                              :class="h === Number($el.dataset.i) ? 'scale-150' : ''"
                                              @style(['left: ' . $p[0] . '%', 'top: ' . $p[1] . '%'])></span>

                                        {{-- tooltip --}}
                                        <div x-cloak x-show="h === Number($el.dataset.i)" data-i="{{ $i }}"
                                             x-transition.opacity.duration.150ms
                                             class="pointer-events-none absolute z-10 -translate-x-1/2 -translate-y-full whitespace-nowrap rounded bg-slate-800 px-3 py-1.5 text-xs text-white shadow-lg"
                                             @style(['left: ' . $p[0] . '%', 'top: calc(' . $p[1] . '% - 12px)'])>
                                            <span class="text-slate-300">{{ $grafikPeminjaman[$i]['label'] }}</span>
                                            <span class="ml-1.5 font-semibold">{{ $grafikPeminjaman[$i]['total'] }} transaksi</span>
                                        </div>

                                        {{-- zona hover --}}
                                        <div data-i="{{ $i }}"
                                             class="absolute inset-y-0 -translate-x-1/2 cursor-crosshair"
                                             @style(['left: ' . $p[0] . '%', 'width: ' . $lebarZona . '%'])
                                             @mouseenter="h = Number($el.dataset.i)" @mouseleave="h = null"></div>
                                    @endforeach
                                </div>

                                {{-- Label bulan --}}
                                <div class="relative mt-3 h-5">
                                    @foreach ($pts as $i => $p)
                                        <span class="absolute -translate-x-1/2 text-xs text-slate-500" @style(['left: ' . $p[0] . '%'])>{{ $grafikPeminjaman[$i]['label'] }}</span>
                                    @endforeach
                                </div>
                            </div>

                            <div class="mt-4 flex justify-center">
                                <span class="inline-flex items-center gap-2 text-xs text-slate-600">
                                    <span class="h-3.5 w-3.5 rounded-full border-2 border-[var(--blue)]"></span> Peminjaman
                                </span>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Donat sirkulasi --}}
        <div class="{{ $card }} flex flex-col lg:col-span-4">
            <div class="{{ $head }}"><h2 class="{{ $judul }}">Sirkulasi Koleksi</h2></div>

            <div class="flex flex-1 flex-col justify-between p-6">
                <div class="relative mx-auto h-48 w-48">
                    <svg viewBox="0 0 100 100" class="h-48 w-48 -rotate-90">
                        <circle cx="50" cy="50" r="40" fill="none" stroke="#eef1f6" stroke-width="12"/>
                        @foreach ($segmen as [$len, $off, $warnaSeg])
                            <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $warnaSeg }}" stroke-width="12"
                                    stroke-dasharray="{{ $len }} {{ round($C - $len, 2) }}" stroke-dashoffset="{{ $off }}"/>
                        @endforeach
                    </svg>
                    <div class="absolute inset-0 grid place-items-center text-center">
                        <div>
                            <p class="text-3xl font-bold leading-none text-[var(--ink)]">{{ $persenDipinjam }}<span class="text-base text-slate-400">%</span></p>
                            <p class="mt-1 text-xs text-slate-500">dipinjam</p>
                        </div>
                    </div>
                </div>

                <ul class="mt-6 space-y-2.5 border-t border-slate-100 pt-5 text-sm">
                    <li class="flex items-center justify-between"><span class="flex items-center gap-2.5 text-slate-600"><span class="h-3 w-3 rounded-sm bg-[var(--blue)]"></span>Dipinjam</span><span class="font-semibold text-[var(--ink)]">{{ number_format($tepat) }}</span></li>
                    <li class="flex items-center justify-between"><span class="flex items-center gap-2.5 text-slate-600"><span class="h-3 w-3 rounded-sm bg-[var(--salmon)]"></span>Terlambat</span><span class="font-semibold text-[var(--ink)]">{{ number_format($terlambat) }}</span></li>
                    <li class="flex items-center justify-between"><span class="flex items-center gap-2.5 text-slate-600"><span class="h-3 w-3 rounded-sm bg-[var(--green)]"></span>Tersedia</span><span class="font-semibold text-[var(--ink)]">{{ number_format($tersedia) }}</span></li>
                </ul>
            </div>
        </div>
    </section>

    {{-- ============ AKTIVITAS + BUKU TERPOPULER ============ --}}
    <section class="dsh-in grid gap-6 lg:grid-cols-12" style="animation-delay:180ms">

        {{-- Aktivitas terbaru --}}
        <div class="{{ $card }} lg:col-span-5">
            <div class="{{ $head }}">
                <h2 class="{{ $judul }}">Aktivitas Terbaru</h2>
                <a href="{{ url('/admin/peminjaman') }}" class="text-sm font-medium text-[var(--blue)] hover:underline">Lihat semua</a>
            </div>

            <div class="px-6 py-2">
                @if ($peminjamanTerbaru->isEmpty())
                    <div class="my-4 {{ $empty }}">Belum ada peminjaman. Transaksi baru akan muncul di sini.</div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($peminjamanTerbaru as $row)
                            @php
                                $st    = strtolower((string) data_get($row, 'status'));
                                $nama  = data_get($row, 'nama_anggota', '-');
                                $waktu = data_get($row, 'tanggal_pinjam')
                                    ? \Carbon\Carbon::parse(data_get($row, 'tanggal_pinjam'))->locale('id')->diffForHumans()
                                    : '-';
                                [$bgIkon, $pathIkon, $teks] = match (true) {
                                    in_array($st, ['dikembalikan', 'kembali']) => ['#58bf95', 'M5 13l4 4L19 7', 'Buku dikembalikan'],
                                    $st === 'terlambat'                        => ['#ec9a7c', 'M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z', 'Pengembalian terlambat'],
                                    default                                    => ['#4ba6ed', 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4', 'Peminjaman baru'],
                                };
                            @endphp
                            <li class="flex gap-4 py-4">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-white" @style(['background: ' . $bgIkon])>
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $pathIkon }}"/></svg>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-[var(--ink)]">{{ $teks }}</p>
                                    <p class="mt-0.5 truncate text-sm text-slate-500">{{ data_get($row, 'judul', '-') }} · {{ $nama }}</p>
                                    <p class="mt-0.5 text-xs text-slate-400">{{ $waktu }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Buku terpopuler --}}
        <div class="{{ $card }} lg:col-span-7">
            <div class="{{ $head }}"><h2 class="{{ $judul }}">Buku Terpopuler</h2></div>

            <div class="px-6 pb-2 pt-3">
                @if ($bukuPopuler->isEmpty())
                    <div class="my-4 {{ $empty }}">Peringkat muncul setelah ada peminjaman.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b-2 border-slate-100 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <th class="py-3 pr-4">Buku</th>
                                    <th class="px-4 py-3">Dipinjam</th>
                                    <th class="py-3 pl-4">Popularitas</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($bukuPopuler as $buku)
                                    @php
                                        $total  = (int) data_get($buku, 'total', 0);
                                        $persen = round($total / $maxPopuler * 100);
                                        $warna  = $tile[$loop->index % count($tile)];
                                    @endphp
                                    <tr class="transition-colors hover:bg-slate-50/70">
                                        <td class="py-3.5 pr-4">
                                            <div class="flex items-center gap-3">
                                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-white" @style(['background: ' . $warna])>
                                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikonBuku }}"/></svg>
                                                </span>
                                                <span class="max-w-[14rem] truncate font-medium text-[var(--ink)]">{{ data_get($buku, 'judul', '-') }}</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3.5 text-slate-600">{{ number_format($total) }}×</td>
                                        <td class="py-3.5 pl-4">
                                            <div class="flex items-center gap-3">
                                                <div class="h-1.5 w-full min-w-[5rem] rounded-full bg-slate-100">
                                                    <div class="h-1.5 rounded-full" @style(['width: ' . $persen . '%', 'background: ' . $warna])></div>
                                                </div>
                                                <span class="w-9 shrink-0 text-right text-xs text-slate-500">{{ $persen }}%</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>

    {{-- ============ TERLAMBAT + ANGGOTA ============ --}}
    <section class="dsh-in grid gap-6 lg:grid-cols-2" style="animation-delay:240ms">

        <div class="{{ $card }}">
            <div class="{{ $head }}">
                <h2 class="{{ $judul }}">Terlambat Dikembalikan</h2>
                @if ($jumlahTerlambat > 0)
                    <span class="rounded bg-[var(--salmon)] px-2 py-0.5 text-xs font-bold text-white">{{ $jumlahTerlambat }}</span>
                @endif
            </div>
            <div class="p-6">
                @if ($peminjamanTerlambat->isEmpty())
                    <div class="flex items-center gap-3 rounded-md bg-emerald-50 px-4 py-4">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[var(--green)] text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="text-sm font-medium text-emerald-800">Semua buku masih dalam batas waktu.</p>
                    </div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($peminjamanTerlambat as $row)
                            @php
                                $hari = data_get($row, 'tanggal_jatuh_tempo')
                                    ? (int) \Carbon\Carbon::parse(data_get($row, 'tanggal_jatuh_tempo'))->startOfDay()->diffInDays(now()->startOfDay())
                                    : 0;
                            @endphp
                            <li class="flex items-center justify-between gap-3 py-3 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink)]">{{ data_get($row, 'nama_anggota', '-') }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ data_get($row, 'judul', '-') }}</p>
                                </div>
                                <span class="shrink-0 rounded bg-[var(--salmon)] px-2 py-1 text-[11px] font-bold text-white">{{ $hari }} hari</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        <div class="{{ $card }}">
            <div class="{{ $head }}">
                <h2 class="{{ $judul }}">Anggota Terbaru</h2>
                <a href="{{ url('/admin/anggota') }}" class="text-sm font-medium text-[var(--blue)] hover:underline">Lihat semua</a>
            </div>
            <div class="p-6">
                @if ($anggotaTerbaru->isEmpty())
                    <div class="{{ $empty }}">Anggota baru akan tampil di sini.</div>
                @else
                    <ul class="divide-y divide-slate-100">
                        @foreach ($anggotaTerbaru as $anggota)
                            @php $nama = data_get($anggota, 'nama', data_get($anggota, 'name', '-')); @endphp
                            <li class="flex items-center gap-3 py-3 first:pt-0 last:pb-0">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-sm font-bold text-white" @style(['background: ' . $tile[$loop->index % count($tile)]])>{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink)]">{{ $nama }}</p>
                                    @if (data_get($anggota, 'email'))
                                        <p class="truncate text-xs text-slate-500">{{ data_get($anggota, 'email') }}</p>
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