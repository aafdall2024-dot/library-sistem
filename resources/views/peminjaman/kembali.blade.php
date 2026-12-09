@extends('layouts.app')

@section('title', 'Pengembalian Buku — Library Sistem')

@section('content')
@php
    $terlambat = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->lt(today());
    $hariTelat = $terlambat ? (int) floor(\Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay()->diffInDays(today(), false)) : 0;
@endphp

<style>[x-cloak]{display:none !important;}</style>

<div class="max-w-4xl w-full mx-auto pb-12 space-y-6"
    x-data="{
        sel: @js(array_map('strval', (array) old('detail_id', $items->pluck('detail_id')->all()))),
        kondisi: @js((object) old('kondisi', [])),
        hari: {{ $hariTelat }},
        tarif: {{ (int) $tarif }},
        dendaRusak: {{ (int) $dendaRusak }},
        has(id) { return this.sel.includes(String(id)); },
        get jumlahRusak() { return this.sel.filter(id => this.kondisiDari(id) === 'rusak').length; },
        get denda() { return (this.hari * this.tarif * this.sel.length) + (this.jumlahRusak * this.dendaRusak); },
        rupiah(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); },
        kondisiDari(id) { return this.kondisi[id] || 'baik'; }
    }">

    <!-- Header -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('peminjaman.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-indigo-600 hover:text-indigo-700">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke daftar
            </a>
            <h3 class="mt-2 text-lg font-bold text-slate-900">Pengembalian Buku</h3>
            <p class="text-sm text-slate-500">Pilih buku yang dikembalikan dan catat kondisinya.</p>
        </div>
        <div class="text-right">
            <p class="font-mono text-xs font-semibold text-indigo-700">{{ $peminjaman->kode_transaksi }}</p>
            <p class="mt-1 text-sm font-semibold text-slate-900">{{ $peminjaman->nama_anggota ?? '-' }}</p>
            <p class="text-xs text-slate-500">{{ $peminjaman->nomor_kartu_anggota ?? '' }}</p>
        </div>
    </div>

    <!-- Estimasi denda -->
    <div x-show="denda > 0" x-cloak class="flex items-center justify-between gap-4 rounded-2xl border border-amber-200 bg-amber-50 px-5 py-4">
        <div>
            <p class="text-sm font-semibold text-amber-900">Denda keterlambatan</p>
            <p class="text-xs text-amber-700 mt-0.5">
                {{ $hariTelat }} hari x Rp {{ number_format($tarif, 0, ',', '.') }} x <span x-text="sel.length"></span> buku
            </p>
        </div>
        <p class="text-xl font-extrabold text-amber-900" x-text="rupiah(denda)"></p>
    </div>

    @if($errors->any())
    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Pengembalian belum tersimpan</p>
        <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-600">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <!-- Ringkasan tanggal -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tanggal pinjam</p>
            <p class="mt-1 font-semibold text-slate-900">{{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->locale('id')->translatedFormat('d F Y') }}</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jatuh tempo</p>
            <p class="mt-1 font-semibold text-slate-900">{{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d F Y') }}</p>
        </div>
        <div class="rounded-2xl border p-4 shadow-sm {{ $terlambat ? 'border-rose-200 bg-rose-50' : 'border-emerald-200 bg-emerald-50' }}">
            <p class="text-xs font-semibold uppercase tracking-wider {{ $terlambat ? 'text-rose-400' : 'text-emerald-500' }}">Status waktu</p>
            <p class="mt-1 font-semibold {{ $terlambat ? 'text-rose-700' : 'text-emerald-700' }}">
                {{ $terlambat ? 'Terlambat ' . $hariTelat . ' hari' : 'Tepat waktu' }}
            </p>
        </div>
    </div>

    <!-- Form -->
    <form method="POST" action="{{ route('peminjaman.kembali', $peminjaman->id) }}" class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        @csrf

        <div class="flex items-baseline justify-between gap-3 px-6 py-4 border-b border-slate-200">
            <h4 class="text-sm font-bold text-slate-900">Buku yang masih dipinjam</h4>
            <span class="text-xs font-medium text-slate-500"><span x-text="sel.length"></span> dari {{ $items->count() }} dipilih</span>
        </div>

        <ul class="divide-y divide-slate-100">
            @foreach($items as $i)
            <li class="px-6 py-4" :class="has({{ $i->detail_id }}) ? '' : 'opacity-60'">
                <div class="flex items-start gap-4">
                    <input type="checkbox" name="detail_id[]" value="{{ $i->detail_id }}" x-model="sel"
                        class="mt-1 w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">

                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 flex-wrap">
                            <p class="font-semibold text-slate-900">{{ $i->judul }}</p>
                            <span class="font-mono text-[11px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">{{ $i->kode_barcode }}</span>
                        </div>

                        <div class="mt-3 grid sm:grid-cols-[10rem_1fr] gap-3" x-show="has({{ $i->detail_id }})" x-cloak>
                            <div>
                                <label for="kondisi-{{ $i->detail_id }}" class="block text-xs font-medium text-slate-600 mb-1">Kondisi saat kembali</label>
                                <select id="kondisi-{{ $i->detail_id }}" name="kondisi[{{ $i->detail_id }}]" x-model="kondisi[{{ $i->detail_id }}]"
                                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                                    <option value="baik">Baik</option>
                                    <option value="rusak">Rusak</option>
                                </select>
                            </div>
                            <div>
                                <label for="catatan-{{ $i->detail_id }}" class="block text-xs font-medium text-slate-600 mb-1">
                                    Catatan <span class="text-slate-400">(opsional)</span>
                                </label>
                                <input id="catatan-{{ $i->detail_id }}" type="text" name="catatan[{{ $i->detail_id }}]" maxlength="500"
                                    value="{{ old('catatan.' . $i->detail_id) }}"
                                    placeholder="Contoh: sampul sobek"
                                    class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100">
                            </div>
                        </div>

                        <p x-show="has({{ $i->detail_id }}) && kondisiDari({{ $i->detail_id }}) === 'rusak'" x-cloak
                           class="mt-2 text-xs text-amber-700">
                            Buku rusak tidak akan bisa dipinjam lagi sampai kondisinya diperbaiki di menu Eksemplar.
                        </p>
                    </div>
                </div>
            </li>
            @endforeach
        </ul>

        <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-slate-50/60">
            <a href="{{ route('peminjaman.index') }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</a>
            <button type="submit" :disabled="sel.length === 0"
                class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] disabled:opacity-50 disabled:cursor-not-allowed px-5 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus:ring-4 focus:ring-blue-900/20">
                Proses pengembalian
            </button>
        </div>
    </form>
</div>
@endsection