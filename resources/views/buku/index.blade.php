@extends('layouts.app')

@section('title', 'Manajemen Buku — Library Sistem')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css">
<style>
    [x-cloak] {
        display: none !important;
    }

    .buku-select .select2-container--default .select2-selection--multiple {
        min-height: 44px;
        border: 1px solid #cbd5e1;
        border-radius: .5rem;
        padding: 3px 6px 6px;
        font-size: .875rem;
    }

    .buku-select .select2-container--default.select2-container--focus .select2-selection--multiple {
        border-color: #0a2a63;
        box-shadow: 0 0 0 4px rgba(30, 58, 138, .1);
    }

    .buku-select .select2-container--default .select2-selection--multiple .select2-selection__choice {
        background: #0a2a63;
        border: 0;
        border-radius: 9999px;
        color: #fff;
        padding: 3px 10px;
    }

    .buku-select .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
        color: #fff;
        margin-right: 6px;
    }

    .buku-select .select2-container--default .select2-results__option--highlighted[aria-selected] {
        background: #0a2a63;
    }

    .buku-select .select2-dropdown {
        border-color: #cbd5e1;
        font-size: .875rem;
    }

    .buku-select.is-invalid .select2-selection--multiple {
        border-color: #fb7185 !important;
    }
</style>

{{-- jQuery + Select2. noConflict supaya tidak bentrok dengan jQuery lain di layout --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
<script>
    window.jqBuku = window.jQuery.noConflict(true);
</script>

<div class="max-w-7xl w-full mx-auto pb-12 space-y-6"
    x-data="{
        open: false,
        mode: 'add',
        q: '',
        kat: '',
        pub: '',
        empty: false,
        shown: 0,
        total: 0,
        preview: null,
        fileName: '',
        storeUrl: @js(route('buku.store')),
        updateUrl: @js(url('/admin/buku/update')),
        assetBase: @js(asset('')),
        blank: { id: '', isbn: '', judul: '', deskripsi: '', tahun_terbit: '', edisi: '', bahasa: '', jumlah_halaman: '', publisher_id: '', cover: '', kategori_ids: [], penulis_ids: [] },
        f: {},

        bulkOpen: false,
        bulkText: '',
        penerbitNames: @js($penerbitList->pluck('nama_penerbit')->values()),
        penulisNames: @js($penulisList->pluck('nama_penulis')->values()),
        bulkUrl: @js(route('buku.bulk')),

        init() {
            @if ($errors->any() && old('_mode'))
            // Validasi gagal: buka lagi modal dengan data yang tadi diisi
            this.mode = @js(old('_mode'));
            this.f = { ...this.blank, ...@js(collect(old())->except(['_token', '_mode', '_id'])->all()), id: @js(old('_id', '')), kategori_ids: @js(array_map('strval', (array) old('kategori_ids', []))), penulis_ids: @js(array_map('strval', (array) old('penulis_ids', []))) };
            this.f.publisher_id = this.f.publisher_id || '';
            this.open = true;
            @endif
            this.$nextTick(() => this.initSelect());
        },

        initSelect() {
            const $ = window.jqBuku;
            [['kategori', 'kategori_ids', 'Pilih kategori'], ['penulis', 'penulis_ids', 'Pilih penulis']].forEach(([ref, key, hint]) => {
                const el = this.$refs[ref];
                if (!el) return;
                $(el).select2({ width: '100%', placeholder: hint, closeOnSelect: false, dropdownParent: $(el).parent() })
                    .on('change', () => { this.f[key] = $(el).val() || []; });
            });
            this.syncSelect();
        },
        // Samakan pilihan Select2 dengan isi form
        syncSelect() {
            const $ = window.jqBuku;
            if (this.$refs.kategori) $(this.$refs.kategori).val([...(this.f.kategori_ids || [])]).trigger('change.select2');
            if (this.$refs.penulis) $(this.$refs.penulis).val([...(this.f.penulis_ids || [])]).trigger('change.select2');
        },
        closeSelect() {
            const $ = window.jqBuku;
            [this.$refs.kategori, this.$refs.penulis].forEach(el => { if (el && $(el).data('select2')) $(el).select2('close'); });
        },
        closeModal() { this.closeSelect(); this.open = false; },

        reset() { this.preview = null; this.fileName = ''; if (this.$refs.cover) this.$refs.cover.value = ''; },
        resetFilter() { this.q = ''; this.kat = ''; this.pub = ''; },
        openAdd() { this.mode = 'add'; this.f = { ...this.blank, kategori_ids: [], penulis_ids: [] }; this.reset(); this.open = true; this.$nextTick(() => this.syncSelect()); },
        openEdit(d) { this.mode = 'edit'; this.f = { ...this.blank, ...d, kategori_ids: [...(d.kategori_ids || [])], penulis_ids: [...(d.penulis_ids || [])] }; this.reset(); this.open = true; this.$nextTick(() => this.syncSelect()); },
        pick(e) { const file = e.target.files[0]; if (file) { this.preview = URL.createObjectURL(file); this.fileName = file.name; } },
        match(el) {
            const s = (el.dataset.s || '');
            const okQ   = !this.q || s.includes(this.q.toLowerCase());
            const okPub = !this.pub || el.dataset.pub === this.pub;
            const okKat = !this.kat || (el.dataset.kat || '').split(',').includes(this.kat);
            return okQ && okPub && okKat;
        },
        updateEmpty(el) {
            const rows = [...el.querySelectorAll('tr[data-s]')];
            this.total = rows.length;
            this.shown = rows.filter(r => r.style.display !== 'none').length;
            this.empty = rows.length > 0 && this.shown === 0;
        },
        get action() { return this.mode === 'add' ? this.storeUrl : this.updateUrl + '/' + this.f.id; },
        get coverSrc() { return this.preview || (this.f.cover ? this.assetBase + this.f.cover : null); },

        get bulkRows() {
            // hanya buang baris kosong di awal/akhir; jangan trim tab, supaya kolom ISBN yang kosong tidak menggeser kolom lain
            const t = this.bulkText.replace(/\r/g, '').replace(/^\n+|\n+$/g, '');
            if (!t.trim()) return [];
            const d = t.includes('\t') ? '\t' : (t.includes(';') ? ';' : ',');
            const rows = t.split('\n').filter(l => l.trim())
                .map(l => l.split(d).map(c => c.trim().replace(/^\u0022|\u0022$/g, '')));
            if (rows[0] && /isbn/i.test(rows[0][0])) rows.shift();
            const pen = this.penerbitNames.map(n => n.toLowerCase().trim());
            const pn = this.penulisNames.map(n => n.toLowerCase().trim());
            return rows.map(c => {
                const r = { isbn: c[0] || '', judul: c[1] || '', penerbit: c[2] || '', tahun_terbit: c[3] || '', edisi: c[4] || '', bahasa: c[5] || '', jumlah_halaman: c[6] || '', kategori: c[7] || '', penulis: c[8] || '', deskripsi: c[9] || '' };
                r.err = !r.judul ? 'Judul kosong'
                : (r.isbn && !/^(?=(?:-*\d){1,15}-*$)\d+(-\d+)*$/.test(r.isbn)) ? 'ISBN tidak valid'
                      : (r.tahun_terbit && !/^\d{4}$/.test(r.tahun_terbit)) ? 'Tahun tidak valid'
                      : (r.penerbit && !pen.includes(r.penerbit.toLowerCase().trim())) ? 'Penerbit tidak ditemukan'
                      : (r.penulis && r.penulis.split(/[|;]/).map(n => n.trim()).filter(Boolean).some(n => !pn.includes(n.toLowerCase()))) ? 'Penulis tidak ditemukan'
                      : '';
                return r;
            });
        },
        get bulkValid() { return this.bulkRows.filter(r => !r.err); }
     }"
    @keydown.escape.window="if (!$event.defaultPrevented) { closeModal(); bulkOpen = false }"
    x-effect="document.body.classList.toggle('overflow-hidden', open || bulkOpen)">

    <!-- Action Header Card -->
    <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div>
            <h3 class="text-lg font-bold text-slate-900">Manajemen Data Buku</h3>
            <p class="text-sm text-slate-500">Kelola data buku beserta eksemplarnya.</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <!-- Tombol bulk insert -->
            <button type="button" @click="bulkText = ''; bulkOpen = true"
                class="inline-flex items-center gap-2 bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 font-semibold px-5 py-2.5 rounded-xl transition text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                Tempel dari Excel
            </button>

            <!-- Tombol tambah satu buku -->
            <button type="button" @click="openAdd()" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold px-5 py-2.5 rounded-xl shadow-lg shadow-indigo-600/25 transition-all transform hover:-translate-y-0.5 text-sm">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Buku Baru
            </button>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
    <div role="status" class="flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
        <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    {{-- Baris yang dilewati saat bulk insert --}}
    @if(session('warning'))
    <div role="alert" class="rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
        <p class="font-semibold">Beberapa baris dilewati</p>
        <ul class="mt-1 list-disc list-inside space-y-0.5">
            @foreach(session('warning') as $w)
            <li>{{ $w }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Error umum (hapus / tempel Excel). Error form ditampilkan di bawah tiap input. --}}
    @if($errors->has('hapus') || $errors->has('rows'))
    <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
        <p class="font-semibold">Data belum tersimpan</p>
        <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-600">
            @foreach(array_merge($errors->get('hapus'), $errors->get('rows')) as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <!-- Tabel -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        <!-- Toolbar: pencarian + filter -->
        <div class="px-5 py-4 border-b border-slate-200 space-y-3">
            <div class="flex flex-col lg:flex-row lg:items-center gap-3">

                <div class="relative flex-1 min-w-0">
                    <label for="cari" class="sr-only">Cari buku</label>
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                    </svg>
                    <input id="cari" type="search" x-model="q" placeholder="Cari judul, ISBN, atau penerbit"
                        class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                </div>

                <div class="flex flex-col sm:flex-row gap-3 lg:flex-none">
                    <div class="sm:w-52">
                        <label for="filter-kategori" class="sr-only">Filter kategori</label>
                        <select id="filter-kategori" x-model="kat"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            <option value="">Semua kategori</option>
                            @foreach($kategoriList ?? [] as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori ?? $kat->nama }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="sm:w-52">
                        <label for="filter-penerbit" class="sr-only">Filter penerbit</label>
                        <select id="filter-penerbit" x-model="pub"
                            class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            <option value="">Semua penerbit</option>
                            @foreach($penerbitList ?? [] as $pub)
                            <option value="{{ $pub->id }}">{{ $pub->nama_penerbit }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="button" x-show="q || kat || pub" x-cloak @click="resetFilter()"
                        class="rounded-lg bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition">
                        Reset
                    </button>
                </div>
            </div>

            <p class="text-xs text-slate-500" x-show="total > 0" x-cloak>
                Menampilkan <span class="font-semibold text-slate-700" x-text="shown"></span>
                dari <span class="font-semibold text-slate-700" x-text="total"></span> buku
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-xs font-medium text-slate-500">
                        <th scope="col" class="py-3 px-5">Buku</th>
                        <th scope="col" class="py-3 px-5">ISBN</th>
                        <th scope="col" class="py-3 px-5">Tahun</th>
                        <th scope="col" class="py-3 px-5">Tersedia</th>
                        <th scope="col" class="py-3 px-5 text-right"><span class="sr-only">Aksi</span></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" x-effect="q; kat; pub; $nextTick(() => updateEmpty($el))">
                    @forelse($bukuList ?? [] as $buku)
                    @php
                    $tersedia = $buku->stok_tersedia ?? 0;
                    $total = $buku->total_eksemplar ?? 0;
                    // Boleh berupa satu id (kategori_id) atau beberapa id dipisah koma (kategori_ids)
                    $katIds = $buku->kategori_ids ?? $buku->kategori_id ?? '';
                    if (is_array($katIds) || $katIds instanceof \Illuminate\Support\Collection) {
                    $katIds = collect($katIds)->implode(',');
                    }
                    @endphp
                    <tr data-s="{{ \Illuminate\Support\Str::lower($buku->judul . ' ' . $buku->isbn . ' ' . ($buku->nama_penerbit ?? '')) }}"
                        data-pub="{{ $buku->publisher_id ?? '' }}"
                        data-kat="{{ $katIds }}"
                        x-show="match($el)"
                        class="hover:bg-slate-50/70 transition-colors">

                        <td class="py-3.5 px-5">
                            <div class="flex items-center gap-4">
                                <div class="relative w-10 h-14 shrink-0 rounded-md overflow-hidden bg-blue-50 border border-slate-200 grid place-items-center">
                                    <span class="font-bold text-lg text-[#0a2a63]">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($buku->judul, 0, 1)) }}</span>
                                    @if(!empty($buku->cover))
                                    <img src="{{ asset($buku->cover) }}" alt="" class="absolute inset-0 w-full h-full object-cover" loading="lazy" onerror="this.style.display='none'">
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <a href="{{ route('buku.show', $buku->id) }}" class="font-semibold text-slate-900 truncate max-w-xs block hover:text-[#0a2a63] hover:underline">{{ $buku->judul }}</a>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $buku->nama_penerbit ?? '-' }}</p>
                                </div>
                            </div>
                        </td>

                        <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ $buku->isbn ?: '-' }}</td>
                        <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ $buku->tahun_terbit ?: '-' }}</td>

                        <td class="py-3.5 px-5">
                            <span class="inline-flex items-center gap-2 tabular-nums">
                                <span class="w-1.5 h-1.5 rounded-full {{ $tersedia > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}" aria-hidden="true"></span>
                                <span><span class="font-semibold text-slate-900">{{ $tersedia }}</span><span class="text-slate-400"> dari {{ $total }}</span></span>
                            </span>
                        </td>

                        <td class="py-3.5 px-5">
                            <div class="flex items-center justify-end gap-4">
                                <a href="{{ route('buku.show', $buku->id) }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 px-3 py-1.5 text-sm font-semibold text-indigo-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                                    </svg>
                                    Eksemplar
                                    <span class="rounded-full bg-white px-1.5 text-xs font-bold tabular-nums">{{ $total }}</span>
                                </a>

                                <button type="button"
                                    @click="openEdit(@js([
                                                'id' => (string) $buku->id,
                                                'isbn' => (string) $buku->isbn,
                                                'judul' => (string) $buku->judul,
                                                'deskripsi' => (string) ($buku->deskripsi ?? ''),
                                                'tahun_terbit' => (string) ($buku->tahun_terbit ?? ''),
                                                'edisi' => (string) ($buku->edisi ?? ''),
                                                'bahasa' => (string) ($buku->bahasa ?? ''),
                                                'jumlah_halaman' => (string) ($buku->jumlah_halaman ?? ''),
                                                'publisher_id' => (string) ($buku->publisher_id ?? ''),
                                                'cover' => (string) ($buku->cover ?? ''),
                                                'kategori_ids' => array_values(array_filter(explode(',', (string) ($buku->kategori_ids ?? '')))),
                                                'penulis_ids' => array_values(array_filter(explode(',', (string) ($buku->penulis_ids ?? '')))),
                                            ]))"
                                    class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">
                                    Edit
                                </button>

                                <form action="{{ url('/admin/buku/delete/' . $buku->id) }}" method="POST" data-confirm-delete="{{ $buku->judul }}">
                                    @csrf
                                    <button type="submit" class="text-sm font-semibold text-rose-600 hover:underline underline-offset-4">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-14 text-center">
                            <p class="font-semibold text-slate-900">Belum ada buku</p>
                            <p class="mt-1 text-sm text-slate-500">Klik “Tambah Buku Baru” untuk mulai mengisi koleksi.</p>
                        </td>
                    </tr>
                    @endforelse

                    <tr x-show="empty" x-cloak>
                        <td colspan="5" class="py-14 text-center">
                            <p class="font-semibold text-slate-900">Buku tidak ditemukan</p>
                            <p class="mt-1 text-sm text-slate-500">Coba kata kunci atau filter lain, atau klik Reset.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Modal tengah: tambah / edit buku -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="panel-title">

        <!-- Backdrop -->
        <div x-show="open"
            x-transition.opacity.duration.200ms
            class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"
            @click="closeModal()"></div>

        <!-- Kartu modal -->
        <div x-show="open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-95 translate-y-2"
            x-transition:enter-end="opacity-100 scale-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-95"
            class="relative w-full max-w-4xl max-h-[92vh] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">

            <form :action="action" method="POST" enctype="multipart/form-data" novalidate class="flex flex-col min-h-0 max-h-[92vh]">
                @csrf
                {{-- Dipakai untuk membuka lagi modal yang sama saat validasi gagal --}}
                <input type="hidden" name="_mode" :value="mode">
                <input type="hidden" name="_id" :value="f.id">

                <!-- Header -->
                <div class="flex items-start justify-between gap-4 px-6 sm:px-8 py-5 border-b border-slate-200 shrink-0">
                    <div>
                        <h2 id="panel-title" class="font-bold text-2xl text-slate-900 tracking-tight" x-text="mode === 'add' ? 'Tambah buku' : 'Ubah data buku'"></h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="mode === 'add' ? 'Isi data buku yang akan masuk ke koleksi.' : 'Perbarui data, lalu simpan perubahan.'"></p>
                    </div>
                    <button type="button" @click="closeModal()" aria-label="Tutup" class="-mr-2 w-9 h-9 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Isi: cover kiri, form kanan -->
                <div class="flex-1 min-h-0 overflow-y-auto">
                    <div class="grid md:grid-cols-[18rem_1fr] gap-8 px-6 sm:px-8 py-6">

                        <!-- Kolom kiri: Cover -->
                        <div class="md:sticky md:top-0 self-start">
                            <p class="text-sm font-bold text-slate-900 mb-3">Cover buku</p>

                            <input id="f-cover" x-ref="cover" type="file" name="cover" accept="image/*" @change="pick($event)" class="sr-only peer">

                            <label for="f-cover" class="group relative block w-full max-w-[18rem] mx-auto aspect-[3/4] rounded-2xl border-2 border-dashed border-slate-300 bg-slate-50 overflow-hidden cursor-pointer hover:border-[#0a2a63] hover:bg-blue-50/40 transition peer-focus-visible:ring-4 peer-focus-visible:ring-blue-900/10">

                                <template x-if="coverSrc">
                                    <img :src="coverSrc" alt="Pratinjau cover" class="absolute inset-0 w-full h-full object-cover" onerror="this.style.display='none'">
                                </template>

                                <div x-show="!coverSrc" class="absolute inset-0 flex flex-col items-center justify-center gap-3 px-6 text-center">
                                    <span class="w-14 h-14 grid place-items-center rounded-full bg-white border border-slate-200 text-slate-400 group-hover:text-[#0a2a63] transition">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </span>
                                    <span class="text-sm font-medium text-slate-600">Klik untuk memilih cover</span>
                                    <span class="text-xs text-slate-400">Rasio 3:4 paling cocok</span>
                                </div>

                                <!-- Overlay ganti gambar saat sudah ada cover -->
                                <div x-show="coverSrc" class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-slate-900/70 to-transparent px-4 pt-10 pb-4 text-center opacity-0 group-hover:opacity-100 transition">
                                    <span class="text-sm font-semibold text-white">Ganti gambar</span>
                                </div>
                            </label>

                            <p class="mt-3 text-xs text-slate-500 text-center max-w-[18rem] mx-auto break-words"
                                x-text="fileName || (mode === 'edit' ? 'Biarkan kosong jika tidak ingin mengubah cover.' : 'JPG, PNG, atau WEBP, maksimal 2 MB.')"></p>
                            @error('cover')
                            <p class="mt-2 text-xs text-rose-600 text-center">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Kolom kanan: Form -->
                        <div class="space-y-8 min-w-0">

                            <fieldset class="space-y-4">
                                <legend class="text-sm font-bold text-slate-900 mb-1">Identitas buku</legend>

                                <div>
                                    <label for="f-judul" class="block text-sm font-medium text-slate-700 mb-1.5">Judul buku <span class="text-rose-600">*</span></label>
                                    <input id="f-judul" type="text" name="judul" x-model="f.judul" placeholder="Judul lengkap buku"
                                        class="w-full rounded-lg border {{ $errors->has('judul') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                    @error('judul')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="f-isbn" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor ISBN <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                                        <input id="f-isbn" type="text" name="isbn" x-model="f.isbn" placeholder="978-602-03-3295-6"
                                            inputmode="numeric" maxlength="20"
                                            x-on:input="f.isbn = $el.value.replace(/[^0-9-]/g, '').replace(/^((?:-*\d){15})[-\d]*$/, '$1')"
                                            class="w-full rounded-lg border {{ $errors->has('isbn') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                        @error('isbn')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="f-publisher" class="block text-sm font-medium text-slate-700 mb-1.5">Penerbit <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                                        <select id="f-publisher" name="publisher_id" x-model="f.publisher_id"
                                            class="w-full rounded-lg border {{ $errors->has('publisher_id') ? 'border-rose-400' : 'border-slate-300' }} bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                            <option value="">Tanpa penerbit</option>
                                            @foreach($penerbitList ?? [] as $pub)
                                            <option value="{{ $pub->id }}">{{ $pub->nama_penerbit }}</option>
                                            @endforeach
                                        </select>
                                        @error('publisher_id')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            <div>
                                <label for="f-kategori" class="block text-sm font-bold text-slate-900 mb-1.5">Kategori <span class="text-rose-600">*</span></label>
                                <div class="relative buku-select {{ $errors->has('kategori_ids') ? 'is-invalid' : '' }}">
                                    <select id="f-kategori" x-ref="kategori" name="kategori_ids[]" multiple class="w-full">
                                        @foreach($kategoriList ?? [] as $kt)
                                        <option value="{{ $kt->id }}">{{ $kt->nama_kategori ?? $kt->nama }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if(!count($kategoriList ?? []))
                                <p class="mt-1 text-xs text-slate-400">Belum ada kategori. Tambahkan dulu di menu Kategori.</p>
                                @endif
                                @error('kategori_ids')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="f-penulis" class="block text-sm font-bold text-slate-900 mb-1.5">Penulis <span class="text-rose-600">*</span></label>
                                <div class="relative buku-select {{ $errors->has('penulis_ids') ? 'is-invalid' : '' }}">
                                    <select id="f-penulis" x-ref="penulis" name="penulis_ids[]" multiple class="w-full">
                                        @foreach($penulisList ?? [] as $pn)
                                        <option value="{{ $pn->id }}">{{ $pn->nama_penulis }}{{ $pn->kontak ? ' (' . $pn->kontak . ')' : '' }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                @if(!count($penulisList ?? []))
                                <p class="mt-1 text-xs text-slate-400">Belum ada penulis. Tambahkan dulu di menu Penulis.</p>
                                @endif
                                @error('penulis_ids')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <fieldset class="space-y-4">
                                <legend class="text-sm font-bold text-slate-900 mb-1">Detail terbitan</legend>

                                <div class="grid sm:grid-cols-2 gap-4">
                                    <div>
                                        <label for="f-tahun" class="block text-sm font-medium text-slate-700 mb-1.5">Tahun terbit <span class="text-xs font-normal text-slate-400">(opsional)</span></label>
                                        <input id="f-tahun" type="number" name="tahun_terbit" x-model="f.tahun_terbit" placeholder="{{ date('Y') }}"
                                            class="w-full rounded-lg border {{ $errors->has('tahun_terbit') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                        @error('tahun_terbit')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="f-edisi" class="block text-sm font-medium text-slate-700 mb-1.5">Edisi</label>
                                        <input id="f-edisi" type="text" name="edisi" x-model="f.edisi" placeholder="Cetakan ke-1"
                                            class="w-full rounded-lg border {{ $errors->has('edisi') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                        @error('edisi')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="f-bahasa" class="block text-sm font-medium text-slate-700 mb-1.5">Bahasa</label>
                                        <input id="f-bahasa" type="text" name="bahasa" x-model="f.bahasa" placeholder="Indonesia"
                                            class="w-full rounded-lg border {{ $errors->has('bahasa') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                        @error('bahasa')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="f-halaman" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah halaman <span class="text-rose-600">*</span></label>
                                        <input id="f-halaman" type="number" name="jumlah_halaman" x-model="f.jumlah_halaman" placeholder="250"
                                            class="w-full rounded-lg border {{ $errors->has('jumlah_halaman') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                        @error('jumlah_halaman')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </fieldset>

                            <fieldset class="space-y-4">
                                <legend class="text-sm font-bold text-slate-900 mb-1">Deskripsi</legend>

                                <div>
                                    <label for="f-deskripsi" class="sr-only">Deskripsi</label>
                                    <textarea id="f-deskripsi" name="deskripsi" x-model="f.deskripsi" rows="5" placeholder="Sinopsis singkat buku"
                                        class="w-full rounded-lg border {{ $errors->has('deskripsi') ? 'border-rose-400' : 'border-slate-300' }} px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition"></textarea>
                                    @error('deskripsi')
                                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 border-t border-slate-200 bg-white shrink-0">
                    <button type="button" @click="closeModal()" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] px-5 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus:ring-4 focus:ring-blue-900/20"
                        x-text="mode === 'add' ? 'Simpan buku' : 'Simpan perubahan'"></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal bulk insert: tempel dari Excel / Google Sheets -->
    <div x-show="bulkOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 sm:p-6" role="dialog" aria-modal="true" aria-labelledby="bulk-title">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm" @click="bulkOpen = false"></div>

        <div class="relative w-full max-w-5xl max-h-[92vh] bg-white rounded-2xl shadow-2xl flex flex-col overflow-hidden">
            <form :action="bulkUrl" method="POST" class="flex flex-col min-h-0 max-h-[92vh]">
                @csrf
                <input type="hidden" name="rows" :value="JSON.stringify(bulkValid)">

                <!-- Header -->
                <div class="flex items-start justify-between gap-4 px-6 sm:px-8 py-5 border-b border-slate-200 shrink-0">
                    <div>
                        <h2 id="bulk-title" class="font-bold text-2xl text-slate-900 tracking-tight">Tempel data buku</h2>
                        <p class="mt-1 text-sm text-slate-500">Salin dari Excel / Google Sheets / teks, lalu tempel di kolom bawah.</p>
                    </div>
                    <button type="button" @click="bulkOpen = false" aria-label="Tutup" class="-mr-2 w-9 h-9 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Isi -->
                <div class="flex-1 min-h-0 overflow-y-auto px-6 sm:px-8 py-6 space-y-5">
                    <div class="rounded-lg bg-slate-50 border border-slate-200 px-4 py-3 text-xs text-slate-600 leading-relaxed">
                        <p class="font-semibold text-slate-800 mb-1">Urutan kolom</p>
                        ISBN · Judul · Penerbit · Tahun · Edisi · Bahasa · Jml Halaman · Kategori (pisah dengan <b>|</b>) · Penulis (pisah dengan <b>|</b>) · Deskripsi
                        <br>Penerbit, kategori &amp; penulis ditulis dengan nama dan harus sudah terdaftar. Baris header otomatis diabaikan.
                        <br>Kolom ISBN, Penerbit, dan Tahun boleh dikosongkan (kolomnya tetap ada, isi kosong).
                    </div>

                    <textarea x-model="bulkText" rows="6" placeholder="Tempel data di sini (Ctrl+V)…"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm font-mono text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition"></textarea>

                    <div x-show="bulkRows.length" x-cloak>
                        <p class="text-sm text-slate-600 mb-2">
                            <span class="font-semibold text-emerald-700" x-text="bulkValid.length"></span> baris siap disimpan,
                            <span class="font-semibold text-rose-600" x-text="bulkRows.length - bulkValid.length"></span> bermasalah
                        </p>
                        <div class="overflow-x-auto rounded-lg border border-slate-200">
                            <table class="w-full text-left text-xs">
                                <thead class="bg-slate-50 text-slate-500">
                                    <tr>
                                        <th class="py-2 px-3">#</th>
                                        <th class="py-2 px-3">ISBN</th>
                                        <th class="py-2 px-3">Judul</th>
                                        <th class="py-2 px-3">Penerbit</th>
                                        <th class="py-2 px-3">Tahun</th>
                                        <th class="py-2 px-3">Kategori</th>
                                        <th class="py-2 px-3">Penulis</th>
                                        <th class="py-2 px-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-100">
                                    <template x-for="(r, i) in bulkRows" :key="i">
                                        <tr :class="r.err ? 'bg-rose-50/60' : ''">
                                            <td class="py-2 px-3 text-slate-400" x-text="i + 1"></td>
                                            <td class="py-2 px-3" x-text="r.isbn || '-'"></td>
                                            <td class="py-2 px-3 font-medium text-slate-900" x-text="r.judul"></td>
                                            <td class="py-2 px-3" x-text="r.penerbit || '-'"></td>
                                            <td class="py-2 px-3" x-text="r.tahun_terbit || '-'"></td>
                                            <td class="py-2 px-3" x-text="r.kategori"></td>
                                            <td class="py-2 px-3" x-text="r.penulis"></td>
                                            <td class="py-2 px-3">
                                                <span x-show="!r.err" class="text-emerald-600 font-semibold">OK</span>
                                                <span x-show="r.err" class="text-rose-600" x-text="r.err"></span>
                                            </td>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 px-6 sm:px-8 py-4 border-t border-slate-200 bg-white shrink-0">
                    <button type="button" @click="bulkOpen = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" :disabled="!bulkValid.length"
                        class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] px-5 py-2.5 text-sm font-semibold text-white transition disabled:opacity-40 disabled:cursor-not-allowed"
                        x-text="'Simpan ' + bulkValid.length + ' buku'"></button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection