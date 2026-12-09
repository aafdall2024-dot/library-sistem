@extends('layouts.app')

@section('title', 'Dashboard Administrator — Library Sistem')

@section('content')

<div class="max-w-7xl w-full mx-auto pb-12 space-y-10">

    <!-- Kepala halaman -->
    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div>
            <p class="text-sm text-slate-500">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h1 class="font-bold mt-1.5 text-3xl md:text-4xl text-slate-900 tracking-tight">
                Selamat datang, {{ \Illuminate\Support\Str::before(Auth::user()->name ?? 'Administrator', ' ') }}
            </h1>
            <p class="mt-2 text-sm text-slate-500 max-w-xl">
                Ringkasan koleksi, anggota, dan sirkulasi perpustakaan.
            </p>
        </div>
        <a href="{{ url('/') }}" class="inline-flex items-center gap-2 self-start sm:self-auto text-sm font-semibold text-[#0a2a63] hover:text-[#071d46] border border-slate-300 hover:border-[#0a2a63] rounded-lg px-4 py-2.5 transition">
            Lihat beranda katalog
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
        </a>
    </header>

    <!-- Statistik: kotak putih bersih dengan border -->
    <section aria-label="Statistik perpustakaan">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-4">

            <div class="bg-white p-6 lg:p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Koleksi buku</p>
                <p class="font-bold mt-3 text-4xl text-slate-900 tabular-nums">{{ number_format($totalBuku ?? 0) }}</p>
                <p class="mt-2 text-xs text-slate-400">Terdaftar di database sistem</p>
            </div>

            <div class="bg-white p-6 lg:p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Anggota terdaftar</p>
                <p class="font-bold mt-3 text-4xl text-slate-900 tabular-nums">{{ number_format($totalAnggota ?? 0) }}</p>
                <p class="mt-2 text-xs text-slate-400">Anggota perpustakaan aktif</p>
            </div>

            <div class="bg-white p-6 lg:p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Sedang dipinjam</p>
                <p class="font-bold mt-3 text-4xl text-slate-900 tabular-nums">{{ number_format($totalPeminjaman ?? 0) }}</p>
                <p class="mt-2 text-xs text-slate-400">Buku dalam masa peminjaman</p>
            </div>

            <div class="bg-white p-6 lg:p-7 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-sm font-semibold text-slate-500">Total denda</p>
                <p class="font-bold mt-3 text-4xl text-slate-900 tabular-nums whitespace-nowrap"><span class="text-lg mr-1 text-slate-400">Rp</span>{{ number_format($totalDenda ?? 0, 0, ',', '.') }}</p>
                <p class="mt-2 text-xs text-slate-400">Akumulasi denda keterlambatan</p>
            </div>

        </div>
    </section>

    <!-- Akses cepat: daftar, bukan deretan kartu -->
    <section aria-labelledby="akses-cepat">
        <h2 id="akses-cepat" class="font-bold text-2xl text-slate-900 tracking-tight">Akses cepat</h2>

        <div class="mt-4 grid md:grid-cols-2 md:gap-x-12 border-t border-slate-200">

            <a href="{{ route('buku.index') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Data buku</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Tambah dan ubah koleksi</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ url('/admin/penerbit') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Penerbit</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Daftar penerbit buku</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ url('/admin/kategori') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Kategori</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Kelompokkan buku menurut topik</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ url('/admin/anggota') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Anggota</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Kelola akun anggota</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ url('/admin/penulis') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Penulis</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Daftar penulis buku</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

            <a href="{{ url('/admin/laporan') }}" class="group flex items-center gap-4 py-4 border-b border-slate-200 hover:bg-slate-50 -mx-3 px-3 rounded-lg transition">
                <svg class="w-5 h-5 shrink-0 text-slate-400 group-hover:text-[#0a2a63] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                <span class="flex-1 min-w-0">
                    <span class="block text-sm font-semibold text-slate-900">Laporan</span>
                    <span class="block text-xs text-slate-500 mt-0.5">Lihat rekap perpustakaan</span>
                </span>
                <svg class="w-4 h-4 text-slate-300 group-hover:text-[#0a2a63] group-hover:translate-x-0.5 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>

        </div>
    </section>

</div>
@endsection