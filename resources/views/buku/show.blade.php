@extends('layouts.app')

@section('title', $buku->judul . ' — Library Sistem')

@section('content')
<div class="max-w-7xl w-full mx-auto pb-12 space-y-6"
    x-data="{
        open: false,
        mode: 'add',
        base: @js(url('/admin/eksemplar')),
        f: { id: '', rak_id: '', kode_barcode: '', kondisi: 'baik', status: 'tersedia' },
        delOpen: false,
        delId: '',
        delNama: '',
        openAdd() { this.mode = 'add'; this.f = { id: '', rak_id: '', kode_barcode: '', kondisi: 'baik', status: 'tersedia' }; this.open = true; },
        openEdit(d) { this.mode = 'edit'; this.f = { ...d }; this.open = true; },
        openDel(id, nama) { this.delId = id; this.delNama = nama; this.delOpen = true; },
        get action() { return this.mode === 'add' ? this.base : this.base + '/' + this.f.id; }
    }"
    @keydown.escape.window="open = false; delOpen = false"
    x-init="@if($errors->any()) open = true; @endif">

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
    @if($errors->any())
    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <ul class="list-disc list-inside">@foreach($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
    </div>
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
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_penulis ?? '-' }}</dd>

                    <dt class="text-slate-500">Penerbit</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_penerbit ?? '-' }}</dd>

                    <dt class="text-slate-500">Kategori</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->nama_kategori ?? '-' }}</dd>

                    <dt class="text-slate-500">Tahun terbit</dt>
                    <dd class="font-medium text-slate-900">: {{ $buku->tahun_terbit }}</dd>

                    <dt class="text-slate-500">ISBN</dt>
                    <dd class="font-medium text-slate-900 tabular-nums">: {{ $buku->isbn }}</dd>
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
                @forelse($eksemplarList as $e)
                    @php
                        $kondisiCls = $e->kondisi == 'baik' ? 'bg-emerald-50 text-emerald-700' : ($e->kondisi == 'rusak' ? 'bg-amber-50 text-amber-700' : 'bg-rose-50 text-rose-700');
                        $statusCls  = $e->status == 'tersedia' ? 'bg-indigo-50 text-indigo-700' : ($e->status == 'dipinjam' ? 'bg-blue-50 text-blue-700' : 'bg-purple-50 text-purple-700');
                    @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3.5 px-6 text-slate-500 tabular-nums">{{ $loop->iteration }}</td>
                        <td class="py-3.5 px-6 font-mono font-semibold text-slate-800">{{ $e->kode_barcode }}</td>
                        <td class="py-3.5 px-6"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $kondisiCls }}">{{ ucfirst($e->kondisi) }}</span></td>
                        <td class="py-3.5 px-6"><span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $statusCls }}">{{ ucfirst($e->status) }}</span></td>
                        <td class="py-3.5 px-6 text-slate-700">{{ $e->nama_rak }}</td>
                        <td class="py-3.5 px-6">
                            <div class="flex items-center justify-end gap-4">
                                <button type="button"
                                    @click="openEdit(@js(['id' => (string) $e->id, 'rak_id' => (string) $e->rak_id, 'kode_barcode' => (string) $e->kode_barcode, 'kondisi' => $e->kondisi, 'status' => $e->status]))"
                                    class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">Edit</button>
                                <button type="button" @click="openDel('{{ $e->id }}', @js($e->kode_barcode))"
                                    class="text-sm font-semibold text-rose-600 hover:underline underline-offset-4">Hapus</button>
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
        <div class="relative w-full max-w-md bg-white rounded-2xl shadow-2xl p-6">
            <form :action="action" method="POST">
                @csrf
                <template x-if="mode === 'edit'"><input type="hidden" name="_method" value="PUT"></template>
                <input type="hidden" name="buku_id" value="{{ $buku->id }}">
                <input type="hidden" name="redirect_buku" value="{{ $buku->id }}">

                <h3 class="text-lg font-bold text-slate-900" x-text="mode === 'add' ? 'Tambah eksemplar' : 'Ubah eksemplar'"></h3>
                <p class="text-sm text-slate-500 mb-4">{{ $buku->judul }}</p>

                <div class="space-y-3">
                    <div>
                        <label for="e-barcode" class="block text-sm font-medium text-slate-700 mb-1.5">Kode eksemplar</label>
                        <input id="e-barcode" type="text" name="kode_barcode" x-model="f.kode_barcode" maxlength="50" required placeholder="EKS-0001"
                            class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                    </div>
                    <div>
                        <label for="e-rak" class="block text-sm font-medium text-slate-700 mb-1.5">Rak buku</label>
                        <select id="e-rak" name="rak_id" x-model="f.rak_id" required
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                            <option value="">Pilih rak</option>
                            @foreach($rakList as $r)
                            <option value="{{ $r->id }}">{{ $r->kode_rak }} - {{ $r->nama_rak }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="e-kondisi" class="block text-sm font-medium text-slate-700 mb-1.5">Kondisi</label>
                            <select id="e-kondisi" name="kondisi" x-model="f.kondisi" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                                <option value="baik">Baik</option>
                                <option value="rusak">Rusak</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        <div>
                            <label for="e-status" class="block text-sm font-medium text-slate-700 mb-1.5">Status</label>
                            <select id="e-status" name="status" x-model="f.status" required
                                class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10">
                                <option value="tersedia">Tersedia</option>
                                <option value="dipinjam">Dipinjam</option>
                                <option value="diproses">Diproses</option>
                            </select>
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

    {{-- ===== Modal hapus ===== --}}
    <div x-show="delOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="delOpen = false"></div>
        <div class="relative w-full max-w-sm bg-white rounded-2xl shadow-2xl p-6">
            <form :action="base + '/' + delId" method="POST">
                @csrf @method('DELETE')
                <input type="hidden" name="redirect_buku" value="{{ $buku->id }}">
                <h3 class="text-lg font-bold text-slate-900">Hapus eksemplar?</h3>
                <p class="mt-1 text-sm text-slate-500">Eksemplar <b x-text="delNama"></b> akan dihapus permanen.</p>
                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" @click="delOpen = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50">Batal</button>
                    <button type="submit" class="rounded-lg bg-rose-600 hover:bg-rose-700 px-5 py-2.5 text-sm font-semibold text-white">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection