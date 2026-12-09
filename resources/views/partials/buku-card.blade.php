{{-- Kartu buku. Variabel: $buku, opsional $filterable (true di halaman katalog) --}}
@php
    $stok = (int) ($buku->stok_tersedia ?? 0);
    $katIds = $buku->kategori_ids ?? '';
@endphp
<article
    @if ($filterable ?? false)
        data-s="{{ \Illuminate\Support\Str::lower($buku->judul . ' ' . ($buku->isbn ?? '') . ' ' . ($buku->nama_penerbit ?? '')) }}"
        data-pub="{{ $buku->publisher_id ?? '' }}"
        data-kat="{{ $katIds }}"
        x-show="match($el)"
    @endif
    class="group bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col transition hover:shadow-md hover:-translate-y-0.5">

    <div class="relative aspect-[3/4] bg-slate-100 overflow-hidden grid place-items-center">
        <span class="text-5xl font-extrabold text-slate-300">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($buku->judul, 0, 1)) }}</span>
        @if (!empty($buku->cover))
            <img src="{{ asset($buku->cover) }}" alt="Cover {{ $buku->judul }}" loading="lazy"
                 class="absolute inset-0 w-full h-full object-cover transition duration-300 group-hover:scale-105"
                 onerror="this.style.display='none'">
        @endif
        <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-white/95 px-2.5 py-1 text-[11px] font-bold shadow-sm {{ $stok > 0 ? 'text-emerald-700' : 'text-rose-600' }}">
            <span class="w-1.5 h-1.5 rounded-full bg-current"></span>
            {{ $stok > 0 ? $stok . ' tersedia' : 'Habis' }}
        </span>
    </div>

    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-bold text-slate-900 text-sm leading-snug line-clamp-2" title="{{ $buku->judul }}">{{ $buku->judul }}</h3>
        <p class="text-xs text-slate-500 mt-1 truncate">{{ $buku->nama_penerbit ?? '-' }}@if(!empty($buku->tahun_terbit)) · {{ $buku->tahun_terbit }}@endif</p>

        <button type="button"
            @if ($stok > 0)
                @click="pinjam = @js(['id' => (string) $buku->id, 'judul' => (string) $buku->judul, 'penerbit' => (string) ($buku->nama_penerbit ?? '-')])"
            @else
                disabled
            @endif
            class="mt-4 w-full inline-flex items-center justify-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition
                {{ $stok > 0 ? 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-100 text-slate-400 cursor-not-allowed' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" /></svg>
            {{ $stok > 0 ? 'Pinjam' : 'Tidak tersedia' }}
        </button>
    </div>
</article>