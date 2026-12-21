@extends('layouts.app')

@section('title', 'Peminjaman Buku — Library Sistem')

@section('content')
<style>[x-cloak]{display:none !important;}</style>

<div class="max-w-7xl w-full mx-auto pb-12 space-y-6"
    x-data="{
        open: {{ $errors->any() ? 'true' : 'false' }},
        cari: '',
        anggota: @js($anggotaList),
        anggotaId: @js((string) old('anggota_id', '')),
        items: @js($eksemplarTersedia),
        selected: @js(array_values(array_map('strval', (array) old('eksemplar_id', [])))),
        get max() {
            const a = this.anggota.find(x => String(x.id) === this.anggotaId);
            return a ? a.sisa : 0;
        },
        get info() {
            if (!this.anggotaId) return this.selected.length + ' dipilih, pilih anggota';
            if (this.max === 0) return 'Kuota pinjam anggota ini sudah penuh';
            return this.selected.length + ' dari ' + this.max + ' dipilih';
        },
        get filtered() {
            const k = this.cari.toLowerCase();
            return this.items.filter(i => !k || (i.judul + ' ' + i.kode_barcode).toLowerCase().includes(k));
        },
        get dipilih() {
            return this.items.filter(i => this.selected.includes(String(i.id)));
        },
        get bisaSimpan() {
            return this.anggotaId !== '' && this.selected.length > 0 && this.selected.length <= this.max;
        },
        full() { return this.anggotaId !== '' && this.selected.length >= this.max; },
        hapus(id) { this.selected = this.selected.filter(x => x !== String(id)); }
    }"
    x-init="$watch('anggotaId', () => { if (anggotaId) selected = selected.slice(0, max) })"
    @keydown.escape.window="open = false"
    x-effect="document.body.classList.toggle('overflow-hidden', open)">

    <!-- Header -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Peminjaman Buku</h3>
            <p class="text-sm text-slate-500">Catat peminjaman baru dan pantau transaksi yang sedang berjalan.</p>
        </div>
        <button type="button" @click="open = true"
            class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-600/25 transition-all transform hover:-translate-y-0.5 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Catat Peminjaman
        </button>
    </div>

    @if(session('success'))
    <div role="status" class="flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if($errors->any())
    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Peminjaman belum tersimpan</p>
        <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-600">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <!-- Tabel -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">
        <form method="GET" class="px-5 py-4 border-b border-slate-200 flex flex-col sm:flex-row gap-3 sm:items-center">
            <div class="relative flex-1 max-w-sm">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" /></svg>
                <input type="search" name="q" value="{{ $q }}" placeholder="Cari kode, nama, atau nomor kartu anggota" aria-label="Cari peminjaman"
                    class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
            </div>
            <select name="status" aria-label="Filter status" onchange="this.form.submit()"
                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                <option value="">Semua status</option>
                <option value="Aktif" @selected($status === 'Aktif')>Aktif</option>
                <option value="Terlambat" @selected($status === 'Terlambat')>Terlambat</option>
                <option value="Selesai" @selected($status === 'Selesai')>Selesai</option>
            </select>
            <button type="submit" class="rounded-lg bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-800 transition">Cari</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-medium text-slate-500">
                        <th scope="col" class="py-3 px-5">Transaksi</th>
                        <th scope="col" class="py-3 px-5">Anggota</th>
                        <th scope="col" class="py-3 px-5">Buku</th>
                        <th scope="col" class="py-3 px-5">Pinjam</th>
                        <th scope="col" class="py-3 px-5">Jatuh tempo</th>
                        <th scope="col" class="py-3 px-5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                @forelse($peminjamanList as $p)
                    @php
                        $terlambat = $p->status === 'Aktif' && \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->lt(today());
                        $hariTelat = $terlambat ? (int) \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->diffInDays(today()) : 0;
                    @endphp
                    <tr class="hover:bg-slate-50/70 transition-colors align-top">
                        <td class="py-3.5 px-5 font-mono text-xs font-semibold text-indigo-700">{{ $p->kode_transaksi }}</td>
                        <td class="py-3.5 px-5">
                            <p class="font-semibold text-slate-900">{{ $p->nama_anggota }}</p>
                            <p class="text-xs text-slate-500 mt-0.5">{{ $p->nomor_kartu_anggota }}</p>
                        </td>
                        <td class="py-3.5 px-5">
                            <p class="text-xs font-semibold text-slate-500 mb-1">{{ count($detail[$p->id] ?? []) }} buku</p>
                            <ul class="space-y-1">
                                @foreach($detail[$p->id] ?? [] as $d)
                                <li class="flex items-center gap-2">
                                    <span class="text-slate-800">{{ $d->judul }}</span>
                                    <span class="font-mono text-[11px] bg-slate-100 text-slate-600 px-1.5 py-0.5 rounded">{{ $d->kode_barcode }}</span>
                                    @if($d->status === 'Dikembalikan')
                                    <span class="text-[11px] text-emerald-700">dikembalikan</span>
                                    @endif
                                </li>
                                @endforeach
                            </ul>
                        </td>
                        <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->locale('id')->translatedFormat('d M Y') }}</td>
                        <td class="py-3.5 px-5">
                            @if($p->status === 'Selesai')
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700">Selesai</span>
                            @elseif($terlambat)
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-rose-50 text-rose-700">Terlambat {{ $hariTelat }} hari</span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700">Aktif</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-14 text-center">
                            <p class="font-semibold text-slate-900">{{ $q || $status ? 'Transaksi tidak ditemukan' : 'Belum ada peminjaman' }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $q || $status ? 'Coba kata kunci atau filter lain.' : 'Klik “Catat Peminjaman” untuk transaksi pertama.' }}</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        @if($peminjamanList->hasPages())
        <div class="flex items-center justify-between gap-4 px-5 py-4 border-t border-slate-200 text-sm text-slate-500">
            <span>Halaman {{ $peminjamanList->currentPage() }} dari {{ $peminjamanList->lastPage() }}</span>
            <div class="flex gap-2">
                @if($peminjamanList->onFirstPage())
                    <span class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-400 font-semibold">Sebelumnya</span>
                @else
                    <a href="{{ $peminjamanList->previousPageUrl() }}" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold">Sebelumnya</a>
                @endif
                @if($peminjamanList->hasMorePages())
                    <a href="{{ $peminjamanList->nextPageUrl() }}" class="px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold">Berikutnya</a>
                @else
                    <span class="px-3.5 py-2 rounded-lg bg-slate-100 text-slate-400 font-semibold">Berikutnya</span>
                @endif
            </div>
        </div>
        @endif
    </section>

    <!-- Modal: catat peminjaman -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="pjm-title">
        <div x-show="open" x-transition.opacity.duration.200ms class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open = false"></div>

        <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-2xl max-h-[92vh] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">

            <form method="POST" action="{{ route('peminjaman.store') }}" class="flex flex-col min-h-0 max-h-[92vh]">
                @csrf

                {{-- Semua buku terpilih dikirim dari sini, termasuk yang tersembunyi oleh pencarian --}}
                <template x-for="id in selected" :key="id">
                    <input type="hidden" name="eksemplar_id[]" :value="id">
                </template>

                <div class="flex items-start justify-between gap-4 px-6 sm:px-8 py-5 border-b border-slate-200 shrink-0">
                    <div>
                        <h2 id="pjm-title" class="font-bold text-2xl text-slate-900 tracking-tight">Catat peminjaman</h2>
                        <p class="mt-1 text-sm text-slate-500">Satu transaksi bisa berisi beberapa buku.</p>
                    </div>
                    <button type="button" @click="open = false" aria-label="Tutup" class="-mr-2 w-9 h-9 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                    </button>
                </div>

                <div class="flex-1 min-h-0 overflow-y-auto px-6 sm:px-8 py-6 space-y-6">
                    <div class="grid sm:grid-cols-[1fr_9rem] gap-4">
                        <div>
                            <label for="p-anggota" class="block text-sm font-medium text-slate-700 mb-1.5">Anggota</label>
                            <select id="p-anggota" name="anggota_id" required x-model="anggotaId"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                <option value="">Pilih anggota</option>
                                @foreach($anggotaList as $a)
                                <option value="{{ $a->id }}">{{ $a->nama }} ({{ $a->kartu }}) · sisa {{ $a->sisa }} buku</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="p-lama" class="block text-sm font-medium text-slate-700 mb-1.5">Lama pinjam (hari)</label>
                            <input id="p-lama" type="number" name="lama_hari" min="1" max="30" required value="{{ old('lama_hari', $lamaDefault) }}"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                        </div>
                    </div>

                    <fieldset>
                        <legend class="flex items-baseline justify-between w-full text-sm font-bold text-slate-900 mb-2">
                            <span>Pilih buku</span>
                            <span class="text-xs font-medium text-slate-500" x-text="info"></span>
                        </legend>

                        <div x-show="selected.length > 0" class="flex flex-wrap gap-2 mb-3">
                            <template x-for="b in dipilih" :key="b.id">
                                <button type="button" @click="hapus(b.id)" title="Hapus dari pilihan"
                                    class="rounded-full bg-indigo-50 text-indigo-700 px-3 py-1 text-xs font-semibold hover:bg-indigo-100">
                                    <span x-text="b.judul + ' (' + b.kode_barcode + ')'"></span> &times;
                                </button>
                            </template>
                        </div>

                        <input type="search" x-model="cari" @keydown.enter.prevent placeholder="Cari judul atau barcode" aria-label="Cari eksemplar"
                            class="w-full mb-3 rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">

                        <div class="max-h-64 overflow-y-auto rounded-lg border border-slate-200 divide-y divide-slate-100">
                            <template x-for="i in filtered" :key="i.id">
                                <label class="flex items-center gap-3 px-4 py-3 cursor-pointer hover:bg-slate-50"
                                    :class="(!selected.includes(String(i.id)) && full()) ? 'opacity-50 cursor-not-allowed' : ''">
                                    <input type="checkbox" :value="String(i.id)" x-model="selected"
                                        :disabled="!selected.includes(String(i.id)) && full()"
                                        class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                    <span class="flex-1 min-w-0 truncate text-sm font-medium text-slate-900" x-text="i.judul"></span>
                                    <span class="font-mono text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded" x-text="i.kode_barcode"></span>
                                </label>
                            </template>
                            <p x-show="filtered.length === 0" class="px-4 py-8 text-center text-sm text-slate-500">
                                Tidak ada eksemplar tersedia yang cocok.
                            </p>
                        </div>
                    </fieldset>
                </div>

                <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 border-t border-slate-200 bg-white shrink-0">
                    <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" :disabled="!bisaSimpan"
                        class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] disabled:opacity-50 disabled:cursor-not-allowed px-5 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus:ring-4 focus:ring-blue-900/20">
                        Simpan peminjaman
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection