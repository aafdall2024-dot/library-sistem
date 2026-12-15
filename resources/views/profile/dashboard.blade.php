@extends('layouts.app')

@section('title', 'Dashboard Administrator — Library Sistem')

@push('styles')
<style>
    [x-cloak] { display: none !important; }
    .dsh { --orange: #f2783a; --blue: #2f9be0; --red: #e5483e; --yellow: #fbbc2d; --teal: #2bb5a0; --ink: #1b2337; }

    /* Satu momen animasi: area grafik tersingkap dari kiri ke kanan */
    @keyframes dsh-reveal {
        from { clip-path: inset(-6px 100% -6px -6px); }
        to   { clip-path: inset(-6px -6px -6px -6px); }
    }
    .dsh-reveal { animation: dsh-reveal 1.1s cubic-bezier(.3,.7,.2,1) both; }
    @media (prefers-reduced-motion: reduce) { .dsh-reveal { animation: none; } }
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
    $totals     = $grafikPeminjaman->pluck('total')->all();
    $puncak     = $totals ? (int) array_search(max($totals), $totals) : 0;

    $persenDipinjam = ($totalBuku ?? 0) > 0
        ? min(100, round(($totalPeminjaman ?? 0) / $totalBuku * 100))
        : 0;
    $persenTersedia = 100 - $persenDipinjam;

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
    $legenda   = [
        ['Dipinjam',  $tepat,     '#2f9be0'],
        ['Terlambat', $terlambat, '#e5483e'],
        ['Tersedia',  $tersedia,  '#fbbc2d'],
    ];
    $segmen = [];
    $cum    = 0;
    foreach ($legenda as [, $v, $warnaSeg]) {
        if ($v > 0 && $denom > 0) {
            $len = round($v / $denom * $C, 2);
            $segmen[] = [$len, round(-$cum, 2), $warnaSeg];
            $cum += $len;
        }
    }

    $card  = 'rounded-xl bg-white shadow-[0_1px_2px_rgba(16,24,40,.05)]';
    $judul = 'text-base font-semibold text-[var(--ink)]';
    $empty = 'rounded-lg border border-dashed border-slate-200 px-4 py-8 text-center text-sm text-slate-400';
    $link  = 'text-sm font-medium text-[var(--orange)] hover:underline';
    $chip  = 'grid h-7 w-7 place-items-center rounded-md';

    $ikonBuku = 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253';

    $tile = ['#f2783a', '#2f9be0', '#e5483e', '#2bb5a0', '#fbbc2d'];
    $warnaAvatar = ['#2f9be0', '#f2783a', '#2bb5a0', '#e5483e', '#8b6fd6'];
    $buku1 = $bukuPopuler->first();
@endphp

<div class="dsh w-full space-y-5 pb-12">

    {{-- ============ JUDUL ============ --}}
    <header class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[var(--ink)]">Dashboard</h1>
            <p class="mt-0.5 text-sm text-slate-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }} — selamat datang, {{ \Illuminate\Support\Str::before(Auth::user()->name ?? 'Administrator', ' ') }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ url('/admin/peminjaman') }}" class="inline-flex items-center gap-2 rounded-lg bg-[var(--orange)] px-4 py-2.5 text-sm font-semibold text-white transition hover:brightness-95 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-300">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.4" d="M12 5v14M5 12h14"/></svg>
                Peminjaman baru
            </a>
            <a href="{{ route('buku.index') }}" class="rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-slate-600 shadow-[0_1px_2px_rgba(16,24,40,.05)] transition hover:bg-slate-50">Data buku</a>
            <a href="{{ url('/') }}" class="rounded-lg bg-white px-4 py-2.5 text-sm font-medium text-slate-600 shadow-[0_1px_2px_rgba(16,24,40,.05)] transition hover:bg-slate-50">Beranda katalog</a>
        </div>
    </header>

    {{-- ============ KARTU STATISTIK ============ --}}
    <section aria-label="Statistik perpustakaan" class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">

        {{-- Koleksi buku --}}
        <div class="{{ $card }} p-5">
            <div class="flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <span class="{{ $chip }} bg-sky-50 text-sky-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikonBuku }}"/></svg></span>
                Koleksi buku
            </div>
            <div class="mt-4 flex items-end justify-between gap-3">
                <p class="text-[1.9rem] font-bold leading-none text-[var(--ink)]">{{ number_format($totalBuku ?? 0) }}</p>
                <svg viewBox="0 0 40 40" class="h-11 w-11 -rotate-90" role="img" aria-label="{{ $persenTersedia }} persen tersedia">
                    <circle cx="20" cy="20" r="16" fill="none" stroke="#e8f6f3" stroke-width="5"/>
                    <circle cx="20" cy="20" r="16" fill="none" stroke="#2bb5a0" stroke-width="5" stroke-linecap="round"
                            stroke-dasharray="{{ round($persenTersedia / 100 * 100.53, 2) }} 100.53"/>
                </svg>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-teal-600">{{ $persenTersedia }}%</span> sedang tersedia di rak</p>
        </div>

        {{-- Anggota --}}
        <div class="{{ $card }} p-5">
            <div class="flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <span class="{{ $chip }} bg-violet-50 text-violet-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg></span>
                Anggota
            </div>
            <div class="mt-4 flex items-end justify-between gap-3">
                <p class="text-[1.9rem] font-bold leading-none text-[var(--ink)]">{{ number_format($totalAnggota ?? 0) }}</p>
                <div class="flex -space-x-2">
                    @foreach ($anggotaTerbaru->take(3) as $a)
                        @php $nm = data_get($a, 'nama', data_get($a, 'name', '-')); @endphp
                        <span class="grid h-8 w-8 place-items-center rounded-full border-2 border-white text-xs font-bold text-white" @style(['background: ' . $warnaAvatar[$loop->index % 5]])>{{ strtoupper(mb_substr($nm, 0, 1)) }}</span>
                    @endforeach
                </div>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-violet-600">Anggota</span> terdaftar di perpustakaan</p>
        </div>

        {{-- Sedang dipinjam --}}
        <div class="{{ $card }} p-5">
            <div class="flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <span class="{{ $chip }} bg-sky-50 text-sky-600"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg></span>
                Sedang dipinjam
            </div>
            <div class="mt-4 flex items-end justify-between gap-3">
                <p class="text-[1.9rem] font-bold leading-none text-[var(--ink)]">{{ number_format($totalPeminjaman ?? 0) }}</p>
                <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="h-10 w-24 overflow-visible" aria-hidden="true">
                    <defs>
                        <linearGradient id="spk" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#2f9be0" stop-opacity=".3"/><stop offset="1" stop-color="#2f9be0" stop-opacity="0"/></linearGradient>
                    </defs>
                    @if ($garis !== '')
                        <path d="{{ $area }}" fill="url(#spk)"/>
                        <path d="{{ $garis }}" fill="none" stroke="#2f9be0" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                    @else
                        <path d="M0,80 L100,80" fill="none" stroke="#2f9be0" stroke-width="2" stroke-linecap="round" vector-effect="non-scaling-stroke"/>
                    @endif
                </svg>
            </div>
            <p class="mt-3 text-xs text-slate-500"><span class="font-semibold text-sky-600">{{ $persenDipinjam }}%</span> dari seluruh koleksi</p>
        </div>

        {{-- Denda --}}
        <div class="{{ $card }} p-5">
            <div class="flex items-center gap-2 text-[13px] font-medium text-slate-500">
                <span class="{{ $chip }} bg-orange-50 text-orange-500"><svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></span>
                Denda belum dibayar
            </div>
            <div class="mt-4 flex items-end justify-between gap-3">
                <p class="whitespace-nowrap text-[1.9rem] font-bold leading-none text-[var(--ink)]">Rp{{ number_format($totalDenda ?? 0, 0, ',', '.') }}</p>
            </div>
            <p class="mt-3 text-xs text-slate-500">
                @if (($totalDenda ?? 0) > 0)
                    <span class="font-semibold text-red-500">Perlu ditagih</span> dari anggota
                @else
                    <span class="font-semibold text-emerald-600">Semua lunas</span>, tidak ada tagihan
                @endif
            </p>
        </div>
    </section>

    {{-- ============ GRAFIK + DONAT ============ --}}
    <section class="grid gap-5 lg:grid-cols-12">

        <div class="{{ $card }} p-6 lg:col-span-8">
            <div class="flex items-center justify-between">
                <h2 class="{{ $judul }}">Analitik Peminjaman</h2>
                <span class="rounded-md bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">6 bulan terakhir</span>
            </div>

            @if (! $adaGrafik)
                <div class="{{ $empty }} mt-5">Grafik muncul setelah ada data peminjaman.</div>
            @else
                <div class="mt-5 flex gap-3">
                    <div class="relative h-64 w-8 shrink-0 text-right text-xs text-slate-400">
                        @foreach ($ticks as [$val, $pos])
                            <span class="absolute right-0 -translate-y-1/2" @style(['top: ' . $pos . '%'])>{{ $val }}</span>
                        @endforeach
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="relative mx-5" x-data="{ h: {{ $puncak }} }">
                            <div class="relative h-64" @mouseleave="h = {{ $puncak }}">
                                @foreach ($ticks as [$val, $pos])
                                    <div aria-hidden="true" class="absolute inset-x-0 border-t border-slate-100" @style(['top: ' . $pos . '%'])></div>
                                @endforeach

                                <svg class="absolute inset-0 h-full w-full overflow-visible" viewBox="0 0 100 100" preserveAspectRatio="none" aria-hidden="true">
                                    <defs>
                                        <linearGradient id="dshArea" x1="0" y1="0" x2="0" y2="1">
                                            <stop offset="0%" stop-color="#f2783a" stop-opacity=".32"/>
                                            <stop offset="100%" stop-color="#f2783a" stop-opacity="0"/>
                                        </linearGradient>
                                    </defs>
                                    <g class="dsh-reveal">
                                        <path d="{{ $area }}" fill="url(#dshArea)"/>
                                        <path d="{{ $garis }}" fill="none" stroke="#f2783a" stroke-width="2.5"
                                              stroke-linecap="round" stroke-linejoin="round" vector-effect="non-scaling-stroke"/>
                                    </g>
                                </svg>

                                @foreach ($pts as $i => $p)
                                    {{-- garis putus-putus vertikal & horizontal pada titik aktif --}}
                                    <div x-cloak x-show="h === {{ $i }}" aria-hidden="true" class="absolute inset-y-0 border-l border-dashed border-orange-300" @style(['left: ' . $p[0] . '%'])></div>
                                    <div x-cloak x-show="h === {{ $i }}" aria-hidden="true" class="absolute inset-x-0 border-t border-dashed border-orange-300" @style(['top: ' . $p[1] . '%'])></div>

                                    {{-- titik --}}
                                    <span x-cloak x-show="h === {{ $i }}"
                                          class="absolute h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-[var(--orange)] bg-white"
                                          @style(['left: ' . $p[0] . '%', 'top: ' . $p[1] . '%'])></span>

                                    {{-- tooltip oranye --}}
                                    <div x-cloak x-show="h === {{ $i }}"
                                         class="pointer-events-none absolute z-10 -translate-x-1/2 -translate-y-full whitespace-nowrap rounded-md bg-[var(--orange)] px-2.5 py-1 text-xs font-semibold text-white shadow-md"
                                         @style(['left: ' . $p[0] . '%', 'top: calc(' . $p[1] . '% - 12px)'])>
                                        {{ $grafikPeminjaman[$i]['total'] }} transaksi
                                    </div>

                                    {{-- zona hover --}}
                                    <div class="absolute inset-y-0 -translate-x-1/2 cursor-crosshair"
                                         @style(['left: ' . $p[0] . '%', 'width: ' . $lebarZona . '%'])
                                         @mouseenter="h = {{ $i }}"></div>
                                @endforeach
                            </div>

                            <div class="relative mt-3 h-5">
                                @foreach ($pts as $i => $p)
                                    <span class="absolute -translate-x-1/2 text-xs text-slate-500" :class="h === {{ $i }} ? 'font-semibold text-[var(--orange)]' : ''" @style(['left: ' . $p[0] . '%'])>{{ $grafikPeminjaman[$i]['label'] }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <div class="{{ $card }} flex flex-col p-6 lg:col-span-4">
            <div class="flex items-center justify-between">
                <h2 class="{{ $judul }}">Sirkulasi Koleksi</h2>
            </div>

            <div class="relative mx-auto mt-5 h-44 w-44">
                <svg viewBox="0 0 100 100" class="h-44 w-44 -rotate-90" role="img" aria-label="{{ $persenDipinjam }} persen koleksi sedang dipinjam">
                    <circle cx="50" cy="50" r="40" fill="none" stroke="#eef1f6" stroke-width="14"/>
                    @foreach ($segmen as [$len, $off, $warnaSeg])
                        <circle cx="50" cy="50" r="40" fill="none" stroke="{{ $warnaSeg }}" stroke-width="14"
                                stroke-dasharray="{{ $len }} {{ round($C - $len, 2) }}" stroke-dashoffset="{{ $off }}"/>
                    @endforeach
                </svg>
                <div class="absolute inset-0 grid place-items-center text-center">
                    <div>
                        <p class="text-3xl font-bold leading-none text-[var(--ink)]">{{ number_format($totalBuku ?? 0) }}</p>
                        <p class="mt-1 text-xs text-slate-500">judul buku</p>
                    </div>
                </div>
            </div>

            <ul class="mt-6 space-y-3 text-sm">
                @foreach ($legenda as [$nama, $v, $warnaSeg])
                    <li class="flex items-center justify-between gap-3">
                        <span class="flex items-center gap-2.5 text-slate-600">
                            <span class="h-2.5 w-2.5 rounded-full" @style(['background: ' . $warnaSeg])></span>
                            {{ $nama }}
                            <span class="text-xs text-slate-400">({{ $denom > 0 ? round($v / $denom * 100) : 0 }}%)</span>
                        </span>
                        <span class="font-semibold text-[var(--ink)]">{{ number_format($v) }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    {{-- ============ BUKU TERPOPULER + SEDANG TREN ============ --}}
    <section class="grid gap-5 lg:grid-cols-12">

        <div class="{{ $card }} lg:col-span-8">
            <div class="flex items-center justify-between px-6 pt-5">
                <h2 class="{{ $judul }}">Buku Terpopuler</h2>
                <span class="rounded-md bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-600">Paling sering dipinjam</span>
            </div>

            <div class="px-6 pb-3 pt-3">
                @if ($bukuPopuler->isEmpty())
                    <div class="{{ $empty }} my-3">Peringkat muncul setelah ada peminjaman.</div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-left text-xs font-semibold text-slate-500">
                                    <th class="py-3 pr-4">Judul buku</th>
                                    <th class="px-4 py-3">Dipinjam</th>
                                    <th class="px-4 py-3">Popularitas</th>
                                    <th class="py-3 pl-4 text-right">Peringkat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @foreach ($bukuPopuler as $buku)
                                    @php
                                        $total  = (int) data_get($buku, 'total', 0);
                                        $persen = round($total / $maxPopuler * 100);
                                        $warna  = $tile[$loop->index % count($tile)];
                                    @endphp
                                    <tr>
                                        <td class="py-3 pr-4">
                                            <div class="flex items-center gap-3">
                                                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg text-white" @style(['background: ' . $warna])>
                                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikonBuku }}"/></svg>
                                                </span>
                                                <span class="max-w-[16rem] truncate font-medium text-[var(--ink)]">{{ data_get($buku, 'judul', '-') }}</span>
                                            </div>
                                        </td>
                                        <td class="whitespace-nowrap px-4 py-3 text-slate-600">{{ number_format($total) }}×</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center gap-3">
                                                <div class="h-1.5 w-full min-w-[5rem] rounded-full bg-slate-100">
                                                    <div class="h-1.5 rounded-full" @style(['width: ' . $persen . '%', 'background: ' . $warna])></div>
                                                </div>
                                                <span class="w-9 shrink-0 text-right text-xs text-slate-500">{{ $persen }}%</span>
                                            </div>
                                        </td>
                                        <td class="py-3 pl-4 text-right">
                                            <span class="inline-block rounded-md border px-2.5 py-0.5 text-xs font-semibold {{ $loop->first ? 'border-orange-300 bg-orange-50 text-orange-600' : 'border-slate-200 text-slate-500' }}">#{{ $loop->iteration }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        {{-- Sedang tren --}}
        <div class="relative flex min-h-[18rem] flex-col justify-between overflow-hidden rounded-xl bg-gradient-to-br from-[#f7c5c0] via-[#f2a89f] to-[#f2783a] p-6 text-white lg:col-span-4">
            <div aria-hidden="true" class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full bg-white/20"></div>
            <div aria-hidden="true" class="pointer-events-none absolute -bottom-14 -left-10 h-48 w-48 rounded-full bg-white/10"></div>
            <svg aria-hidden="true" class="pointer-events-none absolute bottom-3 right-3 h-28 w-28 text-white/25" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="{{ $ikonBuku }}"/></svg>

            <div class="relative flex items-center justify-between">
                <h2 class="text-base font-semibold">Sedang Tren</h2>
                @if ($buku1)
                    <span class="rounded-md bg-white/25 px-2.5 py-1 text-xs font-semibold">Peringkat #1</span>
                @endif
            </div>

            <div class="relative mt-10">
                @if ($buku1)
                    <p class="text-2xl font-bold leading-snug">{{ data_get($buku1, 'judul', '-') }}</p>
                    <p class="mt-2 text-sm text-white/90">Dipinjam {{ number_format((int) data_get($buku1, 'total', 0)) }}× — buku paling diminati saat ini.</p>
                @else
                    <p class="text-lg font-semibold">Belum ada buku tren</p>
                    <p class="mt-1 text-sm text-white/90">Buku yang paling sering dipinjam akan tampil di sini.</p>
                @endif
            </div>
        </div>
    </section>

    {{-- ============ AKTIVITAS + TERLAMBAT + ANGGOTA ============ --}}
    <section class="grid gap-5 lg:grid-cols-3">

        {{-- Aktivitas terbaru --}}
        <div class="{{ $card }}">
            <div class="flex items-center justify-between px-6 pt-5">
                <h2 class="{{ $judul }}">Aktivitas Terbaru</h2>
                <a href="{{ url('/admin/peminjaman') }}" class="{{ $link }}">Lihat semua</a>
            </div>
            <div class="p-6 pt-4">
                @if ($peminjamanTerbaru->isEmpty())
                    <div class="{{ $empty }}">Belum ada peminjaman. Transaksi baru akan muncul di sini.</div>
                @else
                    <ul>
                        @foreach ($peminjamanTerbaru as $row)
                            @php
                                $st    = strtolower((string) data_get($row, 'status'));
                                $nama  = data_get($row, 'nama_anggota', '-');
                                $waktu = data_get($row, 'tanggal_pinjam')
                                    ? \Carbon\Carbon::parse(data_get($row, 'tanggal_pinjam'))->locale('id')->diffForHumans()
                                    : '-';
                                [$chipIkon, $pathIkon, $teks] = match (true) {
                                    in_array($st, ['dikembalikan', 'kembali']) => ['bg-emerald-50 text-emerald-600', 'M5 13l4 4L19 7', 'Buku dikembalikan'],
                                    $st === 'terlambat'                        => ['bg-red-50 text-red-500', 'M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z', 'Pengembalian terlambat'],
                                    default                                    => ['bg-sky-50 text-sky-600', 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4', 'Peminjaman baru'],
                                };
                            @endphp
                            <li class="relative flex gap-3.5 pb-5 last:pb-0">
                                @unless ($loop->last)
                                    <span aria-hidden="true" class="absolute left-[18px] top-9 bottom-0 w-px bg-slate-100"></span>
                                @endunless
                                <span class="relative grid h-9 w-9 shrink-0 place-items-center rounded-full {{ $chipIkon }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $pathIkon }}"/></svg>
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p class="text-sm font-semibold text-[var(--ink)]">{{ $teks }}</p>
                                    <p class="truncate text-sm text-slate-500">{{ data_get($row, 'judul', '-') }}</p>
                                    <p class="truncate text-xs text-slate-400">{{ $nama }} · {{ $waktu }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Terlambat --}}
        <div class="{{ $card }}">
            <div class="flex items-center justify-between px-6 pt-5">
                <h2 class="{{ $judul }}">Terlambat Dikembalikan</h2>
                @if ($jumlahTerlambat > 0)
                    <span class="rounded-md bg-red-50 px-2 py-0.5 text-xs font-bold text-red-600">{{ $jumlahTerlambat }}</span>
                @endif
            </div>
            <div class="p-6 pt-4">
                @if ($peminjamanTerlambat->isEmpty())
                    <div class="flex items-center gap-3 rounded-lg bg-emerald-50 px-4 py-4">
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-emerald-500 text-white">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <p class="text-sm font-medium text-emerald-800">Semua buku masih dalam batas waktu.</p>
                    </div>
                @else
                    <ul class="space-y-2">
                        @foreach ($peminjamanTerlambat as $row)
                            @php
                                $hari = data_get($row, 'tanggal_jatuh_tempo')
                                    ? (int) \Carbon\Carbon::parse(data_get($row, 'tanggal_jatuh_tempo'))->startOfDay()->diffInDays(now()->startOfDay())
                                    : 0;
                            @endphp
                            <li class="flex items-center justify-between gap-3 rounded-lg bg-slate-50 px-4 py-3">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[var(--ink)]">{{ data_get($row, 'nama_anggota', '-') }}</p>
                                    <p class="truncate text-xs text-slate-500">{{ data_get($row, 'judul', '-') }}</p>
                                </div>
                                <span class="shrink-0 rounded-md border border-red-200 bg-red-50 px-2 py-0.5 text-xs font-semibold text-red-600">Telat {{ $hari }} hari</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>

        {{-- Anggota terbaru --}}
        <div class="{{ $card }}">
            <div class="flex items-center justify-between px-6 pt-5">
                <h2 class="{{ $judul }}">Anggota Terbaru</h2>
                <a href="{{ url('/admin/anggota') }}" class="{{ $link }}">Lihat semua</a>
            </div>
            <div class="p-6 pt-4">
                @if ($anggotaTerbaru->isEmpty())
                    <div class="{{ $empty }}">Anggota baru akan tampil di sini.</div>
                @else
                    <ul class="space-y-1">
                        @foreach ($anggotaTerbaru as $anggota)
                            @php $nama = data_get($anggota, 'nama', data_get($anggota, 'name', '-')); @endphp
                            <li class="flex items-center gap-3 rounded-lg px-2 py-2 transition hover:bg-slate-50">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-full text-sm font-bold text-white" @style(['background: ' . $warnaAvatar[$loop->index % 5]])>{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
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