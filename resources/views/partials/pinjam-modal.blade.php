{{-- Modal konfirmasi pinjam. Butuh state di parent x-data: pinjam (null/object), pinjamUrl --}}
@php
    $lama = $lamaPinjam ?? 7;
    $jatuhTempo = now()->addDays($lama)->locale('id')->translatedFormat('d F Y');
    $hariIni    = now()->locale('id')->translatedFormat('d F Y');
@endphp
<div x-show="pinjam" x-cloak class="fixed inset-0 z-50 flex items-end sm:items-center justify-center p-4" role="dialog" aria-modal="true"
     @keydown.escape.window="pinjam = null">
    <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm" @click="pinjam = null"></div>

    <div x-show="pinjam"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 scale-95 translate-y-3"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="relative w-full max-w-md overflow-hidden bg-white rounded-3xl shadow-2xl ring-1 ring-slate-900/5">

        <!-- Tombol tutup -->
        <button type="button" @click="pinjam = null" aria-label="Tutup"
                class="absolute right-4 top-4 z-10 grid place-items-center w-8 h-8 rounded-full text-slate-400 hover:bg-slate-100 hover:text-slate-600 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>

        <form method="POST" :action="pinjamUrl + '/' + (pinjam ? pinjam.id : '')" x-data="{ loading: false }" @submit="loading = true">
            @csrf

            <!-- Kepala -->
            <div class="relative px-6 pt-7 pb-5 bg-gradient-to-br from-indigo-50 via-white to-sky-50 border-b border-slate-100">
                <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white grid place-items-center mb-4 shadow-lg shadow-indigo-600/25">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <h3 class="text-lg font-bold text-slate-900">Pinjam buku ini?</h3>
                <p class="mt-1 text-sm text-slate-500">Satu eksemplar akan dicatat atas nama kamu.</p>
            </div>

            <div class="px-6 py-5">
                <!-- Info buku -->
                <div class="flex items-start gap-3 rounded-2xl bg-slate-50 border border-slate-200 p-4">
                    <span class="grid place-items-center w-10 h-14 shrink-0 rounded-lg bg-white border border-slate-200 text-slate-400 font-bold shadow-sm"
                          x-text="pinjam && pinjam.judul ? pinjam.judul.charAt(0).toUpperCase() : '?'"></span>
                    <div class="min-w-0">
                        <p class="font-bold text-slate-900 leading-snug" x-text="pinjam ? pinjam.judul : ''"></p>
                        <p class="text-xs text-slate-500 mt-0.5" x-text="pinjam ? pinjam.penerbit : ''"></p>
                    </div>
                </div>

                <!-- Jadwal -->
                <dl class="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div class="rounded-xl border border-slate-200 p-3">
                        <dt class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            Lama pinjam
                        </dt>
                        <dd class="mt-1 font-semibold text-slate-800">{{ $lama }} hari</dd>
                    </div>
                    <div class="rounded-xl border border-indigo-200 bg-indigo-50/60 p-3">
                        <dt class="flex items-center gap-1.5 text-[11px] font-semibold uppercase tracking-wider text-indigo-400">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" /></svg>
                            Jatuh tempo
                        </dt>
                        <dd class="mt-1 font-semibold text-indigo-900">{{ $jatuhTempo }}</dd>
                    </div>
                </dl>
            </div>

            <!-- Aksi -->
            <div class="px-6 pb-6 flex justify-end gap-3">
                <button type="button" @click="pinjam = null" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-700 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-400">Batal</button>
                <button type="submit" :disabled="loading"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 disabled:opacity-70 disabled:cursor-not-allowed px-5 py-2.5 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-400 focus-visible:ring-offset-2">
                    <svg x-show="loading" x-cloak class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path></svg>
                    Ya, pinjam
                </button>
            </div>
        </form>
    </div>
</div>