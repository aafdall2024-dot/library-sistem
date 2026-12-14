@extends('layouts.app')

@section('title', 'Profil Admin')

@push('styles')
<style>
    /* Ganti warna aksen cukup di sini */
    .pf {
        --a1: #2563eb;      /* blue-600 */
        --a2: #4f46e5;      /* indigo-600 */
        --a-soft: #dbeafe;  /* blue-100 */
        --a-text: #1d4ed8;  /* blue-700 */
        --a-ring: rgba(37, 99, 235, .18);
    }
    /* Alternatif: ungu -> #8b5cf6 / #c026d3 / #ede9fe / #6d28d9 / rgba(139,92,246,.18)
       Oranye -> #f59e0b / #ea580c / #fef3c7 / #b45309 / rgba(245,158,11,.2)
       Mawar  -> #f43f5e / #e11d48 / #ffe4e6 / #be123c / rgba(244,63,94,.18) */

    .pf-banner {
        background:
            radial-gradient(600px 220px at 85% -20%, rgba(59,130,246,.55), transparent 60%),
            radial-gradient(420px 200px at 10% 120%, rgba(99,102,241,.45), transparent 60%),
            linear-gradient(135deg, #0b1938 0%, #10244d 100%);
    }
    .pf-grid {
        background-image: linear-gradient(rgba(255,255,255,.05) 1px, transparent 1px),
                          linear-gradient(90deg, rgba(255,255,255,.05) 1px, transparent 1px);
        background-size: 28px 28px;
        mask-image: linear-gradient(to bottom, #000, transparent);
        -webkit-mask-image: linear-gradient(to bottom, #000, transparent);
    }
    .pf-grad   { background: linear-gradient(135deg, var(--a1), var(--a2)); }
    .pf-input  {
        width: 100%; border: 1px solid #e5e7eb; background: #fafafa; color: #111827;
        border-radius: 14px; padding: .8rem 1rem .8rem 2.9rem; font-size: .875rem; transition: .2s;
    }
    .pf-input::placeholder { color: #9ca3af; }
    .pf-input:focus { outline: none; background: #fff; border-color: var(--a1); box-shadow: 0 0 0 4px var(--a-ring); }
    .pf-btn {
        display: inline-flex; align-items: center; gap: .5rem; border: 0; cursor: pointer;
        font-weight: 600; font-size: .875rem; color: #fff; padding: .8rem 1.5rem; border-radius: 14px;
        background: linear-gradient(135deg, var(--a1), var(--a2));
        box-shadow: 0 10px 24px -8px var(--a2); transition: .2s;
    }
    .pf-btn:hover { transform: translateY(-2px); box-shadow: 0 14px 28px -8px var(--a2); }
    .pf-btn-dark { background: #0f172a; box-shadow: 0 10px 24px -10px rgba(15,23,42,.6); }
    .pf-btn-dark:hover { box-shadow: 0 14px 28px -10px rgba(15,23,42,.7); }
</style>
@endpush

@section('content')
@php
    $icon = 'pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-gray-400';
    $startTab = ($errors->has('current_password') || $errors->has('password')) ? 'security' : 'profile';
@endphp

<div class="kt pf space-y-6"
     x-data="{
        tab: '{{ $startTab }}',
        preview: null,
        show: false,
        pw: '',
        get score() {
            let s = 0;
            if (this.pw.length >= 8) s++;
            if (/[A-Z]/.test(this.pw) && /[a-z]/.test(this.pw)) s++;
            if (/\d/.test(this.pw)) s++;
            if (/[^A-Za-z0-9]/.test(this.pw)) s++;
            return s;
        },
        get label() { return ['Terlalu lemah','Lemah','Cukup','Kuat','Sangat kuat'][this.score]; }
     }">

    {{-- Notifikasi --}}
    @if (session('success'))
        <div x-data="{ open: true }" x-init="setTimeout(() => open = false, 4000)" x-show="open" x-transition.opacity.duration.300ms
             class="flex items-center gap-3 rounded-2xl border border-blue-200 bg-blue-50 px-5 py-3.5 text-blue-800">
            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <span class="text-sm font-semibold">{{ session('success') }}</span>
        </div>
    @endif

    {{-- Header profil --}}
    <div class="rounded-3xl bg-white border border-gray-100 shadow-sm overflow-hidden">
        <div class="pf-banner relative h-36 overflow-hidden">
            <div class="pf-grid absolute inset-0"></div>
            <p class="absolute top-5 left-7 text-xs font-semibold tracking-[.2em] uppercase text-blue-200/75">Pengaturan akun</p>
        </div>

        <div class="px-7 pb-6">
            <div class="flex flex-col md:flex-row md:items-end gap-5 -mt-12">

                {{-- Avatar --}}
                <div class="relative shrink-0 w-28 h-28">
                    <img x-show="preview" :src="preview" alt="Preview"
                         class="w-28 h-28 rounded-3xl object-cover ring-4 ring-white shadow-xl">
                    <div x-show="!preview" class="w-28 h-28">
                        @if ($user->photo)
                            <img src="{{ asset('storage/' . $user->photo) }}" alt="Foto profil"
                                 class="w-28 h-28 rounded-3xl object-cover ring-4 ring-white shadow-xl">
                        @else
                            <div class="pf-grad w-28 h-28 rounded-3xl ring-4 ring-white shadow-xl flex items-center justify-center text-4xl font-extrabold text-white">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    <button type="button" title="Ganti foto"
                            @click="tab = 'profile'; $nextTick(() => $refs.photo.click())"
                            class="absolute -bottom-1 -right-1 w-9 h-9 rounded-xl bg-gray-900 text-white flex items-center justify-center ring-4 ring-white hover:scale-105 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.66-.89l.82-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.66.89l.82 1.22a2 2 0 001.66.89H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </button>
                </div>

                {{-- Nama & info --}}
                <div class="flex-1 min-w-0 md:pb-1">
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight truncate">{{ $user->name }}</h1>
                        <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide"
                              style="background: var(--a-soft); color: var(--a-text);">
                            <span class="w-1.5 h-1.5 rounded-full" style="background: var(--a1)"></span>
                            {{ $user->role ?? 'Administrator' }}
                        </span>
                    </div>
                    <p class="text-sm text-gray-500 mt-0.5">{{ $user->email }}</p>
                </div>

                {{-- Statistik kecil --}}
                <div class="flex gap-3 md:pb-1">
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 px-4 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Telepon</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $user->phone ?: '—' }}</p>
                    </div>
                    <div class="rounded-2xl bg-gray-50 border border-gray-100 px-4 py-2.5">
                        <p class="text-[10px] font-bold uppercase tracking-wider text-gray-400">Bergabung</p>
                        <p class="text-sm font-semibold text-gray-800">{{ $user->created_at?->translatedFormat('d M Y') ?? '—' }}</p>
                    </div>
                </div>
            </div>

            {{-- Tab --}}
            <div class="mt-7 inline-flex rounded-2xl bg-gray-100 p-1.5 gap-1">
                <button type="button" @click="tab = 'profile'"
                        :class="tab === 'profile' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                        class="flex items-center gap-2 rounded-xl px-5 py-2 text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profil
                </button>
                <button type="button" @click="tab = 'security'"
                        :class="tab === 'security' ? 'bg-white text-gray-900 shadow-sm' : 'text-gray-500 hover:text-gray-800'"
                        class="flex items-center gap-2 rounded-xl px-5 py-2 text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Keamanan
                </button>
            </div>
        </div>
    </div>

    {{-- Panel: Profil --}}
    <form x-show="tab === 'profile'" x-transition.opacity.duration.200ms
          method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data"
          class="rounded-3xl bg-white border border-gray-100 shadow-sm p-7">
        @csrf
        @method('PUT')

        <div class="mb-6">
            <h3 class="text-lg font-bold text-gray-900">Informasi pribadi</h3>
            <p class="text-sm text-gray-500">Data ini tampil di panel pengelola.</p>
        </div>

        {{-- input file tersembunyi (dipicu tombol kamera / tombol pilih) --}}
        <input type="file" name="photo" accept="image/*" class="hidden" x-ref="photo"
               @change="const f = $event.target.files[0]; preview = f ? URL.createObjectURL(f) : null">

        <div class="flex items-center justify-between gap-4 rounded-2xl border border-dashed border-gray-200 bg-gray-50/70 px-5 py-4">
            <div>
                <p class="text-sm font-semibold text-gray-800">Foto profil</p>
                <p class="text-xs text-gray-500 mt-0.5">JPG, PNG, atau WEBP. Maksimal 2 MB.
                    <span x-show="preview" class="font-semibold" style="color: var(--a-text)">· Foto baru dipilih, klik Simpan.</span>
                </p>
            </div>
            <button type="button" @click="$refs.photo.click()"
                    class="shrink-0 rounded-xl bg-white border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-700 shadow-sm hover:border-gray-300 transition">
                Pilih foto
            </button>
        </div>
        @error('photo') <p class="text-red-600 text-xs mt-2">{{ $message }}</p> @enderror

        <div class="grid md:grid-cols-2 gap-5 mt-6">
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Nama lengkap</label>
                <div class="relative">
                    <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" class="pf-input">
                </div>
                @error('name') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Email</label>
                <div class="relative">
                    <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="pf-input">
                </div>
                @error('email') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">No. Telepon</label>
                <div class="relative">
                    <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.95.68l1.5 4.5a1 1 0 01-.5 1.2l-2.26 1.13a11 11 0 005.52 5.52l1.13-2.26a1 1 0 011.2-.5l4.5 1.5a1 1 0 01.68.95V19a2 2 0 01-2 2h-1C9.72 21 3 14.28 3 6V5z"/></svg>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="08xxxxxxxxxx" class="pf-input">
                </div>
                @error('phone') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-7 pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" class="pf-btn">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                Simpan perubahan
            </button>
        </div>
    </form>

    {{-- Panel: Keamanan --}}
    <form x-show="tab === 'security'" x-cloak x-transition.opacity.duration.200ms
          method="POST" action="{{ route('admin.profile.password') }}"
          class="rounded-3xl bg-white border border-gray-100 shadow-sm p-7">
        @csrf
        @method('PUT')

        <div class="flex items-start justify-between gap-4 mb-6">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Ganti password</h3>
                <p class="text-sm text-gray-500">Gunakan kombinasi huruf besar, kecil, angka, dan simbol.</p>
            </div>
            <button type="button" @click="show = !show" x-text="show ? 'Sembunyikan' : 'Tampilkan'"
                    class="text-xs font-semibold rounded-lg px-3 py-1.5 transition"
                    style="background: var(--a-soft); color: var(--a-text);"></button>
        </div>

        <div class="space-y-5 max-w-2xl">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password saat ini</label>
                <div class="relative">
                    <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <input :type="show ? 'text' : 'password'" name="current_password" placeholder="••••••••" class="pf-input">
                </div>
                @error('current_password') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="grid md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Password baru</label>
                    <div class="relative">
                        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.74 5.74L11 17H9v2H7v2H4v-3l5.26-5.26A6 6 0 1121 9z"/></svg>
                        <input :type="show ? 'text' : 'password'" name="password" x-model="pw" placeholder="Minimal 8 karakter" class="pf-input">
                    </div>
                    @error('password') <p class="text-red-600 text-xs mt-1.5">{{ $message }}</p> @enderror

                    <div x-show="pw.length" x-transition class="mt-2.5">
                        <div class="flex gap-1.5">
                            <template x-for="i in 4" :key="i">
                                <div class="h-1.5 flex-1 rounded-full transition-colors"
                                     :class="i <= score ? (score <= 1 ? 'bg-rose-400' : score == 2 ? 'bg-amber-400' : 'bg-blue-600') : 'bg-gray-200'"></div>
                            </template>
                        </div>
                        <p class="text-xs text-gray-500 mt-1.5" x-text="label"></p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1.5">Konfirmasi password</label>
                    <div class="relative">
                        <svg class="{{ $icon }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.6-1.4a9 9 0 11-12.7-6.4 9 9 0 0112.7 6.4z"/></svg>
                        <input :type="show ? 'text' : 'password'" name="password_confirmation" placeholder="Ulangi password baru" class="pf-input">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-7 pt-6 border-t border-gray-100 flex justify-end">
            <button type="submit" class="pf-btn pf-btn-dark">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                Ubah password
            </button>
        </div>
    </form>
</div>

<style>[x-cloak]{display:none !important}</style>
@endsection