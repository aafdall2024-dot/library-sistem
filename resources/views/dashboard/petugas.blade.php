@extends('layouts.app')

@section('title', 'Dashboard Petugas')

@section('content')
@php
    $kartu = [
        ['Total Buku',        $stats['buku'],      'text-[#0a2a63] bg-blue-50',      'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['Anggota',           $stats['anggota'],   'text-emerald-600 bg-emerald-50', 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
        ['Sedang dipinjam',   $stats['dipinjam'],  'text-orange-600 bg-orange-50',  'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
        ['Terlambat kembali', $stats['terlambat'], 'text-rose-600 bg-rose-50',      'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z'],
    ];

    $aksi = [
        ['Catat peminjaman',    url('/admin/peminjaman')],
        ['Proses pengembalian', url('/admin/pengembalian')],
        ['Kelola data buku',    route('buku.index')],
        ['Data anggota',        url('/admin/anggota')],
        ['File digital',        url('/admin/file-digital')],
    ];
@endphp

<div class="space-y-6 pb-12">

    <!-- Sambutan -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm">
        <p class="text-sm text-slate-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900 tracking-tight">Halo, {{ Auth::user()->name ?? 'Petugas' }}</h1>
        <p class="mt-1 text-sm text-slate-500">Ringkasan layanan perpustakaan hari ini.</p>
    </div>

    <!-- Statistik -->
    <div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
        @foreach ($kartu as [$label, $nilai, $warna, $ikon])
        <div class="bg-white rounded-2xl p-5 border border-slate-200/80 shadow-sm flex items-center gap-4">
            <span class="w-12 h-12 shrink-0 grid place-items-center rounded-xl {{ $warna }}">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $ikon }}" />
                </svg>
            </span>
            <div>
                <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ number_format($nilai, 0, ',', '.') }}</p>
                <p class="text-sm text-slate-500">{{ $label }}</p>
            </div>
        </div>
        @endforeach
    </div>

    <div class="grid lg:grid-cols-3 gap-6">

        <!-- Peminjaman aktif -->
        <section class="lg:col-span-2 bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="flex items-center justify-between px-6 py-4 border-b border-slate-200">
                <h2 class="font-bold text-slate-900">Peminjaman aktif</h2>
                <a href="{{ url('/admin/pengembalian') }}" class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">Lihat semua</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-medium text-slate-500">
                            <th scope="col" class="py-3 px-6">Anggota</th>
                            <th scope="col" class="py-3 px-6">Kode</th>
                            <th scope="col" class="py-3 px-6">Jatuh tempo</th>
                            <th scope="col" class="py-3 px-6 text-right"><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pinjamanAktif as $p)
                        @php
                            $tempo = \Carbon\Carbon::parse($p->tanggal_jatuh_tempo);
                            $telat = $tempo->lt(today());
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="py-3.5 px-6 font-semibold text-slate-900">{{ $p->nama_anggota }}</td>
                            <td class="py-3.5 px-6 text-slate-600 tabular-nums">{{ $p->kode_transaksi }}</td>
                            <td class="py-3.5 px-6">
                                <span class="inline-flex items-center gap-2 tabular-nums">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $telat ? 'bg-rose-500' : 'bg-emerald-500' }}" aria-hidden="true"></span>
                                    <span class="{{ $telat ? 'text-rose-600 font-semibold' : 'text-slate-600' }}">
                                        {{ $tempo->locale('id')->translatedFormat('d M Y') }}
                                    </span>
                                    @if ($telat)
                                    <span class="text-xs text-rose-500">· telat {{ $tempo->diffInDays(today()) }} hari</span>
                                    @endif
                                </span>
                            </td>
                            <td class="py-3.5 px-6 text-right">
                                <a href="{{ route('peminjaman.kembali.form', $p->id) }}" class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">Kembalikan</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="py-12 text-center text-sm text-slate-500">Tidak ada peminjaman aktif.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Aksi cepat -->
        <section class="bg-white rounded-2xl border border-slate-200/80 shadow-sm">
            <div class="px-6 py-4 border-b border-slate-200">
                <h2 class="font-bold text-slate-900">Aksi cepat</h2>
            </div>
            <div class="p-3 space-y-1">
                @foreach ($aksi as [$teks, $href])
                <a href="{{ $href }}" class="flex items-center justify-between rounded-xl px-3.5 py-3 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    {{ $teks }}
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
                @endforeach
            </div>
        </section>
    </div>
</div>
@endsection