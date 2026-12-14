<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Perpustkaan Digital</title>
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
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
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
    </style>
</head>

<body class="min-h-screen text-slate-900 antialiased relative overflow-x-hidden flex flex-col justify-between selection:bg-blue-600 selection:text-white">

    <!-- Elemen Glow Latar Belakang ala SaaS (Meniru Beranda) -->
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
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-semibold text-xs sm:text-sm transition shadow-md shadow-slate-900/10">
                        Daftar anggota
                    </a>
                @endif
            </div>
        </nav>
    </header>

    <!-- Konten Utama -->
    <main class="flex-1 flex items-center justify-center px-4 py-10">
        <div class="w-full max-w-5xl grid lg:grid-cols-12 gap-8 lg:gap-12 items-center">

            <!-- Kiri: Hero & Preview Fitur -->
            <div class="hidden lg:block lg:col-span-6 space-y-6 pr-4">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white/90 border border-slate-200 shadow-sm text-xs font-semibold text-slate-700">
                    <span class="px-2 py-0.5 rounded-full bg-emerald-500 text-white font-bold text-[11px]">Akses Cepat</span>
                    <span>Koleksi fisik & digital terintegrasi</span>
                </div>

                <h1 class="text-4xl xl:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                    Temukan dunia di <br><span class="bg-gradient-to-r from-blue-600 via-indigo-600 to-pink-500 bg-clip-text text-transparent">setiap halaman.</span>
                </h1>

                <p class="text-slate-600 text-base leading-relaxed font-medium">
                    Masuk ke akun anggota Anda untuk meminjam buku, memantau status pengembalian, dan membaca berkas digital langsung dari perangkat Anda.
                </p>

                <!-- Floating Feature Cards -->
                <div class="grid grid-cols-2 gap-4 pt-2">
                    <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl border border-slate-200/80 shadow-[0_10px_25px_rgba(15,23,42,0.04)] flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 grid place-items-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Tersedia di rak</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Cek lokasi real-time</p>
                        </div>
                    </div>

                    <div class="bg-white/90 backdrop-blur-md p-4 rounded-2xl border border-slate-200/80 shadow-[0_10px_25px_rgba(15,23,42,0.04)] flex items-center gap-3.5">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 grid place-items-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <p class="text-xs font-bold text-slate-900">Baca online</p>
                            <p class="text-[11px] text-slate-500 mt-0.5">Akses e-book instan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kanan: Kartu Form Login -->
            <div class="lg:col-span-6">
                <div class="bg-white/90 backdrop-blur-xl rounded-3xl border border-white shadow-[0_20px_50px_rgba(15,23,42,0.07)] p-7 sm:p-10 max-w-md mx-auto">
                    
                    <div class="text-center">
                        <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Selamat datang kembali</h2>
                        <p class="text-sm text-slate-500 mt-2 font-medium">Masukkan email dan kata sandi untuk mengakses akun Anda.</p>
                    </div>

                    @if (session('status'))
                        <div role="status" class="mt-6 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div role="alert" class="mt-6 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                            <p class="font-bold mb-1">Masuk belum berhasil</p>
                            <ul class="list-disc list-inside space-y-0.5 text-rose-600">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="mt-7 space-y-4" action="{{ route('login') }}" method="POST">
                        @csrf

                        <div>
                            <label for="email" class="block text-xs font-bold text-slate-700 mb-1.5">Email</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   class="w-full px-4 py-3 bg-slate-50/80 focus:bg-white border @error('email') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                   placeholder="nama@email.com">
                            @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-xs font-bold text-slate-700 mb-1.5">Kata sandi</label>
                            <div class="relative">
                                <input id="password" type="password" name="password" required autocomplete="current-password"
                                       class="w-full pl-4 pr-11 py-3 bg-slate-50/80 focus:bg-white border @error('password') border-rose-300 @else border-slate-200 @enderror rounded-xl text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-600 focus:ring-4 focus:ring-blue-600/10 transition"
                                       placeholder="Masukkan kata sandi">
                                <button type="button" id="togglePw" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition">
                                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </button>
                            </div>
                            <p id="capsMsg" class="hidden mt-1.5 text-xs font-medium text-amber-600" aria-live="polite">Caps Lock sedang aktif.</p>
                            @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex items-center justify-between text-xs pt-1">
                            <label class="flex items-center gap-2 cursor-pointer text-slate-600 font-semibold">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-slate-900 focus:ring-blue-600">
                                Ingat saya
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="font-bold text-blue-600 hover:text-blue-700">Lupa kata sandi?</a>
                            @endif
                        </div>

                        <button type="submit" class="w-full py-3.5 mt-2 rounded-full bg-slate-900 hover:bg-slate-800 text-white font-bold text-sm shadow-lg shadow-slate-900/15 transition active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-slate-900/20">
                            Masuk ke akun
                        </button>
                    </form>

                    <div class="mt-6 flex items-center gap-3 text-xs text-slate-400 font-medium">
                        <span class="flex-1 h-px bg-slate-200"></span>
                        <span>atau</span>
                        <span class="flex-1 h-px bg-slate-200"></span>
                    </div>

                    <a href="{{ url('/') }}" class="mt-5 flex items-center justify-center gap-2 w-full py-3 rounded-full bg-white hover:bg-slate-50 border border-slate-200 text-xs sm:text-sm font-bold text-slate-700 transition shadow-sm">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                        Lihat katalog tanpa masuk
                    </a>

                    @if (Route::has('register'))
                        <p class="mt-6 text-center text-xs text-slate-500 font-medium">
                            Belum punya akun?
                            <a href="{{ route('register') }}" class="font-bold text-blue-600 hover:underline">Daftar anggota</a>
                        </p>
                    @endif
                </div>
            </div>

        </div>
    </main>

    <!-- Footer minimalis -->
    <footer class="py-5 text-center text-xs text-slate-400 font-medium">
        &copy; {{ date('Y') }} DalzSistem. Sistem Informasi Perpustakaan.
    </footer>

    <script>
        const pw = document.getElementById('password');
        const toggle = document.getElementById('togglePw');
        toggle.addEventListener('click', () => {
            const show = pw.type === 'password';
            pw.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
        });

        const caps = document.getElementById('capsMsg');
        const checkCaps = e => { if (e.getModifierState) caps.classList.toggle('hidden', !e.getModifierState('CapsLock')); };
        pw.addEventListener('keydown', checkCaps);
        pw.addEventListener('keyup', checkCaps);
        pw.addEventListener('blur', () => caps.classList.add('hidden'));
    </script>
</body>

</html>