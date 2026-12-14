<!DOCTYPE html>
<html lang="id" class="scroll-smooth">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan Digital</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: { extend: { fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'] } } }
        }
    </script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* Aurora lembut di belakang hero */
        .aurora { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
        .aurora i { position: absolute; border-radius: 9999px; filter: blur(90px); opacity: .55; animation: drift 18s ease-in-out infinite alternate; }
        .aurora i:nth-child(1) { width: 38rem; height: 38rem; background: #c7d2fe; top: -14rem; left: -8rem; }
        .aurora i:nth-child(2) { width: 32rem; height: 32rem; background: #bae6fd; top: -6rem; right: -6rem; animation-delay: -6s; }
        .aurora i:nth-child(3) { width: 26rem; height: 26rem; background: #fbcfe8; bottom: -10rem; left: 40%; animation-delay: -11s; opacity: .4; }
        @keyframes drift { to { transform: translate3d(40px, 30px, 0) scale(1.08); } }

        /* Grid titik halus */
        .dots { background-image: radial-gradient(rgba(15, 23, 42, .09) 1px, transparent 1px); background-size: 22px 22px;
                -webkit-mask-image: radial-gradient(ellipse at 50% 30%, #000 30%, transparent 75%); mask-image: radial-gradient(ellipse at 50% 30%, #000 30%, transparent 75%); }

        /* Teks gradien bergerak */
        .shine { background: linear-gradient(100deg, #4f46e5, #0ea5e9, #ec4899, #4f46e5); background-size: 250% 100%;
                 -webkit-background-clip: text; background-clip: text; color: transparent; animation: shine 8s linear infinite; }
        @keyframes shine { to { background-position: 250% 0; } }

        /* Kartu dengan sorotan mengikuti kursor */
        .spot { position: relative; overflow: hidden; }
        .spot::before { content: ""; position: absolute; inset: 0; pointer-events: none; opacity: 0; transition: opacity .3s;
                        background: radial-gradient(380px circle at var(--mx, 50%) var(--my, 50%), rgba(99, 102, 241, .14), transparent 60%); }
        .spot:hover::before { opacity: 1; }

        /* Muncul saat di-scroll */
        .reveal { opacity: 0; transform: translateY(18px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.in { opacity: 1; transform: none; }

        .tilt { transform-style: preserve-3d; transition: transform .25s ease-out; will-change: transform; }

        @media (prefers-reduced-motion: reduce) {
            .aurora i, .shine { animation: none; }
            .reveal { opacity: 1; transform: none; transition: none; }
            .tilt { transition: none; }
        }
    </style>
</head>

<body class="bg-[#fafaff] text-slate-700 antialiased selection:bg-indigo-200 selection:text-indigo-900">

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

            <div class="hidden md:flex items-center gap-1 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="px-4 py-2 rounded-full hover:bg-slate-900/5 hover:text-slate-900 transition">Beranda</a>
                <a href="#katalog" class="px-4 py-2 rounded-full hover:bg-slate-900/5 hover:text-slate-900 transition">Katalog</a>
                <a href="#layanan" class="px-4 py-2 rounded-full hover:bg-slate-900/5 hover:text-slate-900 transition">Layanan</a>
            </div>

            <div class="flex items-center gap-1.5">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ auth()->user()->role_id == 1 ? url('/dashboard/admin') : url('/dashboard') }}" class="px-5 py-2 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-indigo-600 transition">Ke dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="px-4 py-2 rounded-full text-sm font-semibold text-slate-700 hover:bg-slate-900/5 transition">Masuk</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex px-5 py-2 rounded-full bg-slate-900 text-white text-sm font-semibold hover:bg-indigo-600 transition">Daftar anggota</a>
                        @endif
                    @endauth
                @endif
                <button id="menuBtn" type="button" aria-label="Buka menu" aria-expanded="false" class="md:hidden w-9 h-9 grid place-items-center rounded-full hover:bg-slate-900/5">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16" /></svg>
                </button>
            </div>
        </nav>

        <div id="mobileMenu" class="hidden md:hidden max-w-5xl mx-auto mt-2 p-2 rounded-3xl bg-white/90 backdrop-blur-xl border border-white shadow-xl ring-1 ring-slate-900/5 text-sm font-semibold">
            <a href="#beranda" class="block px-4 py-3 rounded-2xl hover:bg-slate-900/5">Beranda</a>
            <a href="#katalog" class="block px-4 py-3 rounded-2xl hover:bg-slate-900/5">Katalog</a>
            <a href="#layanan" class="block px-4 py-3 rounded-2xl hover:bg-slate-900/5">Layanan</a>
            @guest
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="block mt-1 px-4 py-3 rounded-2xl bg-slate-900 text-white text-center">Daftar anggota</a>
                @endif
            @endguest
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section id="beranda" class="relative overflow-hidden pt-36 pb-24 lg:pt-44 lg:pb-32">
            <div class="aurora"><i></i><i></i><i></i></div>
            <div class="dots absolute inset-0 pointer-events-none"></div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid lg:grid-cols-12 gap-12 items-center">

                <div class="lg:col-span-7">
                    <a href="#katalog" class="inline-flex items-center gap-2 pl-1.5 pr-4 py-1.5 rounded-full bg-white/80 backdrop-blur border border-slate-200 text-xs font-semibold text-slate-600 shadow-sm hover:border-indigo-300 transition">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-500 text-white">Baru</span>
                        {{ $totalBuku ?? '1,240' }} judul siap dipinjam
                    </a>

                    <h1 class="mt-7 text-5xl sm:text-6xl lg:text-7xl font-extrabold text-slate-900 tracking-[-0.035em] leading-[1.02]">
                        Perpustakaan yang <span class="shine">terasa seperti aplikasi.</span>
                    </h1>

                    <p class="mt-6 text-lg text-slate-600 max-w-xl leading-relaxed">
                        Cari buku, lihat apakah tersedia dan di rak mana, lalu pinjam. Berkas digital bisa langsung dibaca dari ponsel.
                    </p>

                    <!-- Pencarian -->
                    <form action="#katalog" method="GET" class="mt-9 max-w-xl">
                        <div class="flex items-center gap-2 p-2 pl-5 bg-white rounded-full border border-slate-200 shadow-2xl shadow-indigo-900/10 focus-within:ring-4 focus-within:ring-indigo-200/60 transition">
                            <svg class="w-5 h-5 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                            <label for="q" class="sr-only">Cari buku</label>
                            <input id="q" type="text" name="q" value="{{ request('q') }}" placeholder="Cari judul, penulis, atau kategori" autocomplete="off"
                                class="flex-1 min-w-0 py-2.5 text-sm text-slate-900 placeholder-slate-400 bg-transparent focus:outline-none">
                            <button type="submit" class="shrink-0 px-6 py-3 rounded-full bg-slate-900 hover:bg-indigo-600 text-white font-semibold text-sm transition">Cari</button>
                        </div>
                    </form>

                    <div class="mt-7 flex items-center gap-4">
                        <div class="flex -space-x-2">
                            <span class="w-8 h-8 rounded-full ring-2 ring-white bg-gradient-to-br from-indigo-400 to-indigo-600"></span>
                            <span class="w-8 h-8 rounded-full ring-2 ring-white bg-gradient-to-br from-sky-400 to-cyan-500"></span>
                            <span class="w-8 h-8 rounded-full ring-2 ring-white bg-gradient-to-br from-pink-400 to-rose-500"></span>
                        </div>
                        <p class="text-sm text-slate-500"><strong class="text-slate-800">{{ $totalAnggota ?? '890' }} anggota</strong> sudah aktif meminjam</p>
                    </div>
                </div>

                <!-- Cover melayang -->
                <div class="hidden lg:block lg:col-span-5">
                    @php $heroBooks = collect($bukuTerbaru ?? [])->take(3)->values(); @endphp
                    <div id="tiltArea" class="relative h-[480px]" style="perspective: 1000px;">
                        @foreach ([
                            0 => 'left-0 top-14 w-48 -rotate-[8deg]',
                            1 => 'left-24 top-0 w-56 z-10 rotate-[2deg]',
                            2 => 'right-0 top-28 w-48 rotate-[9deg]'
                        ] as $i => $pos)
                            @php $b = $heroBooks[$i] ?? null; @endphp
                            <div class="tilt absolute {{ $pos }} aspect-[3/4] rounded-2xl bg-white overflow-hidden shadow-2xl shadow-slate-900/25 ring-1 ring-slate-900/10" data-depth="{{ $i + 1 }}">
                                @if ($b && !empty($b->cover))
                                    <img src="{{ asset($b->cover) }}" alt="Cover {{ $b->judul_buku ?? $b->judul }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full grid place-items-center bg-gradient-to-br from-indigo-100 via-sky-50 to-pink-100">
                                        <svg class="w-12 h-12 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                    </div>
                                @endif
                            </div>
                        @endforeach

                        <!-- Chip kaca -->
                        <div class="absolute left-2 bottom-10 z-20 flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/80 backdrop-blur-xl border border-white shadow-xl ring-1 ring-slate-900/5">
                            <span class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-600 grid place-items-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-sm font-bold text-slate-900">Tersedia di rak</p>
                                <p class="text-xs text-slate-500">{{ $totalEksemplar ?? '3,850' }} eksemplar fisik</p>
                            </div>
                        </div>
                        <div class="absolute right-2 bottom-0 z-20 flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/80 backdrop-blur-xl border border-white shadow-xl ring-1 ring-slate-900/5">
                            <span class="w-9 h-9 rounded-xl bg-violet-100 text-violet-600 grid place-items-center">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17h6m-6-4h6m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z" /></svg>
                            </span>
                            <div class="leading-tight">
                                <p class="text-sm font-bold text-slate-900">Bisa dibaca online</p>
                                <p class="text-xs text-slate-500">{{ $totalDigital ?? '420' }} berkas digital</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Katalog -->
        <section id="katalog" class="relative py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal flex flex-col md:flex-row md:items-end justify-between gap-6 mb-12">
                    <div>
                        <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-[-0.03em]">Koleksi terbaru</h2>
                        <p class="text-slate-500 mt-3 max-w-md">Buku yang baru masuk. Ketik di kolom sebelah untuk menyaring daftar secara langsung.</p>
                    </div>
                    <div class="relative w-full md:w-80">
                        <svg class="w-4 h-4 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
                        <input id="filterInput" type="text" placeholder="Saring koleksi di halaman ini" aria-label="Saring koleksi"
                            class="w-full pl-10 pr-4 py-3 rounded-full bg-white border border-slate-200 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-4 focus:ring-indigo-100 focus:border-indigo-300 transition">
                    </div>
                </div>

                <div id="bookGrid" class="grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
                    @forelse($bukuTerbaru ?? [] as $item)
                    <article class="book reveal group spot flex flex-col bg-white rounded-3xl p-2.5 sm:p-3 border border-slate-200/80 hover:border-indigo-300 hover:shadow-2xl hover:shadow-indigo-900/10 hover:-translate-y-1.5 transition duration-300"
                             data-search="{{ strtolower(($item->judul_buku ?? $item->judul ?? '') . ' ' . ($item->penulis_nama ?? $item->penulis ?? '') . ' ' . ($item->kategori_nama ?? 'umum')) }}">
                        <div class="aspect-[3/4] rounded-2xl bg-slate-100 relative overflow-hidden">
                            @if(!empty($item->cover))
                                <img src="{{ asset($item->cover) }}" alt="Cover {{ $item->judul_buku ?? $item->judul }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition duration-700">
                            @else
                                <div class="w-full h-full grid place-items-center bg-gradient-to-br from-indigo-100 via-sky-50 to-pink-100 text-center p-4">
                                    <div>
                                        <svg class="w-10 h-10 text-indigo-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                                        <span class="text-xs font-semibold text-slate-400">Belum ada cover</span>
                                    </div>
                                </div>
                            @endif
                            <span class="absolute top-2.5 left-2.5 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-white/90 backdrop-blur text-emerald-700 shadow-sm">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>Tersedia
                            </span>
                        </div>

                        <div class="px-2 pt-4 pb-1 flex-1">
                            <span class="text-xs font-semibold text-indigo-600">{{ $item->kategori_nama ?? 'Umum' }}</span>
                            <h3 class="font-bold text-slate-900 mt-1 leading-snug line-clamp-2">{{ $item->judul_buku ?? $item->judul }}</h3>
                            <p class="text-sm text-slate-500 mt-1 line-clamp-1">{{ $item->penulis_nama ?? $item->penulis ?? 'Penulis tidak diketahui' }}</p>
                        </div>

                        <div class="mt-3 mx-2 mb-2 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-xs font-semibold text-slate-600">Rak {{ $item->kode_rak ?? $item->rak ?? 'A-01' }}</span>
                            <a href="{{ route('login') }}" class="inline-flex items-center gap-1 px-3.5 py-1.5 rounded-full bg-slate-900 text-white text-xs font-semibold hover:bg-indigo-600 transition">Pinjam</a>
                        </div>
                    </article>
                    @empty
                    <div class="col-span-full text-center py-16 rounded-3xl border border-dashed border-slate-300 bg-white/60">
                        <p class="font-bold text-slate-800">Koleksi belum tersedia</p>
                        <p class="text-sm text-slate-500 mt-1">Tambahkan buku lewat dashboard admin agar tampil di sini.</p>
                    </div>
                    @endforelse
                </div>

                <p id="emptyFilter" class="hidden text-center py-14 text-slate-500">Tidak ada buku yang cocok. Coba kata kunci lain.</p>
            </div>
        </section>

        <!-- Layanan: bento -->
        <section id="layanan" class="py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="reveal max-w-2xl mb-12">
                    <h2 class="text-3xl sm:text-5xl font-extrabold text-slate-900 tracking-[-0.03em]">Semuanya ada di satu akun</h2>
                    <p class="text-slate-500 mt-3">Pinjam, baca, dan temukan buku tanpa perlu antre di meja layanan.</p>
                </div>

                <div class="grid md:grid-cols-6 gap-4 sm:gap-5">

                    <!-- Peminjaman -->
                    <div class="reveal spot md:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-9 flex flex-col sm:flex-row gap-8 items-center">
                        <div class="flex-1">
                            <span class="w-11 h-11 rounded-2xl bg-indigo-100 text-indigo-600 grid place-items-center mb-5">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z" /></svg>
                            </span>
                            <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Peminjaman terjadwal</h3>
                            <p class="text-slate-600 mt-2 leading-relaxed">Lihat tanggal pinjam, batas pengembalian, dan riwayat peminjaman dari akun Anda.</p>
                        </div>
                        <!-- Contoh tampilan -->
                        <div class="w-full sm:w-64 shrink-0 rounded-2xl bg-slate-50 border border-slate-200 p-4 space-y-3" aria-hidden="true">
                            <div class="flex items-center justify-between text-xs"><span class="font-bold text-slate-800">Batas kembali</span><span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-700 font-semibold">3 hari lagi</span></div>
                            <div class="h-2 rounded-full bg-slate-200 overflow-hidden"><div class="h-full w-2/3 rounded-full bg-gradient-to-r from-indigo-500 to-sky-500"></div></div>
                            <div class="flex items-center justify-between text-xs text-slate-500"><span>Dipinjam 10 hari lalu</span><span>14 hari</span></div>
                        </div>
                    </div>

                    <!-- Digital -->
                    <div class="reveal spot md:col-span-2 rounded-3xl p-7 sm:p-9 bg-gradient-to-br from-violet-600 to-indigo-600 text-white relative overflow-hidden">
                        <div class="absolute -right-10 -bottom-10 w-48 h-48 rounded-full bg-white/10 blur-2xl"></div>
                        <span class="w-11 h-11 rounded-2xl bg-white/20 grid place-items-center mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M9 17h6m-6-4h6m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h6l6 6v10a2 2 0 01-2 2z" /></svg>
                        </span>
                        <h3 class="text-2xl font-extrabold tracking-tight">Baca berkas digital</h3>
                        <p class="text-indigo-100 mt-2 leading-relaxed">Modul, jurnal, dan e-book bisa dibuka kapan saja tanpa menunggu stok fisik.</p>
                    </div>

                    <!-- Rak -->
                    <div class="reveal spot md:col-span-2 bg-white rounded-3xl border border-slate-200/80 p-7 sm:p-9">
                        <span class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-600 grid place-items-center mb-5">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0zM15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                        </span>
                        <h3 class="text-2xl font-extrabold text-slate-900 tracking-tight">Lokasi rak jelas</h3>
                        <p class="text-slate-600 mt-2 leading-relaxed">Tiap eksemplar punya kode rak, jadi bukunya langsung ketemu.</p>
                    </div>

                    <!-- Statistik gelap -->
                    <div class="reveal md:col-span-4 rounded-3xl bg-slate-900 text-white p-7 sm:p-9 relative overflow-hidden">
                        <div class="absolute -top-24 -right-16 w-72 h-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
                        <h3 class="relative text-xl font-bold">Perpustakaan dalam angka</h3>
                        <dl class="relative mt-6 grid grid-cols-2 sm:grid-cols-4 gap-6">
                            <div><dd class="text-4xl font-extrabold tracking-tight">{{ $totalBuku ?? '1,240' }}</dd><dt class="text-sm text-slate-400 mt-1">Judul buku</dt></div>
                            <div><dd class="text-4xl font-extrabold tracking-tight">{{ $totalEksemplar ?? '3,850' }}</dd><dt class="text-sm text-slate-400 mt-1">Eksemplar</dt></div>
                            <div><dd class="text-4xl font-extrabold tracking-tight">{{ $totalDigital ?? '420' }}</dd><dt class="text-sm text-slate-400 mt-1">Berkas digital</dt></div>
                            <div><dd class="text-4xl font-extrabold tracking-tight">{{ $totalAnggota ?? '890' }}</dd><dt class="text-sm text-slate-400 mt-1">Anggota aktif</dt></div>
                        </dl>
                    </div>
                </div>

                @guest
                <!-- Ajakan daftar -->
                <div class="reveal mt-5 rounded-3xl bg-gradient-to-r from-indigo-600 via-violet-600 to-sky-500 px-8 py-12 sm:px-14 flex flex-col md:flex-row md:items-center justify-between gap-8 shadow-2xl shadow-indigo-600/25">
                    <div>
                        <h3 class="text-3xl sm:text-4xl font-extrabold text-white tracking-tight">Mulai pinjam hari ini.</h3>
                        <p class="text-indigo-100 mt-2">Buat akun anggota, gratis dan hanya butuh beberapa menit.</p>
                    </div>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="shrink-0 inline-flex justify-center px-8 py-4 rounded-full bg-white text-indigo-700 font-bold hover:scale-105 transition">Daftar anggota</a>
                    @endif
                </div>
                @endguest
            </div>
        </section>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-200/80 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-3 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} <strong class="text-slate-800">DalzSistem</strong>. Dibangun dengan Laravel &amp; MySQL.</p>
            <a href="#beranda" class="font-semibold text-slate-700 hover:text-indigo-600 transition">Kembali ke atas</a>
        </div>
    </footer>

    <script>
        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        // Menu mobile
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        menuBtn.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('hidden') === false;
            menuBtn.setAttribute('aria-expanded', open);
        });
        mobileMenu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
            mobileMenu.classList.add('hidden');
            menuBtn.setAttribute('aria-expanded', false);
        }));

        // Muncul saat di-scroll
        const io = new IntersectionObserver((entries) => {
            entries.forEach(e => { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { threshold: 0.12 });
        document.querySelectorAll('.reveal').forEach((el, i) => {
            el.style.transitionDelay = (i % 4) * 60 + 'ms';
            io.observe(el);
        });

        // Sorotan kursor pada kartu
        document.querySelectorAll('.spot').forEach(card => {
            card.addEventListener('pointermove', e => {
                const r = card.getBoundingClientRect();
                card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
                card.style.setProperty('--my', (e.clientY - r.top) + 'px');
            });
        });

        // Cover hero bergerak mengikuti kursor
        const area = document.getElementById('tiltArea');
        if (area && !reduce) {
            const layers = area.querySelectorAll('.tilt');
            area.addEventListener('pointermove', e => {
                const r = area.getBoundingClientRect();
                const x = (e.clientX - r.left) / r.width - 0.5;
                const y = (e.clientY - r.top) / r.height - 0.5;
                layers.forEach(l => {
                    const d = Number(l.dataset.depth);
                    l.style.translate = (x * 14 * d) + 'px ' + (y * 14 * d) + 'px';
                });
            });
            area.addEventListener('pointerleave', () => layers.forEach(l => l.style.translate = '0 0'));
        }

        // Saring koleksi langsung
        const input = document.getElementById('filterInput');
        const books = document.querySelectorAll('#bookGrid .book');
        const emptyMsg = document.getElementById('emptyFilter');
        if (input) {
            input.addEventListener('input', () => {
                const term = input.value.trim().toLowerCase();
                let shown = 0;
                books.forEach(b => {
                    const match = b.dataset.search.includes(term);
                    b.classList.toggle('hidden', !match);
                    if (match) shown++;
                });
                emptyMsg.classList.toggle('hidden', shown > 0 || books.length === 0);
            });
        }
    </script>
</body>

</html>