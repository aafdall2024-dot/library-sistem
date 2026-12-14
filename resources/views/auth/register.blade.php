<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota — Perpustkaan Digital</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { 
                extend: { 
                    fontFamily: { 
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'] 
                    } 
                } 
            }
        }
    </script>
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background-color: #f4f6ff;
        }
        .field:focus-within label { color: #2563eb; }
    </style>
</head>

<body class="min-h-screen text-slate-900 antialiased relative overflow-x-hidden flex flex-col justify-between selection:bg-blue-600 selection:text-white">

    <!-- Elemen Glow Latar Belakang ala SaaS (Senada dengan halaman Login) -->
    <div class="absolute top-0 left-1/4 w-[500px] h-[500px] bg-sky-200/50 rounded-full blur-[120px] pointer-events-none -z-10"></div>
    <div class="absolute top-1/3 right-10 w-[450px] h-[450px] bg-indigo-200/40 rounded-full blur-[130px] pointer-events-none -z-10"></div>
    <div class="absolute bottom-10 left-10 w-[400px] h-[400px] bg-pink-200/30 rounded-full blur-[120px] pointer-events-none -z-10"></div>

    <!-- Pattern Titik Halus -->
    <div class="absolute inset-0 bg-[radial-gradient(#cbd5e1_1px,transparent_1px)] [background-size:24px_24px] opacity-60 pointer-events-none -z-10"></div>

   <!-- Navbar melayang -->
<header class="fixed top-4 inset-x-0 z-50 px-4">
    <nav class="max-w-5xl mx-auto h-14 pl-3 pr-2 flex items-center justify-between rounded-full bg-white/70 backdrop-blur-xl border border-white/80 shadow-lg shadow-indigo-900/5 ring-1 ring-slate-900/5">
        <a href="#beranda" class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-full bg-slate-900 text-white grid place-items-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </span>
            <span class="font-extrabold tracking-tight text-slate-900">Perpustakaan<span class="text-indigo-600">Digital</span></span>
        </a>

            <div class="flex items-center gap-4 text-sm">
                <a href="{{ url('/') }}" class="hidden sm:inline-block font-semibold text-slate-600 hover:text-slate-900 transition">Beranda</a>
                <a href="{{ route('login') }}" class="px-5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm transition shadow-md shadow-slate-900/10">
                    Masuk
                </a>
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-6xl grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <!-- Panel Kiri: Kartu Anggota Interaktif & Hero Modern -->
            <div class="hidden lg:flex lg:col-span-6 flex-col justify-center space-y-8 pr-4">
                
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-slate-200 shadow-sm text-xs font-semibold text-slate-700">
                        <span class="px-2 py-0.5 rounded-full bg-blue-600 text-white font-bold text-[11px]">Keanggotaan</span>
                        <span>Satu akun untuk semua akses</span>
                    </div>

                    <h1 class="text-4xl xl:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                        Satu akun untuk semua <br><span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-pink-500 bg-clip-text text-transparent">kebutuhan baca Anda.</span>
                    </h1>

                    <p class="text-slate-600 text-base leading-relaxed font-medium">
                        Nikmati kemudahan meminjam buku fisik, melacak lokasi rak secara real-time, hingga membaca koleksi berkas digital langsung dari perangkat Anda.
                    </p>
                </div>

                <!-- Preview Kartu Anggota Interaktif -->
                <div class="relative w-full max-w-[24rem]">
                    <div class="absolute inset-0 rounded-3xl bg-blue-200/60 -rotate-[4deg] translate-y-3 blur-sm" aria-hidden="true"></div>
                    <div class="absolute inset-0 rounded-3xl bg-indigo-200/50 rotate-[2deg] translate-y-1.5" aria-hidden="true"></div>

                    <div class="relative aspect-[1.58] -rotate-[1deg] rounded-3xl bg-white/95 backdrop-blur-md border border-slate-200/80 text-slate-900 p-6 flex flex-col justify-between shadow-[0_20px_50px_rgba(15,23,42,0.1)]">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-7 h-7 rounded-full bg-slate-900 text-white grid place-items-center text-xs font-extrabold">L</span>
                                <span class="text-xs font-extrabold tracking-tight text-slate-900">Dalz<span class="text-blue-600">Sistem</span></span>
                            </div>
                            <span class="text-[11px] font-semibold text-slate-400 bg-slate-100 px-2.5 py-1 rounded-full">Kartu Anggota</span>
                        </div>

                        <div class="space-y-3 my-2">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Nama Anggota</p>
                                <p id="cardName" class="font-bold text-lg leading-tight truncate text-slate-300">Nama Anda</p>
                            </div>
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email Terdaftar</p>
                                <p id="cardEmail" class="text-xs font-medium truncate text-slate-300">nama@email.com</p>
                            </div>
                        </div>

                        <div class="flex items-end justify-between pt-2 border-t border-slate-100">
                            <div>
                                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Bergabung</p>
                                <p class="text-xs font-bold text-slate-800">{{ date('Y') }}</p>
                            </div>
                            <svg class="h-6 w-20 text-slate-800" viewBox="0 0 112 36" fill="currentColor" aria-hidden="true">
                                <rect x="0" width="3" height="36"/><rect x="6" width="1.5" height="36"/><rect x="10" width="4" height="36"/><rect x="17" width="1.5" height="36"/><rect x="21" width="3" height="36"/><rect x="27" width="1.5" height="36"/><rect x="31" width="5" height="36"/><rect x="39" width="1.5" height="36"/><rect x="43" width="3" height="36"/><rect x="49" width="4" height="36"/><rect x="56" width="1.5" height="36"/><rect x="60" width="3" height="36"/><rect x="66" width="1.5" height="36"/><rect x="70" width="5" height="36"/><rect x="78" width="1.5" height="36"/><rect x="82" width="3" height="36"/><rect x="88" width="4" height="36"/><rect x="95" width="1.5" height="36"/><rect x="99" width="3" height="36"/><rect x="105" width="1.5" height="36"/><rect x="109" width="3" height="36"/>
                            </svg>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Panel Kanan: Kartu Form Pendaftaran -->
            <div class="lg:col-span-6">
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl border border-white shadow-[0_20px_50px_rgba(15,23,42,0.07)] p-7 sm:p-10 max-w-md mx-auto">
                    
                    <!-- Logo mobile -->
                    <a href="{{ url('/') }}" class="lg:hidden flex items-center gap-2.5 mb-8 w-fit">
                        <span class="w-8 h-8 rounded-full bg-slate-900 text-white grid place-items-center font-bold text-sm">L</span>
                        <span class="font-extrabold tracking-tight text-slate-900 text-base">Dalz<span class="text-blue-600">Sistem</span></span>
                    </a>

                    <div>
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Buat akun anggota</h2>
                        <p class="text-sm text-slate-500 mt-1.5 font-medium">Isi data di bawah ini untuk mulai meminjam buku.</p>
                    </div>

                    @if ($errors->any())
                        <div role="alert" class="mt-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                            <p class="font-bold mb-1">Pendaftaran belum berhasil</p>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="mt-6 space-y-4" action="{{ route('register') }}" method="POST">
                        @csrf

                        <!-- Nama -->
                        <div class="field">
                            <label for="name" class="block text-xs font-bold text-slate-700 mb-1.5 transition">Nama lengkap</label>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" required autocomplete="name"
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50/80 focus:bg-white border @error('name') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                       placeholder="Nama sesuai identitas">
                            </div>
                            @error('name') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Email -->
                        <div class="field">
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5 transition">Alamat email</label>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                       class="w-full pl-11 pr-4 py-3 bg-slate-50/80 focus:bg-white border @error('email') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                       placeholder="nama@email.com">
                            </div>
                            @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <!-- Kata sandi -->
                        <div class="field">
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5 transition">Kata sandi</label>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                                <input id="password" type="password" name="password" required autocomplete="new-password" minlength="8"
                                       class="w-full pl-11 pr-11 py-3 bg-slate-50/80 focus:bg-white border @error('password') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                       placeholder="Minimal 8 karakter">
                                <button type="button" data-toggle="password" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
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
                            <label for="password_confirmation" class="block text-xs font-bold text-slate-700 mb-1.5 transition">Ulangi kata sandi</label>
                            <div class="relative">
                                <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                       class="w-full pl-11 pr-11 py-3 bg-slate-50/80 focus:bg-white border border-slate-200 rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                       placeholder="Ketik ulang kata sandi">
                                <button type="button" data-toggle="password_confirmation" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </button>
                            </div>
                            <p id="matchMsg" class="mt-1.5 text-xs h-4 font-medium" aria-live="polite"></p>
                        </div>

                        <button type="submit" class="w-full py-3.5 mt-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-lg shadow-slate-900/15 transition active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-slate-900/20">
                            Daftar sebagai anggota
                        </button>
                    </form>

                    <p class="mt-6 text-center text-xs text-slate-500 font-medium">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-blue-600 hover:underline">Masuk</a>
                    </p>

                    <div class="mt-6 pt-5 border-t border-slate-100 text-center">
                        <a href="{{ url('/') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 transition">&larr; Kembali ke beranda</a>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- Footer -->
    <footer class="py-5 text-center text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} DalzSistem. Sistem Informasi Perpustakaan.
    </footer>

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
            matchMsg.className = 'mt-1.5 text-xs h-4 font-medium ' + (ok ? 'text-emerald-600' : 'text-rose-600');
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
        bindCard('name', 'cardName', 'Nama Anda', 'text-slate-900');
        bindCard('email', 'cardEmail', 'nama@email.com', 'text-slate-700');
    </script>
</body>

</html>