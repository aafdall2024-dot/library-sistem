@extends('layouts.anggota')

@section('title', 'Katalog Buku')

@section('content')
<div class="space-y-6"
    x-data="{
        pinjam: null,
        pinjamUrl: @js(url('/anggota/pinjam')),
        q: '', kat: '', pub: '',
        shown: 0, total: 0,
        match(el) {
            const s = el.dataset.s || '';
            const okQ   = !this.q || s.includes(this.q.toLowerCase());
            const okPub = !this.pub || el.dataset.pub === this.pub;
            const okKat = !this.kat || (el.dataset.kat || '').split(',').includes(this.kat);
            return okQ && okPub && okKat;
        },
        count(el) {
            const items = [...el.querySelectorAll('article[data-s]')];
            this.total = items.length;
            this.shown = items.filter(i => i.style.display !== 'none').length;
        },
        resetFilter() { this.q = ''; this.kat = ''; this.pub = ''; }
    }">

    <!-- Header -->
    <div>
        <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Katalog Buku</h1>
        <p class="text-sm text-slate-500 mt-1">Cari buku yang kamu mau, lalu pinjam langsung.</p>
    </div>

    <!-- Pencarian & filter -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-4 flex flex-col lg:flex-row lg:items-center gap-3">
        <div class="relative flex-1 min-w-0">
            <label for="cari" class="sr-only">Cari buku</label>
            <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" /></svg>
            <input id="cari" type="search" x-model="q" placeholder="Cari judul, ISBN, atau penerbit"
                class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">
        </div>

        <div class="flex flex-col sm:flex-row gap-3">
            <select x-model="kat" aria-label="Filter kategori"
                class="sm:w-52 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">
                <option value="">Semua kategori</option>
                @foreach ($kategoriList ?? [] as $kt)
                    <option value="{{ $kt->id }}">{{ $kt->nama_kategori ?? $kt->nama }}</option>
                @endforeach
            </select>

            <select x-model="pub" aria-label="Filter penerbit"
                class="sm:w-52 rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-indigo-500 focus:ring-4 focus:ring-indigo-100 transition">
                <option value="">Semua penerbit</option>
                @foreach ($penerbitList ?? [] as $pb)
                    <option value="{{ $pb->id }}">{{ $pb->nama_penerbit }}</option>
                @endforeach
            </select>

            <button type="button" x-show="q || kat || pub" x-cloak @click="resetFilter()"
                class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">Reset</button>
        </div>
    </div>

    <p class="text-xs text-slate-500" x-show="total > 0" x-cloak>
        Menampilkan <span class="font-semibold text-slate-700" x-text="shown"></span>
        dari <span class="font-semibold text-slate-700" x-text="total"></span> buku
    </p>

    <!-- Grid buku -->
    @if (count($bukuList ?? []))
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4"
             x-effect="q; kat; pub; $nextTick(() => count($el))">
            @foreach ($bukuList as $buku)
                @include('partials.buku-card', ['buku' => $buku, 'filterable' => true])
            @endforeach
        </div>

        <div x-show="total > 0 && shown === 0" x-cloak class="rounded-2xl border border-dashed border-slate-300 bg-white py-14 text-center">
            <p class="font-bold text-slate-800">Buku tidak ditemukan</p>
            <p class="text-sm text-slate-400 mt-1">Coba kata kunci atau filter lain, atau klik Reset.</p>
        </div>
    @else
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white py-14 text-center">
            <p class="font-bold text-slate-800">Belum ada buku di katalog</p>
            <p class="text-sm text-slate-400 mt-1">Koleksi akan muncul di sini setelah ditambahkan admin.</p>
        </div>
    @endif

    @include('partials.pinjam-modal')
</div>
@endsection