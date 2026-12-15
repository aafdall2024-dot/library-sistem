@extends('layouts.app')

@section('title', 'Proses Pengembalian')

@section('content')

@php
    // Variabel dari PeminjamanController@formKembali:
    // $peminjaman, $items (detail_id, eksemplar_id, kode_barcode, judul), $tarif, $dendaRusak
    $fmt = function ($t) {
        try {
            return $t ? \Carbon\Carbon::parse($t)->locale('id')->translatedFormat('j M Y') : '-';
        } catch (\Throwable $e) {
            return '-';
        }
    };

    // Hitungan sama persis dengan controller
    $hariTelat = 0;
    try {
        $due = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
        $hariTelat = max(0, (int) floor($due->diffInDays(now()->startOfDay(), false)));
    } catch (\Throwable $e) {
        $hariTelat = 0;
    }

    $semuaId   = $items->pluck('detail_id')->map(fn ($v) => (string) $v)->values();
    $awalPilih = old('detail_id') ? collect(old('detail_id'))->map(fn ($v) => (string) $v)->values() : $semuaId;
    $kondisiLama = (array) old('kondisi', []);
    $awalRusak = collect($kondisiLama)->filter(fn ($v) => $v === 'rusak')->keys()->map(fn ($k) => (string) $k)->values();

    $ikonBuku = 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253';

    $card  = 'rounded-2xl border border-neutral-200 bg-white';
    $label = 'text-xs font-medium text-neutral-500';
@endphp

