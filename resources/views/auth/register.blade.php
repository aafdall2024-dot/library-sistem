<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota — DalzSistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['Newsreader', 'Georgia', 'serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-feature-settings: "liga", "kern"; }
        .field:focus-within label { color: #0a2a63; }
    </style>
</head>

<body class="h-full bg-[#fafaff] text-slate-700 antialiased">

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Panel kiri: kartu anggota (datar, seperti kartu katalog perpustakaan) -->
        <aside class="hidden lg:flex lg:w-[46%] xl:w-1/2 lg:sticky lg:top-3 lg:self-start lg:h-[calc(100vh-1.5rem)] relative overflow-hidden bg-[#0a2a63] text-white p-10 xl:p-12 flex-col justify-between m-3 rounded-[2rem] isolate">
            <!-- Bentuk datar sebagai penambah kedalaman -->
            <div class="absolute -right-28 -top-28 w-[26rem] h-[26rem] rounded-full bg-[#0e3680]" aria-hidden="true"></div>
            <div class="absolute -left-20 bottom-24 w-64 h-64 rounded-full bg-[#082256]" aria-hidden="true"></div>

            <!-- Atas: logo -->
            <div class="relative z-10">
                <a href="{{ url('/') }}" class="flex items-center gap-2.5 w-fit">
                    <span class="w-9 h-9 rounded-full bg-white text-[#0a2a63] grid place-items-center font-extrabold">L</span>
                    <span class="font-extrabold tracking-tight text-lg">DalzSistem</span>
                </a>
            </div>

            <!-- Tengah: tumpukan kartu anggota -->
            <div class="relative z-10 flex-1 flex items-center justify-center py-8">
                <div class="relative w-full max-w-[22rem]">
                    <div class="absolute inset-0 rounded-2xl bg-[#8fb0e8] -rotate-[6deg] translate-y-2" aria-hidden="true"></div>
                    <div class="absolute inset-0 rounded-2xl bg-[#c6d8f5] rotate-[3.5deg] translate-y-1" aria-hidden="true"></div>

                    <div class="relative aspect-[1.6] -rotate-[1.5deg] rounded-2xl bg-[#f7f9fd] text-slate-900 p-6 flex flex-col justify-between shadow-[0_28px_40px_-24px_rgba(0,0,0,.55)]">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-[#0a2a63] text-white grid place-items-center text-[11px] font-extrabold">L</span>
                                <span class="text-sm font-extrabold tracking-tight text-[#0a2a63]">DalzSistem</span>
                            </div>
                            <span class="text-xs text-slate-500">Kartu anggota</span>
                        </div>

                        <div class="space-y-3.5">
                            <div>
                                <p class="text-[11px] text-slate-500">Nama</p>
                                <p id="cardName" class="font-serif text-2xl leading-tight truncate border-b border-slate-300 pb-1.5 text-slate-300">Nama Anda</p>
                            </div>
                            <div>
                                <p class="text-[11px] text-slate-500">Email</p>
                                <p id="cardEmail" class="text-sm truncate border-b border-slate-300 pb-1.5 text-slate-300">nama@email.com</p>
                            </div>
                        </div>

                        <div class="flex items-end justify-between">
                            <div>
                                <p class="text-[11px] text-slate-500">Bergabung</p>
                                <p class="text-sm font-semibold">{{ date('Y') }}</p>
                            </div>
                            <svg class="h-8 w-24 text-[#0a2a63]" viewBox="0 0 112 36" fill="currentColor" aria-hidden="true">
                                <rect x="0" width="3" height="36"/><rect x="6" width="1.5" height="36"/><rect x="10" width="4" height="36"/><rect x="17" width="1.5" height="36"/><rect x="21" width="3" height="36"/><rect x="27" width="1.5" height="36"/><rect x="31" width="5" height="36"/><rect x="39" width="1.5" height="36"/><rect x="43" width="3" height="36"/><rect x="49" width="4" height="36"/><rect x="56" width="1.5" height="36"/><rect x="60" width="3" height="36"/><rect x="66" width="1.5" height="36"/><rect x="70" width="5" height="36"/><rect x="78" width="1.5" height="36"/><rect x="82" width="3" height="36"/><rect x="88" width="4" height="36"/><rect x="95" width="1.5" height="36"/><rect x="99" width="3" height="36"/><rect x="105" width="1.5" height="36"/><rect x="109" width="3" height="36"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bawah: judul + manfaat -->
            <div class="relative z-10">
                <h1 class="font-serif font-normal text-4xl xl:text-5xl leading-[1.08] tracking-tight max-w-md">
                    Satu akun untuk semua kebutuhan baca Anda.
                </h1>
                <ul class="mt-6 max-w-md text-sm text-blue-100/90 divide-y divide-white/15 border-y border-white/15">
                    <li class="py-2.5">Pinjam buku fisik</li>
                    <li class="py-2.5">Baca berkas digital</li>
                    <li class="py-2.5">Cek lokasi rak</li>
                </ul>
                <p class="mt-6 text-xs text-white/50">&copy; {{ date('Y') }} DalzSistem. Sistem Informasi Perpustakaan.</p>
            </div>
        </aside>

        <!-- Panel kanan: form -->
        <main class="flex-1 flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md">

                <!-- Logo mobile -->
                <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2.5 mb-10 w-fit">
                    <span class="w-9 h-9 rounded-full bg-[#0a2a63] text-white grid place-items-center font-extrabold">L</span>
                    <span class="font-extrabold tracking-tight text-slate-900 text-lg">Dalz<span class="text-[#0a2a63]">Sistem</span></span>
                </a>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-slate-900 tracking-[-0.03em]">Buat akun anggota</h2>
                <p class="text-slate-500 mt-2">Isi data berikut. Anda bisa langsung meminjam setelah masuk.</p>

                @if ($errors->any())
                    <div role="alert" class="mt-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <p class="font-bold mb-1">Pendaftaran belum berhasil</p>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-8 space-y-5" action="{{ route('register') }}" method="POST">
                    @csrf

                    <!-- Nama -->
                    <div class="field">
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5 transition">Nama lengkap</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                   class="w-full pl-12 pr-4 py-3.5 bg-white border @error('name') border-rose-300 @else border-slate-200 @enderror rounded-2xl text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                                   placeholder="Nama sesuai identitas">
                        </div>
                        @error('name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div class="field">
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5 transition">Alamat email</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                   class="w-full pl-12 pr-4 py-3.5 bg-white border @error('email') border-rose-300 @else border-slate-200 @enderror rounded-2xl text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                                   placeholder="nama@email.com">
                        </div>
                        @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Kata sandi -->
                    <div class="field">
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5 transition">Kata sandi</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                            <input id="password" type="password" name="password" required autocomplete="new-password" minlength="8"
                                   class="w-full pl-12 pr-12 py-3.5 bg-white border @error('password') border-rose-300 @else border-slate-200 @enderror rounded-2xl text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                                   placeholder="Minimal 8 karakter">
                            <button type="button" data-toggle="password" aria-label="Tampilkan kata sandi" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                        </div>

                        <!-- Indikator kekuatan -->
                        <div class="mt-2.5 flex items-center gap-3" aria-live="polite">
                            <div class="flex-1 grid grid-cols-4 gap-1.5">
                                <span class="bar h-1.5 rounded-full bg-slate-200 transition-colors"></span>
                                <span class="bar h-1.5 rounded-full bg-slate-200 transition-colors"></span>
                                <span class="bar h-1.5 rounded-full bg-slate-200 transition-colors"></span>
                                <span class="bar h-1.5 rounded-full bg-slate-200 transition-colors"></span>
                            </div>
                            <span id="strengthLabel" class="text-xs font-semibold text-slate-400 w-16 text-right">&nbsp;</span>
                        </div>
                        @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Konfirmasi -->
                    <div class="field">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5 transition">Ulangi kata sandi</label>
                        <div class="relative">
                            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full pl-12 pr-12 py-3.5 bg-white border border-slate-200 rounded-2xl text-sm text-slate-900 placeholder-slate-400 shadow-sm focus:outline-none focus:border-blue-500 focus:ring-4 focus:ring-blue-100 transition"
                                   placeholder="Ketik ulang kata sandi">
                            <button type="button" data-toggle="password_confirmation" aria-label="Tampilkan kata sandi" class="absolute right-3 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-full text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                        </div>
                        <p id="matchMsg" class="mt-1.5 text-xs h-4" aria-live="polite"></p>
                    </div>

                    <button type="submit" class="w-full py-4 rounded-2xl bg-[#0a2a63] hover:bg-[#071d46] text-white font-bold text-sm transition active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-blue-900/20">
                        Daftar sebagai anggota
                    </button>
                </form>

                <p class="mt-8 text-center text-sm text-slate-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#0a2a63] hover:underline">Masuk</a>
                </p>

                <div class="mt-6 pt-6 border-t border-slate-200 text-center">
                    <a href="{{ url('/') }}" class="text-sm font-semibold text-slate-500 hover:text-slate-900 transition">&larr; Kembali ke beranda</a>
                </div>
            </div>
        </main>
    </div>

    <script>
        // Tampilkan / sembunyikan kata sandi
        document.querySelectorAll('[data-toggle]').forEach(btn => {
            btn.addEventListener('click', () => {
                const input = document.getElementById(btn.dataset.toggle);
                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            });
        });

        // Kekuatan kata sandi
        const pw = document.getElementById('password');
        const confirmPw = document.getElementById('password_confirmation');
        const bars = document.querySelectorAll('.bar');
        const label = document.getElementById('strengthLabel');
        const matchMsg = document.getElementById('matchMsg');
        const levels = [
            { text: 'Lemah', color: 'bg-rose-500', cls: 'text-rose-500' },
            { text: 'Cukup', color: 'bg-amber-500', cls: 'text-amber-500' },
            { text: 'Baik', color: 'bg-sky-500', cls: 'text-sky-500' },
            { text: 'Kuat', color: 'bg-emerald-500', cls: 'text-emerald-500' },
        ];
        const colorClasses = levels.map(l => l.color);
        const textClasses = levels.map(l => l.cls);

        function score(v) {
            let s = 0;
            if (v.length >= 8) s++;
            if (/[a-z]/.test(v) && /[A-Z]/.test(v)) s++;
            if (/\d/.test(v)) s++;
            if (/[^A-Za-z0-9]/.test(v) || v.length >= 12) s++;
            return s;
        }

        function updateStrength() {
            const v = pw.value;
            bars.forEach(b => { b.classList.remove(...colorClasses); b.classList.add('bg-slate-200'); });
            label.classList.remove(...textClasses, 'text-slate-400');
            if (!v) { label.innerHTML = '&nbsp;'; label.classList.add('text-slate-400'); return; }
            const s = Math.max(1, score(v));
            const lvl = levels[s - 1];
            bars.forEach((b, i) => { if (i < s) { b.classList.remove('bg-slate-200'); b.classList.add(lvl.color); } });
            label.textContent = lvl.text;
            label.classList.add(lvl.cls);
        }

        function updateMatch() {
            if (!confirmPw.value) { matchMsg.textContent = ''; return; }
            const ok = pw.value === confirmPw.value;
            matchMsg.textContent = ok ? 'Kata sandi cocok' : 'Kata sandi belum sama';
            matchMsg.className = 'mt-1.5 text-xs h-4 ' + (ok ? 'text-emerald-600' : 'text-rose-600');
        }

        pw.addEventListener('input', () => { updateStrength(); updateMatch(); });
        confirmPw.addEventListener('input', updateMatch);

        // Kartu anggota: nama dan email ikut terisi saat mengetik
        function bindCard(inputId, targetId, fallback, filledClass) {
            const input = document.getElementById(inputId);
            const target = document.getElementById(targetId);
            if (!input || !target) return;
            const sync = () => {
                const v = input.value.trim();
                target.textContent = v || fallback;
                target.classList.toggle('text-slate-300', !v);
                target.classList.toggle(filledClass, !!v);
            };
            input.addEventListener('input', sync);
            sync();
        }
        bindCard('name', 'cardName', 'Nama Anda', 'text-[#0a2a63]');
        bindCard('email', 'cardEmail', 'nama@email.com', 'text-slate-700');
    </script>
</body>

</html>