@extends('layouts.app')

@section('title', 'Dashboard Administrator — Library Sistem')

@push('styles')
<style>
    body.bg-slate-50 { background: #f6f5f2 !important; }
    header.sticky { background: #fff !important; border-bottom-color: #e7e5e0 !important; }
    .dsh { --accent: #4f46e5; --ink: #18181b; }
    .dsh .num { font-feature-settings: "tnum"; letter-spacing: -0.02em; }
    @keyframes dsh-in { from { opacity: 0; transform: translateY(6px); } to { opacity: 1; transform: none; } }
    .dsh-in { animation: dsh-in .4s ease both; }
</style>
@endpush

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
    $midGrafik  = (int) ceil($maxGrafik / 2);
    $adaGrafik  = $grafikPeminjaman->sum('total') > 0;
    $lastIndex  = $grafikPeminjaman->count() - 1;

    $persenDipinjam = ($totalBuku ?? 0) > 0
        ? min(100, round(($totalPeminjaman ?? 0) / $totalBuku * 100))
        : 0;

    // Status: titik warna + teks (tanpa pill)
    $statusDot = fn ($s) => match (strtolower((string) $s)) {
        'dipinjam'                => 'bg-amber-500',
        'dikembalikan', 'kembali' => 'bg-emerald-500',
        'terlambat'               => 'bg-rose-500',
        default                   => 'bg-stone-400',
    };

    $card  = 'bg-white rounded-xl border border-stone-200';
    $label = 'text-[11px] font-semibold uppercase tracking-[0.08em] text-stone-500';
    $empty = 'rounded-lg border border-dashed border-stone-300 px-4 py-8 text-center text-sm text-stone-400';
@endphp

<div class="dsh max-w-7xl w-full mx-auto pb-12 space-y-6">

    {{-- ============ HEADER ============ --}}
    <header class="dsh-in flex flex-col md:flex-row md:items-end md:justify-between gap-4">
        <div>
            <p class="{{ $label }}">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h1 class="mt-1.5 text-[1.65rem] font-bold tracking-tight text-[var(--ink)]">
                Selamat datang, {{ \Illuminate\Support\Str::before(Auth::user()->name ?? 'Administrator', ' ') }}
            </h1>
            <p class="mt-1 text-sm text-stone-500">Ringkasan koleksi, anggota, dan sirkulasi hari ini.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a href="{{ url('/admin/peminjaman') }}"
               class="inline-flex items-center gap-2 rounded-lg bg-[var(--ink)] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14M5 12h14"/></svg>
                Peminjaman baru
            </a>
            <a href="{{ route('buku.index') }}"
               class="rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">
                Data buku
            </a>
            <a href="{{ url('/') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-stone-300 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">
                Beranda katalog
                <svg class="w-3.5 h-3.5 text-stone-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17L17 7M9 7h8v8"/></svg>
            </a>
        </div>
    </header>

    {{-- ============ STATISTIK (satu strip bersekat) ============ --}}
    <section aria-label="Statistik perpustakaan"
             class="dsh-in {{ $card }} grid sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-stone-200 overflow-hidden"
             style="animation-delay:60ms">

        <div class="p-6">
            <p class="{{ $label }}">Koleksi buku</p>
            <p class="num mt-3 text-4xl font-bold text-[var(--ink)]">{{ number_format($totalBuku ?? 0) }}</p>
            <p class="mt-2 text-xs text-stone-500">Judul terdaftar di sistem</p>
        </div>

        <div class="p-6">
            <p class="{{ $label }}">Anggota</p>
            <p class="num mt-3 text-4xl font-bold text-[var(--ink)]">{{ number_format($totalAnggota ?? 0) }}</p>
            <p class="mt-2 text-xs text-stone-500">Anggota perpustakaan aktif</p>
        </div>

        <div class="p-6">
            <div class="flex items-center justify-between">
                <p class="{{ $label }}">Sedang dipinjam</p>
                <span class="num text-xs font-semibold text-stone-500">{{ $persenDipinjam }}%</span>
            </div>
            <p class="num mt-3 text-4xl font-bold text-[var(--ink)]">{{ number_format($totalPeminjaman ?? 0) }}</p>
            <div class="mt-3 h-1 rounded-full bg-stone-100">
                <div class="h-1 rounded-full bg-[var(--accent)]" @style(['width: ' . $persenDipinjam . '%'])></div>
            </div>
        </div>

        <div class="p-6">
            <div class="flex items-center justify-between">
                <p class="{{ $label }}">Denda belum dibayar</p>
                @if (($totalDenda ?? 0) > 0)
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-rose-600"><span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>Perlu ditagih</span>
                @else
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-600"><span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Lunas</span>
                @endif
            </div>
            <p class="num mt-3 text-4xl font-bold text-[var(--ink)] whitespace-nowrap">
                <span class="text-base font-semibold text-stone-400 mr-1">Rp</span>{{ number_format($totalDenda ?? 0, 0, ',', '.') }}
            </p>
            <p class="mt-2 text-xs text-stone-500">Akumulasi denda keterlambatan</p>
        </div>
    </section>

    {{-- ============ GRAFIK + TERPOPULER ============ --}}
    <section class="dsh-in grid lg:grid-cols-5 gap-6" style="animation-delay:120ms">

        {{-- Grafik --}}
        <div class="{{ $card }} lg:col-span-3 p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="text-base font-bold text-[var(--ink)]">Peminjaman 6 bulan terakhir</h2>
                    <p class="mt-0.5 text-xs text-stone-500">Jumlah transaksi per bulan</p>
                </div>
                @if ($adaGrafik)
                    <p class="text-right">
                        <span class="num block text-2xl font-bold leading-none text-[var(--ink)]">{{ number_format($grafikPeminjaman->sum('total')) }}</span>
                        <span class="text-xs text-stone-500">total transaksi</span>
                    </p>
                @endif
            </div>

            @if (! $adaGrafik)
                <div class="mt-6 {{ $empty }}">Grafik muncul setelah ada data peminjaman.</div>
            @else
                <div class="mt-6 flex gap-3">
                    <div class="num flex flex-col justify-between h-48 w-6 text-right text-[11px] text-stone-400">
                        <span>{{ $maxGrafik }}</span>
                        <span>{{ $midGrafik }}</span>
                        <span>0</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="relative h-48">
                            <div class="absolute inset-0 flex flex-col justify-between" aria-hidden="true">
                                <div class="border-t border-stone-100"></div>
                                <div class="border-t border-stone-100"></div>
                                <div class="border-t border-stone-200"></div>
                            </div>

                            <div class="absolute inset-0 flex items-end gap-3 sm:gap-5 px-1">
                                @foreach ($grafikPeminjaman as $i => $bln)
                                    @php
                                        $isLast = $i === $lastIndex;
                                        $tinggi = $bln['total'] > 0 ? max(4, round($bln['total'] / $maxGrafik * 86)) : 1;
                                    @endphp
                                    <div class="group flex-1 h-full flex flex-col items-center justify-end">
                                        <span class="num mb-1 text-[11px] font-semibold {{ $isLast ? 'text-[var(--accent)]' : 'text-stone-400 group-hover:text-stone-700' }}">{{ $bln['total'] }}</span>
                                        <div class="w-full max-w-[2.75rem] rounded-t-md transition-colors {{ $isLast ? 'bg-[var(--accent)]' : 'bg-stone-200 group-hover:bg-stone-300' }}"
                                             @style(['height: ' . $tinggi . '%'])></div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="mt-2 flex gap-3 sm:gap-5 px-1">
                            @foreach ($grafikPeminjaman as $i => $bln)
                                <span class="flex-1 text-center text-xs {{ $i === $lastIndex ? 'font-semibold text-[var(--ink)]' : 'text-stone-500' }}">{{ $bln['label'] }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- Buku terpopuler --}}
        <div class="{{ $card }} lg:col-span-2 p-6">
            <h2 class="text-base font-bold text-[var(--ink)]">Buku terpopuler</h2>
            <p class="mt-0.5 text-xs text-stone-500">Berdasarkan jumlah peminjaman</p>

            @if ($bukuPopuler->isEmpty())
                <div class="mt-6 {{ $empty }}">Peringkat muncul setelah ada peminjaman.</div>
            @else
                <ol class="mt-5 divide-y divide-stone-100">
                    @foreach ($bukuPopuler as $buku)
                        @php $total = (int) data_get($buku, 'total', 0); @endphp
                        <li class="py-3 first:pt-0 last:pb-0">
                            <div class="flex items-baseline gap-3">
                                <span class="num w-5 shrink-0 text-xs font-semibold {{ $loop->first ? 'text-[var(--accent)]' : 'text-stone-400' }}">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <p class="min-w-0 flex-1 truncate text-sm font-medium text-[var(--ink)]">{{ data_get($buku, 'judul', '-') }}</p>
                                <span class="num shrink-0 text-xs font-semibold text-stone-500">{{ number_format($total) }}×</span>
                            </div>
                            <div class="mt-2 ml-8 h-1 rounded-full bg-stone-100">
                                <div class="h-1 rounded-full {{ $loop->first ? 'bg-[var(--accent)]' : 'bg-stone-400' }}" @style(['width: ' . round($total / $maxPopuler * 100) . '%'])></div>
                            </div>
                        </li>
                    @endforeach
                </ol>
            @endif
        </div>
    </section>

    {{-- ============ TABEL + PANEL SAMPING ============ --}}
    <section class="dsh-in grid lg:grid-cols-3 gap-6" style="animation-delay:180ms">

        {{-- Peminjaman terbaru --}}
        <div class="{{ $card }} lg:col-span-2 overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-base font-bold text-[var(--ink)]">Peminjaman terbaru</h2>
                <a href="{{ url('/admin/peminjaman') }}" class="text-sm font-semibold text-[var(--accent)] hover:underline underline-offset-4">Lihat semua</a>
            </div>

            @if ($peminjamanTerbaru->isEmpty())
                <div class="mx-6 mb-6 {{ $empty }}">Belum ada peminjaman. Transaksi baru akan muncul di sini.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-y border-stone-200 bg-stone-50 text-left {{ $label }}">
                                <th class="px-6 py-2.5 font-semibold">Anggota</th>
                                <th class="px-4 py-2.5 font-semibold">Buku</th>
                                <th class="px-4 py-2.5 font-semibold whitespace-nowrap">Tanggal</th>
                                <th class="px-6 py-2.5 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach ($peminjamanTerbaru as $row)
                                @php $namaPeminjam = data_get($row, 'nama_anggota', '-'); @endphp
                                <tr class="transition-colors hover:bg-stone-50">
                                    <td class="px-6 py-3">
                                        <div class="flex items-center gap-3">
                                            <span class="grid place-items-center w-8 h-8 shrink-0 rounded-full bg-stone-100 text-xs font-bold text-stone-600">{{ strtoupper(mb_substr($namaPeminjam, 0, 1)) }}</span>
                                            <span class="font-medium text-[var(--ink)] whitespace-nowrap">{{ $namaPeminjam }}</span>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 max-w-[16rem] truncate text-stone-600">{{ data_get($row, 'judul', '-') }}</td>
                                    <td class="num px-4 py-3 whitespace-nowrap text-stone-500">
                                        {{ data_get($row, 'tanggal_pinjam') ? \Carbon\Carbon::parse(data_get($row, 'tanggal_pinjam'))->locale('id')->translatedFormat('j M Y') : '-' }}
                                    </td>
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center gap-2 text-[13px] font-medium text-stone-700">
                                            <span class="w-1.5 h-1.5 rounded-full {{ $statusDot(data_get($row, 'status')) }}"></span>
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

        {{-- Panel samping --}}
        <div class="space-y-6">

            {{-- Terlambat --}}
            <div class="{{ $card }} p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[var(--ink)]">Terlambat dikembalikan</h2>
                    @if ($jumlahTerlambat > 0)
                        <span class="num text-sm font-bold text-rose-600">{{ $jumlahTerlambat }}</span>
                    @endif
                </div>

                @if ($peminjamanTerlambat->isEmpty())
                    <div class="mt-4 flex items-center gap-2.5 rounded-lg bg-emerald-50 px-3.5 py-3 text-sm text-emerald-800">
                        <svg class="w-4 h-4 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        Semua buku masih dalam batas waktu.
                    </div>
                @else
                    <ul class="mt-4 divide-y divide-stone-100">
                        @foreach ($peminjamanTerlambat as $row)
                            @php
                                $hari = data_get($row, 'tanggal_jatuh_tempo')
                                    ? (int) \Carbon\Carbon::parse(data_get($row, 'tanggal_jatuh_tempo'))->startOfDay()->diffInDays(now()->startOfDay())
                                    : 0;
                            @endphp
                            <li class="flex items-center justify-between gap-3 py-2.5 first:pt-0 last:pb-0">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-[var(--ink)]">{{ data_get($row, 'nama_anggota', '-') }}</p>
                                    <p class="truncate text-xs text-stone-500">{{ data_get($row, 'judul', '-') }}</p>
                                </div>
                                <span class="num shrink-0 text-xs font-semibold text-rose-600">{{ $hari }} hari</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>

            {{-- Anggota terbaru --}}
            <div class="{{ $card }} p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-bold text-[var(--ink)]">Anggota terbaru</h2>
                    <a href="{{ url('/admin/anggota') }}" class="text-sm font-semibold text-[var(--accent)] hover:underline underline-offset-4">Semua</a>
                </div>

                @if ($anggotaTerbaru->isEmpty())
                    <div class="mt-4 {{ $empty }}">Anggota baru akan tampil di sini.</div>
                @else
                    <ul class="mt-4 divide-y divide-stone-100">
                        @foreach ($anggotaTerbaru as $anggota)
                            @php $nama = data_get($anggota, 'nama', data_get($anggota, 'name', '-')); @endphp
                            <li class="flex items-center gap-3 py-2.5 first:pt-0 last:pb-0">
                                <span class="grid place-items-center w-8 h-8 shrink-0 rounded-full bg-stone-100 text-xs font-bold text-stone-600">{{ strtoupper(mb_substr($nama, 0, 1)) }}</span>
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-[var(--ink)]">{{ $nama }}</p>
                                    @if (data_get($anggota, 'email'))
                                        <p class="truncate text-xs text-stone-500">{{ data_get($anggota, 'email') }}</p>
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