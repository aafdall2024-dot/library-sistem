@extends('layouts.app')

@section('title', 'Manajemen Buku — Library Sistem')

@section('content')
<style>
    [x-cloak] { display: none !important; }
</style>

<div class="max-w-7xl w-full mx-auto pb-12 space-y-6"
     x-data="{
        open: false,
        mode: 'add',
        q: '',
        empty: false,
        preview: null,
        fileName: '',
        storeUrl: @js(route('buku.store')),
        updateUrl: @js(url('/admin/buku/update')),
        assetBase: @js(asset('')),
        blank: { id: '', isbn: '', judul: '', deskripsi: '', tahun_terbit: '', edisi: '', bahasa: '', jumlah_halaman: '', publisher_id: '', cover: '' },
        f: {},
        reset() { this.preview = null; this.fileName = ''; if (this.$refs.cover) this.$refs.cover.value = ''; },
        openAdd() { this.mode = 'add'; this.f = { ...this.blank }; this.reset(); this.open = true; },
        openEdit(d) { this.mode = 'edit'; this.f = { ...this.blank, ...d }; this.reset(); this.open = true; },
        pick(e) { const file = e.target.files[0]; if (file) { this.preview = URL.createObjectURL(file); this.fileName = file.name; } },
        updateEmpty(el) { const rows = [...el.querySelectorAll('tr[data-s]')]; this.empty = rows.length > 0 && rows.every(r => r.style.display === 'none'); },
        get action() { return this.mode === 'add' ? this.storeUrl : this.updateUrl + '/' + this.f.id; },
        get coverSrc() { return this.preview || (this.f.cover ? this.assetBase + this.f.cover : null); }
     }"
     @keydown.escape.window="open = false"
     x-effect="document.body.classList.toggle('overflow-hidden', open)">

    <!-- Kepala halaman -->
    <header class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
        <div class="kt-head">
            <h1>Manajemen Data Buku</h1>
            <p>Kelola Tambah Data buku</p>
        </div>
        <button type="button" @click="openAdd()"
                class="inline-flex items-center justify-center gap-2 self-start sm:self-auto bg-[#0a2a63] hover:bg-[#071d46] text-white text-sm font-semibold rounded-lg px-4 py-2.5 transition focus:outline-none focus:ring-4 focus:ring-blue-900/20">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 5v14M5 12h14"/></svg>
            Tambah buku
        </button>
    </header>

    <!-- Notifikasi -->
    @if(session('success'))
        <div role="status" class="flex items-start gap-3 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
            <svg class="w-5 h-5 shrink-0 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
            <p class="font-semibold">Data belum tersimpan</p>
            <ul class="mt-1 list-disc list-inside space-y-0.5 text-rose-600">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Tabel -->
    <section class="bg-white rounded-xl border border-slate-200 overflow-hidden">

        <div class="px-5 py-4 border-b border-slate-200">
            <label for="cari" class="sr-only">Cari buku</label>
            <div class="relative max-w-sm">
                <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                <input id="cari" type="search" x-model="q" placeholder="Cari judul, ISBN, atau penerbit"
                       class="w-full pl-10 pr-3.5 py-2.5 rounded-lg border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
            </div>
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
                <tbody class="divide-y divide-slate-100" x-effect="q; $nextTick(() => updateEmpty($el))">
                    @forelse($bukuList ?? [] as $buku)
                        @php
                            $tersedia = $buku->stok_tersedia ?? 0;
                            $total = $buku->total_eksemplar ?? 0;
                        @endphp
                        <tr data-s="{{ \Illuminate\Support\Str::lower($buku->judul . ' ' . $buku->isbn . ' ' . ($buku->nama_penerbit ?? '')) }}"
                            x-show="!q || $el.dataset.s.includes(q.toLowerCase())"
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
                                        <p class="font-semibold text-slate-900 truncate max-w-xs">{{ $buku->judul }}</p>
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $buku->nama_penerbit ?? '-' }}</p>
                                    </div>
                                </div>
                            </td>

                            <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ $buku->isbn }}</td>
                            <td class="py-3.5 px-5 text-slate-600 tabular-nums">{{ $buku->tahun_terbit }}</td>

                            <td class="py-3.5 px-5">
                                <span class="inline-flex items-center gap-2 tabular-nums">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $tersedia > 0 ? 'bg-emerald-500' : 'bg-rose-500' }}" aria-hidden="true"></span>
                                    <span><span class="font-semibold text-slate-900">{{ $tersedia }}</span><span class="text-slate-400"> dari {{ $total }}</span></span>
                                </span>
                            </td>

                            <td class="py-3.5 px-5">
                                <div class="flex items-center justify-end gap-4">
                                    <button type="button"
                                            @click="openEdit(@js([
                                                'id' => (string) $buku->id,
                                                'isbn' => (string) $buku->isbn,
                                                'judul' => (string) $buku->judul,
                                                'deskripsi' => (string) ($buku->deskripsi ?? ''),
                                                'tahun_terbit' => (string) $buku->tahun_terbit,
                                                'edisi' => (string) ($buku->edisi ?? ''),
                                                'bahasa' => (string) ($buku->bahasa ?? ''),
                                                'jumlah_halaman' => (string) ($buku->jumlah_halaman ?? ''),
                                                'publisher_id' => (string) ($buku->publisher_id ?? ''),
                                                'cover' => (string) ($buku->cover ?? ''),
                                            ]))"
                                            class="text-sm font-semibold text-[#0a2a63] hover:underline underline-offset-4">
                                        Edit
                                    </button>

                                    <form action="{{ url('/admin/buku/delete/' . $buku->id) }}" method="POST" onsubmit="return confirm('Apakah kamu yakin ingin menghapus buku ini?')">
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
                                <p class="mt-1 text-sm text-slate-500">Klik “Tambah buku” untuk mulai mengisi koleksi.</p>
                            </td>
                        </tr>
                    @endforelse

                    <tr x-show="empty" x-cloak>
                        <td colspan="5" class="py-14 text-center">
                            <p class="font-semibold text-slate-900">Buku tidak ditemukan</p>
                            <p class="mt-1 text-sm text-slate-500">Coba kata kunci lain, atau periksa ejaan judul dan ISBN.</p>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Panel samping: tambah / edit buku -->
    <div x-show="open" x-cloak class="fixed inset-0 z-50" role="dialog" aria-modal="true" aria-labelledby="panel-title">
        <div x-show="open" x-transition.opacity.duration.200ms class="absolute inset-0 bg-slate-900/40" @click="open = false"></div>

        <aside x-show="open"
               x-transition:enter="transition ease-out duration-200"
               x-transition:enter-start="translate-x-full"
               x-transition:enter-end="translate-x-0"
               class="absolute right-0 inset-y-0 w-full max-w-xl bg-white shadow-2xl flex flex-col">

            <form :action="action" method="POST" enctype="multipart/form-data" class="flex flex-col h-full min-h-0">
                @csrf

                <!-- Header -->
                <div class="flex items-start justify-between gap-4 px-6 py-5 border-b border-slate-200 shrink-0">
                    <div>
                        <h2 id="panel-title" class="font-bold text-2xl text-slate-900 tracking-tight" x-text="mode === 'add' ? 'Tambah buku' : 'Ubah data buku'"></h2>
                        <p class="mt-1 text-sm text-slate-500" x-text="mode === 'add' ? 'Isi data buku yang akan masuk ke koleksi.' : 'Perbarui data, lalu simpan perubahan.'"></p>
                    </div>
                    <button type="button" @click="open = false" aria-label="Tutup panel" class="-mr-2 w-9 h-9 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <!-- Isi form -->
                <div class="flex-1 min-h-0 overflow-y-auto px-6 py-6 space-y-8">

                    <fieldset class="space-y-4">
                        <legend class="text-sm font-bold text-slate-900 mb-1">Identitas buku</legend>

                        <div>
                            <label for="f-judul" class="block text-sm font-medium text-slate-700 mb-1.5">Judul buku</label>
                            <input id="f-judul" type="text" name="judul" x-model="f.judul" required placeholder="Judul lengkap buku"
                                   class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="f-isbn" class="block text-sm font-medium text-slate-700 mb-1.5">Nomor ISBN</label>
                                <input id="f-isbn" type="text" name="isbn" x-model="f.isbn" required placeholder="978-…"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            </div>
                            <div>
                                <label for="f-publisher" class="block text-sm font-medium text-slate-700 mb-1.5">Penerbit</label>
                                <select id="f-publisher" name="publisher_id" x-model="f.publisher_id" required
                                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                                    <option value="">Pilih penerbit</option>
                                    @foreach($penerbitList ?? [] as $pub)
                                        <option value="{{ $pub->id }}">{{ $pub->nama_penerbit }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="space-y-4">
                        <legend class="text-sm font-bold text-slate-900 mb-1">Detail terbitan</legend>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label for="f-tahun" class="block text-sm font-medium text-slate-700 mb-1.5">Tahun terbit</label>
                                <input id="f-tahun" type="number" name="tahun_terbit" x-model="f.tahun_terbit" :required="mode === 'add'" placeholder="{{ date('Y') }}"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            </div>
                            <div>
                                <label for="f-edisi" class="block text-sm font-medium text-slate-700 mb-1.5">Edisi</label>
                                <input id="f-edisi" type="text" name="edisi" x-model="f.edisi" placeholder="Cetakan ke-1"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            </div>
                            <div>
                                <label for="f-bahasa" class="block text-sm font-medium text-slate-700 mb-1.5">Bahasa</label>
                                <input id="f-bahasa" type="text" name="bahasa" x-model="f.bahasa" placeholder="Indonesia"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            </div>
                            <div>
                                <label for="f-halaman" class="block text-sm font-medium text-slate-700 mb-1.5">Jumlah halaman</label>
                                <input id="f-halaman" type="number" name="jumlah_halaman" x-model="f.jumlah_halaman" placeholder="250"
                                       class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition">
                            </div>
                        </div>
                    </fieldset>

                    <fieldset class="space-y-4">
                        <legend class="text-sm font-bold text-slate-900 mb-1">Cover dan deskripsi</legend>

                        <div class="flex items-start gap-4">
                            <div class="w-24 h-32 shrink-0 rounded-lg border border-slate-200 bg-slate-50 overflow-hidden grid place-items-center">
                                <template x-if="coverSrc">
                                    <img :src="coverSrc" alt="Pratinjau cover" class="w-full h-full object-cover" onerror="this.style.display='none'">
                                </template>
                                <span x-show="!coverSrc" class="px-2 text-center text-xs text-slate-400">Belum ada cover</span>
                            </div>
                            <div class="pt-1">
                                <input id="f-cover" x-ref="cover" type="file" name="cover" accept="image/*" @change="pick($event)" class="sr-only peer">
                                <label for="f-cover" class="inline-flex items-center rounded-lg border border-slate-300 px-3.5 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 cursor-pointer transition peer-focus-visible:ring-4 peer-focus-visible:ring-blue-900/10">
                                    Pilih gambar
                                </label>
                                <p class="mt-2 text-xs text-slate-500 max-w-[16rem]"
                                   x-text="fileName || (mode === 'edit' ? 'Biarkan kosong jika tidak ingin mengubah cover.' : 'JPG, PNG, atau WEBP, maksimal 2 MB.')"></p>
                            </div>
                        </div>

                        <div>
                            <label for="f-deskripsi" class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi</label>
                            <textarea id="f-deskripsi" name="deskripsi" x-model="f.deskripsi" rows="4" placeholder="Sinopsis singkat buku"
                                      class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition"></textarea>
                        </div>
                    </fieldset>
                </div>

                <!-- Footer -->
                <div class="flex items-center justify-end gap-3 px-6 py-4 border-t border-slate-200 bg-white shrink-0">
                    <button type="button" @click="open = false" class="rounded-lg border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">Batal</button>
                    <button type="submit" class="rounded-lg bg-[#0a2a63] hover:bg-[#071d46] px-4 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus:ring-4 focus:ring-blue-900/20"
                            x-text="mode === 'add' ? 'Simpan buku' : 'Simpan perubahan'"></button>
                </div>
            </form>
        </aside>
    </div>

</div>
@endsection