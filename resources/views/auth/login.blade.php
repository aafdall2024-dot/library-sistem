<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — DalzSistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,400;6..72,500&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], serif: ['Newsreader', 'Georgia', 'serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-feature-settings: "liga", "kern"; }
    </style>
</head>

<body class="h-full bg-white text-slate-800 antialiased">

    <div class="min-h-screen grid lg:grid-cols-2">

        <!-- Kiri: ilustrasi modern -->
        <aside class="hidden lg:block relative lg:sticky lg:top-0 lg:h-screen overflow-hidden bg-[#0a1b4d] text-white">
            <!-- Ilustrasi buku terbuka (tampil jika foto belum ada) -->
            <svg viewBox="0 0 600 900" preserveAspectRatio="xMidYMid slice" class="absolute inset-0 w-full h-full" aria-hidden="true">
            <defs>
            <linearGradient id="bg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#0a1b4d"/>
            <stop offset=".55" stop-color="#1b3fa8"/>
            <stop offset="1" stop-color="#0b2a6f"/>
            </linearGradient>
            <radialGradient id="o1" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#38d0ff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#38d0ff" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="o2" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#8b6cff" stop-opacity=".5"/>
            <stop offset="1" stop-color="#8b6cff" stop-opacity="0"/>
            </radialGradient>
            <radialGradient id="o3" cx="50%" cy="50%" r="50%">
            <stop offset="0" stop-color="#2e7bff" stop-opacity=".6"/>
            <stop offset="1" stop-color="#2e7bff" stop-opacity="0"/>
            </radialGradient>
            <linearGradient id="pg" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffffff"/>
            <stop offset="1" stop-color="#bcd4ff"/>
            </linearGradient>
            <linearGradient id="pgR" x1="1" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ffffff"/>
            <stop offset="1" stop-color="#a9c7ff"/>
            </linearGradient>
            <linearGradient id="beam" x1="0" y1="1" x2="0" y2="0">
            <stop offset="0" stop-color="#9fd8ff" stop-opacity=".55"/>
            <stop offset="1" stop-color="#9fd8ff" stop-opacity="0"/>
            </linearGradient>
            <linearGradient id="card" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#ffffff" stop-opacity=".22"/>
            <stop offset="1" stop-color="#ffffff" stop-opacity=".06"/>
            </linearGradient>
            <pattern id="dots" width="26" height="26" patternUnits="userSpaceOnUse">
            <circle cx="2" cy="2" r="1.3" fill="#fff" opacity=".22"/>
            </pattern>
            <linearGradient id="fade" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#fff"/>
            <stop offset="1" stop-color="#fff" stop-opacity="0"/>
            </linearGradient>
            <mask id="dm">
            <rect width="600" height="560" fill="url(#fade)"/>
            </mask>
            </defs>
            <rect width="600" height="900" fill="url(#bg)"/>
            <rect width="600" height="900" fill="url(#dots)" mask="url(#dm)"/>
            <circle cx="500" cy="150" r="230" fill="url(#o1)"/>
            <circle cx="60" cy="720" r="260" fill="url(#o2)"/>
            <circle cx="300" cy="470" r="300" fill="url(#o3)"/>
            <circle cx="300" cy="700" r="130" fill="none" stroke="#fff" stroke-opacity="0.18" stroke-width="1.2"/>
            <circle cx="300" cy="700" r="200" fill="none" stroke="#fff" stroke-opacity="0.13" stroke-width="1.2"/>
            <circle cx="300" cy="700" r="280" fill="none" stroke="#fff" stroke-opacity="0.1" stroke-width="1.2"/>
            <circle cx="300" cy="700" r="370" fill="none" stroke="#fff" stroke-opacity="0.07" stroke-width="1.2"/>
            <circle cx="300" cy="700" r="470" fill="none" stroke="#fff" stroke-opacity="0.05" stroke-width="1.2"/>
            <path d="M232 650 L150 300 L450 300 L368 650 Z" fill="url(#beam)" opacity=".7"/>
            <g transform="translate(34 170) rotate(-8)">
            <rect width="150" height="96" rx="14" fill="url(#card)" stroke="#fff" stroke-opacity=".28"/>
            <circle cx="18" cy="20" r="7" fill="#7fe0ff" opacity=".9"/>
            <rect x="32" y="15" width="68" height="6" rx="3" fill="#fff" opacity=".8"/>
            <rect x="32" y="25" width="45" height="4" rx="2" fill="#fff" opacity=".4"/>
            <rect x="18" y="44" width="114" height="4" rx="2" fill="#fff" opacity=".28"/>
            <rect x="18" y="56" width="84" height="4" rx="2" fill="#fff" opacity=".28"/>
            </g>
            <g transform="translate(430 250) rotate(7)">
            <rect width="132" height="92" rx="14" fill="url(#card)" stroke="#fff" stroke-opacity=".28"/>
            <circle cx="18" cy="20" r="7" fill="#7fe0ff" opacity=".9"/>
            <rect x="32" y="15" width="59" height="6" rx="3" fill="#fff" opacity=".8"/>
            <rect x="32" y="25" width="40" height="4" rx="2" fill="#fff" opacity=".4"/>
            <rect x="18" y="44" width="96" height="4" rx="2" fill="#fff" opacity=".28"/>
            <rect x="18" y="56" width="66" height="4" rx="2" fill="#fff" opacity=".28"/>
            </g>
            <g transform="translate(412 520) rotate(-6)">
            <rect width="128" height="84" rx="14" fill="url(#card)" stroke="#fff" stroke-opacity=".28"/>
            <circle cx="18" cy="20" r="7" fill="#7fe0ff" opacity=".9"/>
            <rect x="32" y="15" width="58" height="6" rx="3" fill="#fff" opacity=".8"/>
            <rect x="32" y="25" width="38" height="4" rx="2" fill="#fff" opacity=".4"/>
            <rect x="18" y="44" width="92" height="4" rx="2" fill="#fff" opacity=".28"/>
            </g>
            <g transform="translate(38 520) rotate(6)">
            <rect width="126" height="84" rx="14" fill="url(#card)" stroke="#fff" stroke-opacity=".28"/>
            <circle cx="18" cy="20" r="7" fill="#7fe0ff" opacity=".9"/>
            <rect x="32" y="15" width="57" height="6" rx="3" fill="#fff" opacity=".8"/>
            <rect x="32" y="25" width="38" height="4" rx="2" fill="#fff" opacity=".4"/>
            <rect x="18" y="44" width="90" height="4" rx="2" fill="#fff" opacity=".28"/>
            </g>
            <path d="M120 101 Q120 110 129 110 Q120 110 120 119 Q120 110 111 110 Q120 110 120 101Z" fill="#fff" opacity="0.9"/>
            <path d="M520 74 Q520 80 526 80 Q520 80 520 86 Q520 80 514 80 Q520 80 520 74Z" fill="#fff" opacity="0.8"/>
            <path d="M560 412 Q560 420 568 420 Q560 420 560 428 Q560 420 552 420 Q560 420 560 412Z" fill="#fff" opacity="0.8"/>
            <path d="M70 404 Q70 410 76 410 Q70 410 70 416 Q70 410 64 410 Q70 410 70 404Z" fill="#fff" opacity="0.7"/>
            <path d="M250 55 Q250 60 255 60 Q250 60 250 65 Q250 60 245 60 Q250 60 250 55Z" fill="#fff" opacity="0.7"/>
            <path d="M330 604 Q330 610 336 610 Q330 610 330 616 Q330 610 324 610 Q330 610 330 604Z" fill="#fff" opacity="0.7"/>
            <path d="M190 635 Q190 640 195 640 Q190 640 190 645 Q190 640 185 640 Q190 640 190 635Z" fill="#fff" opacity="0.6"/>
            <circle cx="271" cy="387" r="1.6" fill="#fff" opacity="0.8"/>
            <circle cx="552" cy="49" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="63" cy="180" r="1" fill="#fff" opacity="0.6"/>
            <circle cx="490" cy="272" r="1.2" fill="#fff" opacity="0.8"/>
            <circle cx="114" cy="607" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="231" cy="437" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="408" cy="183" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="465" cy="149" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="15" cy="234" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="180" cy="316" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="562" cy="229" r="1" fill="#fff" opacity="0.8"/>
            <circle cx="211" cy="412" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="379" cy="444" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="280" cy="86" r="1.2" fill="#fff" opacity="0.6"/>
            <circle cx="13" cy="630" r="1.6" fill="#fff" opacity="0.8"/>
            <circle cx="356" cy="87" r="1.2" fill="#fff" opacity="0.6"/>
            <circle cx="323" cy="512" r="1.6" fill="#fff" opacity="0.6"/>
            <circle cx="199" cy="512" r="1.2" fill="#fff" opacity="0.8"/>
            <circle cx="190" cy="78" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="376" cy="433" r="1" fill="#fff" opacity="0.8"/>
            <circle cx="438" cy="394" r="1.2" fill="#fff" opacity="0.8"/>
            <circle cx="19" cy="483" r="1" fill="#fff" opacity="0.8"/>
            <circle cx="195" cy="221" r="1" fill="#fff" opacity="0.4"/>
            <circle cx="483" cy="372" r="1.6" fill="#fff" opacity="0.6"/>
            <circle cx="547" cy="276" r="1.2" fill="#fff" opacity="0.4"/>
            <circle cx="386" cy="322" r="1" fill="#fff" opacity="0.6"/>
            <g transform="translate(0 -55)">
            <path d="M300 834 C250 796 160 790 66 816 L66 800 L66 716 L80 712 L80 802 C170 778 250 786 300 822 C350 786 430 778 520 802 L520 712 L534 716 L534 816 C440 790 350 796 300 834Z" fill="#06194a" opacity=".85"/>
            <path d="M300 740 C250 710 170 698 80 722 L80 812 C170 788 250 796 300 832 Z" fill="url(#pg)" opacity="0.35"/>
            <path d="M300 740 C350 710 430 698 520 722 L520 812 C430 788 350 796 300 832 Z" fill="url(#pgR)" opacity="0.35"/>
            <path d="M300 735 C250 705 170 693 80 717 L80 807 C170 783 250 791 300 827 Z" fill="url(#pg)" opacity="0.6"/>
            <path d="M300 735 C350 705 430 693 520 717 L520 807 C430 783 350 791 300 827 Z" fill="url(#pgR)" opacity="0.6"/>
            <path d="M300 730 C250 700 170 688 80 712 L80 802 C170 778 250 786 300 822 Z" fill="url(#pg)" opacity="1"/>
            <path d="M300 730 C350 700 430 688 520 712 L520 802 C430 778 350 786 300 822 Z" fill="url(#pgR)" opacity="1"/>
            <path d="M108 738.0 Q190 724 282 744.0" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 744.0 Q410 724 492 738.0" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M108 747.8 Q190 735 282 755.8" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 755.8 Q410 735 492 747.8" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M108 757.6 Q190 746 282 767.6" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 767.6 Q410 746 492 757.6" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M108 767.4 Q190 757 282 779.4" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 779.4 Q410 757 492 767.4" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M108 777.2 Q190 768 282 791.2" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 791.2 Q410 768 492 777.2" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M108 787.0 Q190 779 282 803.0" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M318 803.0 Q410 779 492 787.0" fill="none" stroke="#2a56c8" stroke-opacity=".35" stroke-width="3" stroke-linecap="round"/>
            <path d="M300 730 L300 822" stroke="#7aa6ff" stroke-width="2" opacity=".7"/>
            <path d="M336 736 L336 850 L346 838 L356 850 L356 742Z" fill="#38d0ff" opacity=".95"/>
            </g>
            <g transform="translate(0 35)">
            <g transform="translate(210 560) rotate(-20)">
            <rect width="40" height="52" rx="4" fill="#fff" opacity=".85"/>
            <rect x="6" y="8" width="28" height="3" rx="1.5" fill="#2a56c8" opacity=".4"/>
            <rect x="6" y="15" width="22" height="3" rx="1.5" fill="#2a56c8" opacity=".3"/>
            </g>
            <g transform="translate(380 540) rotate(16)">
            <rect width="36" height="47" rx="4" fill="#fff" opacity=".85"/>
            <rect x="6" y="8" width="24" height="3" rx="1.5" fill="#2a56c8" opacity=".4"/>
            <rect x="6" y="15" width="18" height="3" rx="1.5" fill="#2a56c8" opacity=".3"/>
            </g>
            <g transform="translate(300 500) rotate(-4)">
            <rect width="30" height="39" rx="4" fill="#fff" opacity=".85"/>
            <rect x="6" y="8" width="18" height="3" rx="1.5" fill="#2a56c8" opacity=".4"/>
            <rect x="6" y="15" width="12" height="3" rx="1.5" fill="#2a56c8" opacity=".3"/>
            </g>
            <g transform="translate(255 610) rotate(10)">
            <rect width="26" height="34" rx="4" fill="#fff" opacity=".85"/>
            <rect x="6" y="8" width="14" height="3" rx="1.5" fill="#2a56c8" opacity=".4"/>
            <rect x="6" y="15" width="8" height="3" rx="1.5" fill="#2a56c8" opacity=".3"/>
            </g>
            </g>
            </svg>

            <!-- Foto: simpan di public/images/perpustakaan.jpg -->
            <img src="{{ asset('images/perpustakaan.jpg') }}" alt="" class="absolute inset-0 w-full h-full object-cover" onerror="this.remove()">

            <!-- Lapisan biru gelap agar teks terbaca (juga menyeragamkan foto ke nuansa biru) -->
            <div class="absolute inset-0 bg-gradient-to-b from-[#050d2e]/45 via-transparent to-[#050d2e]/75"></div>

            <a href="{{ url('/') }}" class="absolute top-8 left-10 z-10 flex items-center gap-2.5">
                <span class="w-8 h-8 rounded-full bg-white text-[#0a2a63] grid place-items-center text-sm font-bold">L</span>
                <span class="font-semibold tracking-tight">DalzSistem</span>
            </a>

            <div class="relative z-10 h-full flex items-center justify-center px-12">
                <h1 class="font-serif font-normal text-center text-6xl xl:text-7xl leading-[1.05] tracking-tight drop-shadow-[0_2px_24px_rgba(2,10,30,.6)]">
                    Temukan dunia<br>di setiap halaman.
                </h1>
            </div>

            <p class="absolute bottom-8 inset-x-0 z-10 px-12 text-center text-xs leading-relaxed text-sky-100/85">
                Perpustakaan bukan hanya tempat meminjam buku, tetapi tempat menemukan sudut pandang baru.<br>
                Jelajahi koleksinya, dan temukan apa yang belum Anda ketahui.
            </p>
        </aside>

        <!-- Kanan: form -->
        <main class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-sm">

                <!-- Logo mobile -->
                <a href="{{ url('/') }}" class="lg:hidden flex items-center justify-center gap-2.5 mb-10">
                    <span class="w-8 h-8 rounded-full bg-[#0a2a63] text-white grid place-items-center text-sm font-bold">L</span>
                    <span class="font-semibold tracking-tight text-slate-900">DalzSistem</span>
                </a>

                <h2 class="font-serif font-normal text-center text-4xl sm:text-[2.6rem] text-slate-900 tracking-tight">Selamat datang kembali</h2>
                <p class="text-center text-sm text-slate-500 mt-3">Masukkan email dan kata sandi untuk mengakses akun Anda.</p>

                @if (session('status'))
                    <div role="status" class="mt-6 p-3.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm">{{ session('status') }}</div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-6 p-3.5 rounded-lg bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                        <p class="font-semibold mb-1">Masuk belum berhasil</p>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-600">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form class="mt-9 space-y-5" action="{{ route('login') }}" method="POST">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-semibold text-slate-800 mb-2">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="w-full px-3.5 py-3 bg-white border @error('email') border-rose-300 @else border-slate-200 @enderror rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition"
                               placeholder="Masukkan email Anda">
                        @error('email') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-slate-800 mb-2">Kata sandi</label>
                        <div class="relative">
                            <input id="password" type="password" name="password" required autocomplete="current-password"
                                   class="w-full pl-3.5 pr-11 py-3 bg-white border @error('password') border-rose-300 @else border-slate-200 @enderror rounded-lg text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:border-[#0a2a63] focus:ring-4 focus:ring-blue-900/10 transition"
                                   placeholder="Masukkan kata sandi Anda">
                            <button type="button" id="togglePw" aria-label="Tampilkan kata sandi" class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 grid place-items-center rounded-md text-slate-400 hover:text-slate-800 transition">
                                <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                            </button>
                        </div>
                        <p id="capsMsg" class="hidden mt-1.5 text-xs font-medium text-amber-600" aria-live="polite">Caps Lock sedang aktif.</p>
                        @error('password') <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-700">
                            <input type="checkbox" name="remember" class="w-3.5 h-3.5 rounded border-slate-300 accent-[#0a2a63]">
                            Ingat saya
                        </label>
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-slate-500 hover:text-slate-900">Lupa kata sandi? <span class="font-semibold text-[#0a2a63]">Atur ulang</span></a>
                        @endif
                    </div>

                    <button type="submit" class="w-full py-3.5 rounded-lg bg-[#0a2a63] hover:bg-[#071d46] text-white font-semibold text-sm transition active:scale-[0.99] focus:outline-none focus:ring-4 focus:ring-blue-900/20">
                        Masuk
                    </button>
                </form>

                @if (Route::has('register'))
                    <p class="mt-6 text-center text-xs text-slate-600">
                        Belum punya akun?
                        <a href="{{ route('register') }}" class="font-semibold text-[#0a2a63] hover:underline">Daftar</a>
                    </p>
                @endif

                <div class="mt-8 flex items-center gap-4 text-xs text-slate-400">
                    <span class="flex-1 h-px bg-slate-200"></span>atau<span class="flex-1 h-px bg-slate-200"></span>
                </div>

                <a href="{{ url('/') }}" class="mt-6 flex items-center justify-center gap-2 w-full py-3 rounded-lg border border-slate-200 text-sm font-medium text-slate-700 hover:bg-slate-50 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    Lihat katalog tanpa masuk
                </a>

                <p class="mt-10 text-center text-[11px] text-slate-400">&copy; {{ date('Y') }} DalzSistem. Sistem Informasi Perpustakaan.</p>
            </div>
        </main>
    </div>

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