<div class="mx-auto w-full max-w-6xl space-y-6 pb-12"
     x-data="{
        semua: @js($semuaId),
        terpilih: @js($awalPilih),
        rusak: @js($awalRusak),
        hari: {{ $hariTelat }},
        tarif: {{ (int) $tarif }},
        dendaRusak: {{ (int) $dendaRusak }},
        get jumlah() { return this.terpilih.length },
        get dendaTelat() { return this.hari * this.tarif * this.jumlah },
        get jumlahRusak() { return this.rusak.filter(id => this.terpilih.includes(id)).length },
        get dendaKerusakan() { return this.jumlahRusak * this.dendaRusak },
        get total() { return this.dendaTelat + this.dendaKerusakan },
        rp(n) { return 'Rp' + Number(n).toLocaleString('id-ID') }
     }">

    {{-- ============ JUDUL ============ --}}
    <div>
        <a href="{{ url('/admin/pengembalian') }}" class="inline-flex items-center gap-1.5 text-sm text-neutral-500 transition hover:text-neutral-900">
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            Kembali ke daftar
        </a>
        <h1 class="mt-3 text-2xl font-bold tracking-tight text-neutral-900">Proses Pengembalian</h1>
        <p class="mt-1 text-sm text-neutral-500">Pilih buku yang diterima hari ini. Pengembalian boleh sebagian.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="rounded-xl border border-neutral-300 bg-neutral-50 px-4 py-3 text-sm text-neutral-800">
            <p class="font-semibold">Pengembalian belum bisa diproses</p>
            <ul class="mt-1 list-inside list-disc text-neutral-600">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ url()->current() }}" class="grid gap-6 lg:grid-cols-5">
        @csrf

        {{-- ============ KIRI: DETAIL + DAFTAR BUKU ============ --}}
        <div class="space-y-6 lg:col-span-3">

            <section class="{{ $card }} p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="{{ $label }}">Kode peminjaman</p>
                        <p class="mt-1 font-mono text-sm font-semibold text-neutral-900">{{ $peminjaman->kode_transaksi }}</p>
                    </div>
                    @if ($hariTelat > 0)
                        <span class="rounded-full bg-neutral-900 px-3 py-1 text-xs font-semibold text-white">Terlambat {{ $hariTelat }} hari</span>
                    @else
                        <span class="rounded-full border border-neutral-200 bg-neutral-100 px-3 py-1 text-xs font-semibold text-neutral-700">Tepat waktu</span>
                    @endif
                </div>

                <dl class="mt-6 grid grid-cols-2 gap-x-6 gap-y-5 border-t border-neutral-100 pt-6 text-sm">
                    <div>
                        <dt class="{{ $label }}">Anggota</dt>
                        <dd class="mt-1 font-semibold text-neutral-900">{{ $peminjaman->nama_anggota ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Nomor kartu</dt>
                        <dd class="mt-1 font-semibold text-neutral-900">{{ $peminjaman->nomor_kartu_anggota ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Tanggal pinjam</dt>
                        <dd class="mt-1 text-neutral-800">{{ $fmt($peminjaman->tanggal_pinjam) }}</dd>
                    </div>
                    <div>
                        <dt class="{{ $label }}">Jatuh tempo</dt>
                        <dd class="mt-1 text-neutral-800">{{ $fmt($peminjaman->tanggal_jatuh_tempo) }}</dd>
                    </div>
                </dl>
            </section>

            <section class="{{ $card }}">
                <div class="flex items-center justify-between px-6 pt-5">
                    <div>
                        <h2 class="text-base font-semibold text-neutral-900">Buku yang dikembalikan</h2>
                        <p class="mt-0.5 text-sm text-neutral-500"><span x-text="jumlah"></span> dari {{ $items->count() }} buku dipilih</p>
                    </div>
                    <button type="button" class="text-sm font-medium text-neutral-700 underline-offset-2 hover:text-neutral-900 hover:underline"
                            @click="terpilih = terpilih.length === semua.length ? [] : [...semua]"
                            x-text="terpilih.length === semua.length ? 'Kosongkan' : 'Pilih semua'"></button>
                </div>

                <ul class="space-y-3 p-6 pt-4">
                    @foreach ($items as $item)
                        @php $id = (string) $item->detail_id; @endphp
                        <li class="rounded-xl border border-neutral-200 p-4 transition"
                            :class="terpilih.includes('{{ $id }}') ? 'border-neutral-400 bg-neutral-50' : 'opacity-60'">
                            <div class="flex items-start gap-3">
                                <input type="checkbox" name="detail_id[]" value="{{ $id }}" x-model="terpilih"
                                       id="buku-{{ $id }}"
                                       class="mt-1 h-4 w-4 rounded border-neutral-300 text-neutral-900 focus:ring-neutral-900/20">

                                <label for="buku-{{ $id }}" class="flex min-w-0 flex-1 cursor-pointer items-center gap-3">
                                    <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-neutral-100 text-neutral-500">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="{{ $ikonBuku }}"/></svg>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block truncate text-sm font-semibold text-neutral-900">{{ $item->judul }}</span>
                                        <span class="mt-0.5 block font-mono text-xs text-neutral-500">{{ $item->kode_barcode }}</span>
                                    </span>
                                </label>

                                {{-- Kondisi buku --}}
                                <div class="flex shrink-0 rounded-lg border border-neutral-200 bg-white p-0.5 text-xs font-medium">
                                    <label class="cursor-pointer">
                                        <input type="radio" name="kondisi[{{ $id }}]" value="baik" class="peer sr-only"
                                               @checked(($kondisiLama[$id] ?? 'baik') !== 'rusak')
                                               @change="rusak = rusak.filter(x => x !== '{{ $id }}')">
                                        <span class="block rounded-md px-3 py-1.5 text-neutral-500 peer-checked:bg-neutral-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-neutral-900/30">Baik</span>
                                    </label>
                                    <label class="cursor-pointer">
                                        <input type="radio" name="kondisi[{{ $id }}]" value="rusak" class="peer sr-only"
                                               @checked(($kondisiLama[$id] ?? 'baik') === 'rusak')
                                               @change="rusak.includes('{{ $id }}') || rusak.push('{{ $id }}')">
                                        <span class="block rounded-md px-3 py-1.5 text-neutral-500 peer-checked:bg-neutral-900 peer-checked:text-white peer-focus-visible:ring-2 peer-focus-visible:ring-neutral-900/30">Rusak</span>
                                    </label>
                                </div>
                            </div>

                            <input type="text" name="catatan[{{ $id }}]" value="{{ old('catatan.' . $id) }}" maxlength="500"
                                   placeholder="Catatan kondisi (opsional)"
                                   class="mt-3 w-full rounded-lg border border-neutral-200 bg-white px-3 py-2 text-sm text-neutral-900 placeholder:text-neutral-400 focus:border-neutral-900 focus:outline-none focus:ring-2 focus:ring-neutral-900/10">
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>

        {{-- ============ KANAN: RINGKASAN DENDA ============ --}}
        <aside class="lg:col-span-2">
            <div class="{{ $card }} p-6 lg:sticky lg:top-24">
                <h2 class="text-base font-semibold text-neutral-900">Ringkasan</h2>

                <dl class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between">
                        <dt class="text-neutral-500">Tanggal kembali</dt>
                        <dd class="font-medium text-neutral-900">{{ now()->locale('id')->translatedFormat('j M Y') }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-neutral-500">Keterlambatan</dt>
                        <dd class="font-medium text-neutral-900">{{ $hariTelat > 0 ? $hariTelat . ' hari' : 'Tidak ada' }}</dd>
                    </div>
                    <div class="flex items-center justify-between">
                        <dt class="text-neutral-500">Buku dikembalikan</dt>
                        <dd class="font-medium text-neutral-900"><span x-text="jumlah"></span> buku</dd>
                    </div>
                </dl>

                <div class="mt-5 rounded-xl bg-neutral-50 p-4 text-sm">
                    <p class="{{ $label }}">Rincian denda</p>

                    <div class="mt-3 space-y-2">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <p class="text-neutral-800">Denda keterlambatan</p>
                                <p class="mt-0.5 text-xs text-neutral-500">
                                    <span x-text="hari"></span> hari × <span x-text="rp(tarif)"></span> × <span x-text="jumlah"></span> buku
                                </p>
                            </div>
                            <p class="font-semibold text-neutral-900" x-text="rp(dendaTelat)"></p>
                        </div>

                        @if ((int) $dendaRusak > 0)
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <p class="text-neutral-800">Denda buku rusak</p>
                                    <p class="mt-0.5 text-xs text-neutral-500"><span x-text="jumlahRusak"></span> buku × <span x-text="rp(dendaRusak)"></span></p>
                                </div>
                                <p class="font-semibold text-neutral-900" x-text="rp(dendaKerusakan)"></p>
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 flex items-center justify-between border-t border-neutral-200 pt-3">
                        <p class="font-semibold text-neutral-900">Total denda</p>
                        <p class="text-lg font-bold text-neutral-900" x-text="rp(total)"></p>
                    </div>
                </div>

                <p class="mt-3 text-xs leading-relaxed text-neutral-500">Jumlah ini perkiraan. Denda resmi dihitung dan dicatat saat pengembalian disimpan.</p>

                <div class="mt-6 flex gap-3">
                    <a href="{{ url('/admin/pengembalian') }}" class="flex-1 rounded-xl border border-neutral-300 px-4 py-2.5 text-center text-sm font-medium text-neutral-700 transition hover:bg-neutral-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-neutral-900/20">Batal</a>
                    <button type="submit" :disabled="jumlah === 0"
                            class="flex-1 rounded-xl bg-neutral-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-800 focus:outline-none focus-visible:ring-2 focus-visible:ring-neutral-900/40 focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-40">Konfirmasi</button>
                </div>
            </div>
        </aside>
    </form>
</div>
@endsection