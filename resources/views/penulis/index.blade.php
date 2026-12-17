@extends('layouts.app')

@section('title', 'Manajemen Penulis — Library Sistem')

@section('content')
@php
// Validasi gagal: tentukan modal mana yang harus dibuka lagi
$gagal = $errors->hasAny(['nama_penulis', 'email', 'no_telepon']);
$modeLama = old('_mode');
$gagalAdd = $gagal && $modeLama === 'add';
$gagalEdit = $gagal && $modeLama === 'edit';
@endphp

<style>[x-cloak] { display: none !important; }</style>

<div class="space-y-6 max-w-7xl w-full mx-auto" x-data="{
    openAddModal: @js($gagalAdd),
    openEditModal: @js($gagalEdit),
    editData: @js([
        'id' => $modeLama === 'edit' ? (string) old('_id', '') : '',
        'nama_penulis' => $modeLama === 'edit' ? (string) old('nama_penulis', '') : '',
        'email' => $modeLama === 'edit' ? (string) old('email', '') : '',
        'no_telepon' => $modeLama === 'edit' ? (string) old('no_telepon', '') : '',
    ])
}"
    @keydown.escape.window="openAddModal = false; openEditModal = false">

    <!-- Alert Success -->
    @if(session('success'))
    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl text-sm font-medium shadow-sm">
        {{ session('success') }}
    </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
    <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-4 rounded-2xl text-sm font-medium shadow-sm">
        {{ session('error') }}
    </div>
    @endif

    <!-- Action Header Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Manajemen Penulis</h3>
            <p class="text-sm text-slate-500">Kelola data penulis buku perpustakaan dengan cepat dan mudah.</p>
        </div>
        <button type="button" @click="openAddModal = true" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-600/25 transition-all transform hover:-translate-y-0.5 text-sm">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Penulis Baru
        </button>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <h4 class="font-bold text-slate-800 text-xs tracking-wider uppercase">DAFTAR DATA PENULIS</h4>

            <!-- Search Bar -->
            <form method="GET" action="{{ route('penulis.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
                <input type="text" name="q" value="{{ $q ?? '' }}" placeholder="Cari nama, email, atau telepon..." class="px-4 py-2 text-sm rounded-xl border border-slate-200 focus:ring-2 focus:ring-indigo-500 focus:outline-none w-full sm:w-64">
                <button type="submit" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition-all">Cari</button>
            </form>

            <span class="bg-indigo-50 text-indigo-700 text-xs font-semibold px-3 py-1 rounded-full">
                Total: {{ method_exists($penulis, 'total') ? $penulis->total() : count($penulis ?? []) }} Penulis
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/70 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                        <th class="py-4 px-6">No</th>
                        <th class="py-4 px-6">Nama Penulis</th>
                        <th class="py-4 px-6">Email</th>
                        <th class="py-4 px-6">No. Telepon</th>
                        <th class="py-4 px-6">Dibuat</th>
                        <th class="py-4 px-6">Diperbarui</th>
                        <th class="py-4 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm">
                    @forelse($penulis ?? [] as $p)
                    <tr class="hover:bg-slate-50/50 transition-all">
                        <td class="py-4 px-6 font-semibold text-indigo-600">{{ method_exists($penulis, 'firstItem') ? $penulis->firstItem() + $loop->index : $loop->iteration }}</td>
                        <td class="py-4 px-6 font-semibold text-slate-900">{{ $p->nama_penulis }}</td>
                        <td class="py-4 px-6 text-slate-600">{{ $p->email ?: '-' }}</td>
                        <td class="py-4 px-6 text-slate-600 tabular-nums">{{ $p->no_telepon ?: '-' }}</td>
                        <td class="py-4 px-6 text-slate-500 text-xs">{{ $p->created_at ? \Carbon\Carbon::parse($p->created_at)->translatedFormat('d M Y, H:i') : '-' }}</td>
                        <td class="py-4 px-6 text-slate-500 text-xs">{{ $p->updated_at ? \Carbon\Carbon::parse($p->updated_at)->diffForHumans() : '-' }}</td>
                        <td class="py-4 px-6 text-right space-x-2 whitespace-nowrap">
                            <button type="button"
                                @click="editData = @js(['id' => (string) $p->id, 'nama_penulis' => (string) $p->nama_penulis, 'email' => (string) $p->email, 'no_telepon' => (string) $p->no_telepon]); openEditModal = true"
                                class="inline-flex items-center px-3 py-1.5 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100 font-semibold text-xs transition-all">
                                Edit
                            </button>

                            <form action="{{ route('penulis.destroy', $p->id) }}" method="POST" class="inline-block" data-confirm-delete="{{ $p->nama_penulis }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center px-3 py-1.5 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 font-semibold text-xs transition-all">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-8 text-center text-slate-400 text-sm">Belum ada penulis tersimpan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if (method_exists($penulis, 'hasPages') && $penulis->hasPages())
        <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-between text-sm text-slate-500">
            <span>Halaman {{ $penulis->currentPage() }} dari {{ $penulis->lastPage() }}</span>
            <div class="flex gap-2">
                @if ($penulis->onFirstPage())
                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed">Sebelumnya</span>
                @else
                <a href="{{ $penulis->previousPageUrl() }}" class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all">Sebelumnya</a>
                @endif

                @if ($penulis->hasMorePages())
                <a href="{{ $penulis->nextPageUrl() }}" class="px-3 py-1 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium transition-all">Berikutnya</a>
                @else
                <span class="px-3 py-1 rounded-lg bg-slate-100 text-slate-400 cursor-not-allowed">Berikutnya</span>
                @endif
            </div>
        </div>
        @endif
    </div>

    <!-- MODAL TAMBAH PENULIS -->
    <div x-show="openAddModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 overflow-y-auto" x-cloak>
        <div @click.away="openAddModal = false" class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-100 my-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-xl font-bold text-slate-900">Tambah Penulis Baru</h3>
                <button type="button" @click="openAddModal = false" aria-label="Tutup" class="text-slate-400 hover:text-slate-600 p-1 rounded-full hover:bg-slate-100">✕</button>
            </div>

            <form action="{{ route('penulis.store') }}" method="POST" class="space-y-4" novalidate>
                @csrf
                <input type="hidden" name="_mode" value="add">
                <div>
                    <label for="add-nama" class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Penulis<span class="text-rose-600">*</span></label>
                    <input id="add-nama" type="text" name="nama_penulis" placeholder="Contoh: Tere Liye" value="{{ $modeLama === 'add' ? old('nama_penulis') : '' }}"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalAdd && $errors->has('nama_penulis') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalAdd) @error('nama_penulis') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>
                <div>
                    <label for="add-email" class="block text-xs font-bold text-slate-600 uppercase mb-1">Email</label>
                    <input id="add-email" type="email" name="email" placeholder="penulis@email.com" value="{{ $modeLama === 'add' ? old('email') : '' }}"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalAdd && $errors->has('email') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalAdd) @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>
                <div>
                    <label for="add-telp" class="block text-xs font-bold text-slate-600 uppercase mb-1">No. Telepon</label>
                    <input id="add-telp" type="tel" name="no_telepon" placeholder="081234567890" value="{{ $modeLama === 'add' ? old('no_telepon') : '' }}"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalAdd && $errors->has('no_telepon') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalAdd) @error('no_telepon') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>
                <p class="text-xs text-slate-500">Jika nama sudah ada, isi email atau no. telepon sebagai pembeda.</p>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="button" @click="openAddModal = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-lg shadow-indigo-600/25">Simpan Penulis</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT PENULIS -->
    <div x-show="openEditModal" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/50 backdrop-blur-sm p-4 overflow-y-auto" x-cloak>
        <div @click.away="openEditModal = false" class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-100 my-8">
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 mb-6">
                <h3 class="text-xl font-bold text-slate-900">Edit Data Penulis</h3>
                <button type="button" @click="openEditModal = false" aria-label="Tutup" class="text-slate-400 hover:text-slate-600 p-1 rounded-full hover:bg-slate-100">✕</button>
            </div>

            <form :action="@js(url('/admin/penulis')) + '/' + editData.id" method="POST" class="space-y-4" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="_mode" value="edit">
                <input type="hidden" name="_id" :value="editData.id">
                <div>
                    <label for="edit-nama" class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Penulis<span class="text-rose-600">*</span></label>
                    <input id="edit-nama" type="text" name="nama_penulis" x-model="editData.nama_penulis"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalEdit && $errors->has('nama_penulis') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalEdit) @error('nama_penulis') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>
                <div>
                    <label for="edit-email" class="block text-xs font-bold text-slate-600 uppercase mb-1">Email</label>
                    <input id="edit-email" type="email" name="email" x-model="editData.email"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalEdit && $errors->has('email') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalEdit) @error('email') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>
                <div>
                    <label for="edit-telp" class="block text-xs font-bold text-slate-600 uppercase mb-1">No. Telepon</label>
                    <input id="edit-telp" type="tel" name="no_telepon" x-model="editData.no_telepon"
                        class="w-full px-4 py-3 rounded-xl border {{ $gagalEdit && $errors->has('no_telepon') ? 'border-rose-500' : 'border-slate-200' }} focus:ring-2 focus:ring-indigo-500 focus:outline-none text-sm">
                    @if($gagalEdit) @error('no_telepon') <p class="text-rose-500 text-xs mt-1">{{ $message }}</p> @enderror @endif
                </div>

                <div class="pt-4 flex items-center justify-end gap-3">
                    <button type="button" @click="openEditModal = false" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 hover:bg-slate-50 font-semibold text-sm">Batal</button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-amber-600 hover:bg-amber-700 text-white font-semibold text-sm shadow-lg shadow-amber-600/25">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection