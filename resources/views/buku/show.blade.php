@extends('layouts.app')

@section('title', $buku->judul . ' — Library Sistem')

@section('content')
<style>[x-cloak] { display: none !important; }</style>

@php
    // Validasi gagal: modal dibuka lagi dengan mode & isian terakhir
    $gagal = $errors->any() && old('_mode');
    $formAwal = [
        'id'           => (string) old('_id', ''),
        'rak_id'       => (string) old('rak_id', ''),
        'kode_barcode' => (string) old('kode_barcode', ''),
        'jumlah'       => (string) old('jumlah', '1'),
        'kondisi'      => (string) old('kondisi', 'baik'),
        'status'       => (string) old('status', 'tersedia'),
    ];
@endphp

<div class="max-w-7xl w-full mx-auto pb-12 space-y-6"
    x-data="{
        open: @js((bool) $gagal),
        showErr: @js((bool) $gagal),
        mode: @js(old('_mode', 'add')),
        base: @js(url('/admin/eksemplar')),
        f: @js($formAwal),
        isbn: @js(trim((string) $buku->isbn)),
        huruf: @js(strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', \Illuminate\Support\Str::ascii($buku->judul)), 0, 3)) ?: 'BKU'),
        kodeAda: @js($eksemplarList->pluck('kode_barcode')->values()),
        openAdd() { this.mode = 'add'; this.showErr = false; this.f = { id: '', rak_id: '', kode_barcode: '', jumlah: '1', kondisi: 'baik', status: 'tersedia' }; this.open = true; },
        openEdit(d) { this.mode = 'edit'; this.showErr = false; this.f = { ...d }; this.open = true; },
        get action() { return this.mode === 'add' ? this.base : this.base + '/' + this.f.id; },
        // Perkiraan kode yang akan dibuat (kode pasti ditentukan saat disimpan)
        get contohKode() {
            let awalan = this.isbn;
            if (!awalan) {
                const cocok = this.kodeAda.map(k => String(k).match(/^(?:[A-Z0-9]{1,3}-)?([1-9]{6})-(?:[A-Z0-9]{1,3}-)?\d+$/)).find(Boolean);
                if (!cocok) return this.huruf + '-(angka acak 1-9)-01, -02, dan seterusnya';
                awalan = cocok[1];
            }
            const nomor = this.kodeAda.map(k => String(k))
                .map(k => k.startsWith(awalan + '-') ? k : k.replace(/^[A-Z0-9]{1,3}-/, ''))
                .filter(k => k.startsWith(awalan + '-'))
                .map(k => k.slice(awalan.length + 1).replace(/^[A-Z0-9]{1,3}-/, ''))
                .filter(s => /^\d+$/.test(s))
                .map(Number);
            const mulai = Math.max(0, ...nomor) + 1;
            const jumlah = Math.min(100, Math.max(1, parseInt(this.f.jumlah) || 1));
            const kode = n => this.huruf + '-' + awalan + '-' + String(n).padStart(2, '0');
            return jumlah === 1 ? kode(mulai) : kode(mulai) + ' sampai ' + kode(mulai + jumlah - 1);
        }
    }"
    @keydown.escape.window="open = false">

    <a href="{{ url('/admin/buku') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-[#0a2a63]">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        Kembali ke Data Buku
    </a>

    @if(session('success'))
    <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">{{ session('error') }}</div>
    @endif

    {{-- ===== Detail buku ===== --}}
    <section class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8">
        <div class="grid md:grid-cols-[14rem_1fr] gap-8">
            <div class="w-full max-w-[14rem] aspect-[3/4] rounded-xl overflow-hidden bg-blue-50 border border-slate-200 grid place-items-center relative">
                <span class="font-bold text-5xl text-[#0a2a63]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($buku->judul, 0, 1)) }}</span>
                @if(!empty($buku->cover))
                <img src="{{ asset($buku->cover) }}" alt="Cover {{ $buku->judul }}" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                @endif
            </div>

            <div class="min-w-0">
                <h1 class="text-2xl font-bold text-slate-900">{{ $buku->judul }}</h1>

                <dl class="mt-5 grid grid-cols-[8rem_1fr] gap-y-3 text-sm">
                    <dt class="text-slate-500">Penulis</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_penulis ?: '-' }}</dd>

                    <dt class="text-slate-500">Penerbit</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_penerbit ?: '-' }}</dd>

                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_kategori ?: '-' }}</dd>

                    <dt class="text-slate-500">Tahun terbit</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->tahun_terbit ?: '-' }}</dd>

                    <dt class="text-slate-500">ISBN</dt>
                    <dd class="font-medium text-slate-900 tabular-nums">: {{ $buku->isbn ?: '-' }}</dd>
                </dl>

                @if(!empty($buku->deskripsi))
                <p class="mt-5 text-sm text-slate-600 leading-relaxed max-w-prose">{{ $buku->deskripsi }}</p>
                @endif
            </div>
        </div>
    </section>

    {{-- ===== Tabel eksemplar ===== --}}
    <section class="bg-white rounded-2xl border border-slate-200 overflow-hidden">
        <div class="flex items-center justify-between gap-4 px-6 py-4 border-b border-slate-200">
            <div>
                <h2 class="font-bold text-lg text-slate-900">Eksemplar buku</h2>
                <p class="text-sm text-slate-500">{{ $eksemplarList->count() }} eksemplar terdaftar untuk buku ini.</p>
            </div>
            <button type="button" @click="openAdd()" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-4 py-2.5 rounded-xl text-sm transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Tambah eksemplar
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-medium text-slate-500">
                        <th class="py-3 px-6">No</th>
                        <th class="py-3 px-6">Kode eksemplar</th>
                        <th class="py-3 px-6">Kondisi</th>
                        <th class="py-3 px-6">Status</th>
                        <th class="py-3 px-6">Lokasi</th>
                        <th class="py-3 px-6 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                {{-- Diurutkan berdasarkan nomor urut di akhir kode --}}
                @forelse($eksemplarList->sortBy(fn($x) => (int) \Illuminate\Support\Str::afterLast($x->kode_barcode, '-'))->values() as $e)
                    @php
                        $kondisiCls = $e->kondisi == 'baik' ? 'bg-emerald-50 text-emerald-700' : ($e->kondisi == 'rusak' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700');
                        $statusCls  = $e->status == 'tersedia' ? 'bg-indigo-50 text-indigo-700' : ($e->status == 'dipinjam' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700');
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-6 text-slate-500 tabular-nums">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-6 font-mono font-semibold text-slate-800">{{ $e->kode_barcode }}</td>
                        <td class="py-3.5 px-6"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $kondisiCls }}">{{ ucfirst($e->kondisi) }}</span></td>
                        <td class="py-3.5 px-6"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusCls }}">{{ ucfirst($e->status) }}</span></td>
                        <td class="py-3.5 px-6 text-slate-700">{{ $e->nama_rak ?? '-' }}</td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center justify-end gap-4">
                                <button type="button"
                                    @click="openEdit(@js(['id' => (string) $e->id, 'rak_id' => (string) $e->rak_id, 'kode_barcode' => (string) $e->kode_barcode, 'kondisi' => $e->kondisi, 'status' => $e->status]))"
                                    class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">Edit</button>

                                <form action="{{ url('/admin/eksemplar/' . $e->id) }}" method="POST" data-confirm-delete="{{ $e->kode_barcode }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-rose-600 hover:underline underline-offset-4">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-12 text-center">
                            <p class="font-semibold text-slate-900">Belum ada eksemplar</p>
                            <p class="mt-1 text-sm text-slate-500">Klik “Tambah eksemplar” untuk mendaftarkan fisik buku ini.</p>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- ===== Modal tambah / edit eksemplar ===== --}}
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="open = false"></div>
        <div class="relative w-full max-w-md max-h-[92vh] overflow-y-auto bg-white rounded-2xl shadow-2xl p-6">
            <form :action="action" method="POST" novalidate>
                @csrf
                <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>
                <input type="hidden" name="_mode" :value="mode">
                <input type="hidden" name="_id" :value="f.id">
                <input type="hidden" name="buku_id" value="{{ $buku->id }}">

                <h3 class="text-lg font-bold text-slate-900" x-text="mode === 'add' ? 'Tambah eksemplar' : 'Ubah eksemplar'"></h3>
                <p class="text-sm text-slate-500 mb-4">{{ $buku->judul }}</p>
                <p class="mb-3 text-xs text-slate-500"><span class="text-rose-600">*</span> Wajib diisi</p>
                @error('buku_id') <p x-show="showErr" class="mb-3 text-xs text-rose-600">{{ $message }}</p> @enderror

                <div class="space-y-3">
                    {{-- Tambah: jumlah unit + kode otomatis --}}
                    <template x-if="mode === 'add'">
                        <div class="space-y-3">
                            <div>
                                <label for="e-jumlah" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah unit <span class="text-rose-600">*</span></label>
                                <input id="e-jumlah" type="number" name="jumlah" min="1" max="100" x-model="f.jumlah"
                                    class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                                @error('jumlah') <p x-show="showErr" class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                            </div>
                            <div class="rounded-lg bg-slate-50 border border-slate-200 px-3.5 py-2.5">
                                <p class="text-xs text-slate-500">Kode eksemplar dibuat otomatis</p>
                                <p class="mt-0.5 text-sm font-mono font-semibold text-slate-800 break-all" x-text="contohKode"></p>
                            </div>
                        </div>
                    </template>

                    {{-- Edit: kode masih bisa diperbaiki --}}
                    <template x-if="mode === 'edit'">
                        <div>
                            <label for="e-barcode" class="block text-sm font-medium text-slate-700 mb-1.5">Kode eksemplar <span class="text-rose-600">*</span></label>
                            <input id="e-barcode" type="text" name="kode_barcode" x-model="f.kode_barcode"
                                class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                            @error('kode_barcode') <p x-show="showErr" class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </template>

                    <div>
                        <label for="e-rak" class="block text-sm font-medium text-slate-700 mb-1.5">Rak buku <span class="text-rose-600">*</span></label>
                        <select id="e-rak" name="rak_id" x-model="f.rak_id"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                            <option value="">Pilih rak</option>
                            @foreach($rakList as $r)
                            <option value="{{ $r->id }}">{{ $r->kode_rak }} - {{ $r->nama_rak }}</option>
                            @endforeach
                        </select>
                        @error('rak_id') <p x-show="showErr" class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="e-kondisi" class="block text-sm font-medium text-slate-700 mb-1.5">Kondisi <span class="text-rose-600">*</span></label>
                            <select id="e-kondisi" name="kondisi" x-model="f.kondisi"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                                <option value="hilang">Hilang</option>
                            </select>
                            @error('kondisi') <p x-show="showErr" class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="e-status" class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-rose-600">*</span></label>
                            <select id="e-status" name="status" x-model="f.status"
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                                <option value="tersedia">Tersedia</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="diproses">Diproses</option>
                            </select>
                            @error('status') <p x-show="showErr" class="mt-1 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] px-5 py-2.5 text-sm font-semibold text-white"
                        x-text="mode === 'add' ? 'Simpan eksemplar' : 'Simpan perubahan'"></button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection