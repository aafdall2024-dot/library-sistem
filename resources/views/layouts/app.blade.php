<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Library Sistem</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}?v=2">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Sembunyikan scrollbar sidebar (tetap bisa di-scroll) */
        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .kt {
            --ink: #1b2337;
            --muted: #6b7a90;
            --line: #edf0f5;
            --brand: #f2783a;
            --brand-soft: #fff1e8;
            --amber: #b45309;
            --amber-soft: #fff7e6;
            --danger: #e5483e;
            --danger-soft: #fef2f2;
            color: var(--ink);
        }

        .kt * {
            box-sizing: border-box;
        }

        .kt-head h1 {
            font-size: 1.45rem;
            font-weight: 700;
            margin: 0;
        }

        .kt-head p {
            margin: .2rem 0 0;
            color: var(--muted);
            font-size: .9rem;
        }

        .kt-card {
            background: #fff;
            border: 1px solid var(--line);
            border-radius: 20px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, .04);
        }

        .kt-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1.5rem 1.75rem;
            margin: 1.5rem 0;
        }

        .kt-btn {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            border: 0;
            cursor: pointer;
            font: inherit;
            font-weight: 600;
            border-radius: 12px;
            padding: .75rem 1.25rem;
        }

        .kt-btn-primary {
            background: var(--brand);
            color: #fff;
            box-shadow: 0 8px 20px rgba(242, 120, 58, .3);
        }

        .kt-btn-ghost {
            background: #f1f5f9;
            color: var(--ink);
        }

        .kt-btn-danger {
            background: var(--danger);
            color: #fff;
        }

        .kt-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
            flex-wrap: wrap;
            padding: 1.1rem 1.75rem;
            border-bottom: 1px solid var(--line);
        }

        .kt-badge {
            background: var(--brand-soft);
            color: var(--brand);
            font-weight: 600;
            font-size: .82rem;
            padding: .35rem .9rem;
            border-radius: 999px;
        }

        .kt-search {
            display: flex;
            gap: .5rem;
            flex: 1 1 260px;
            max-width: 360px;
        }

        .kt-input {
            width: 100%;
            font: inherit;
            padding: .65rem .9rem;
            border: 1px solid #dfe3ee;
            border-radius: 12px;
            background: #fff;
            color: var(--ink);
        }

        .kt-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kt-table th {
            text-align: left;
            font-size: .75rem;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 1rem 1.75rem;
            background: #f8fafc;
        }

        .kt-table td {
            padding: 1.1rem 1.75rem;
            border-top: 1px solid var(--line);
            vertical-align: middle;
        }

        /* Cegah elemen Alpine (modal, dropdown) sempat tampil sebelum Alpine siap */
        [x-cloak] {
            display: none !important;
        }

        /* space-y-* memberi margin-top ke setiap anak, termasuk overlay modal yang
           fixed. Akibatnya overlay turun ~24px dan menyisakan celah di atas halaman.
           Margin itu dinolkan khusus untuk elemen fixed. */
        [class*="space-y-"]>.fixed {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }

        /* Cegah layout melonjak saat scrollbar muncul/hilang ketika modal dibuka */
        .scroll-stable {
            scrollbar-gutter: stable;
        }

        /* Kurangi kedipan pada overlay yang memakai blur saat transisi */
        .fixed[class*="backdrop-blur"] {
            will-change: opacity;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-[#f2f3f7] text-slate-800 antialiased flex h-screen overflow-hidden">

    @php
    // Peran pengguna: 1 = admin, 2 = petugas (layout ini dipakai bersama)
    $roleId       = (int) (Auth::user()->role_id ?? 0);
    $isPetugas    = $roleId === 2;
    $roleLabel    = $isPetugas ? 'Petugas' : 'Administrator';
    $dashboardUrl = $isPetugas ? route('dashboard.petugas') : url('/dashboard/admin');

    // Daftar menu: label, url, pola route untuk status aktif, path ikon (heroicons outline)
    $menus = [
    ['Dashboard', $dashboardUrl, $isPetugas ? ['dashboard/petugas*'] : ['dashboard/admin*', 'admin/dashboard*'], 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'],
    ['Data Buku', route('buku.index'), ['admin/buku*'], 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
    ['Kategori', url('/admin/kategori'), ['admin/kategori*'], 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z'],
    ['Penulis', url('/admin/penulis'), ['admin/penulis*'], 'M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z'],
    ['Penerbit', url('/admin/penerbit'), ['admin/penerbit*'], 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4'],
    ['Rak Buku', url('/admin/rak'), ['admin/rak*'], 'M4 6h16M4 10h16M4 14h16M4 18h16'],
    ['Peminjaman', url('/admin/peminjaman'), ['admin/peminjaman', 'admin/peminjaman/create*', 'admin/peminjaman/*/edit*'], 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'],
    ['Pengembalian', url('/admin/pengembalian'), ['admin/pengembalian*', 'admin/peminjaman/*/kembali*'], 'M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6'],
    ['File Digital',url('/admin/file-digital'), ['admin/file-digital*'],'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z'],
    ['Data Anggota',url('/admin/anggota'), ['admin/anggota*'], 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z'],
    ['Data Petugas',url('/admin/petugas'), ['admin/petugas*'], 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z'],
    ['Laporan', url('/admin/laporan'), ['admin/laporan*'], 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z'],
    ];

    // Menu yang hanya boleh dilihat admin
    $khususAdmin = ['Data Petugas'];
    if ($isPetugas) {
        $menus = array_values(array_filter($menus, fn ($m) => ! in_array($m[0], $khususAdmin, true)));
    }
    @endphp

    <!-- Sidebar -->
    <aside class="w-64 h-screen sticky top-0 flex flex-col bg-gradient-to-b from-[#0f4c75] to-[#0a3556] z-40 shadow-xl">

        <!-- Header / Logo -->
        <div class="px-5 py-5 flex items-center gap-3 flex-shrink-0">
            <div class="w-10 h-10 rounded-xl bg-white/15 ring-1 ring-white/20 flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div class="leading-tight">
                <p class="font-extrabold text-white text-base tracking-wide">perpustakaan</p>
                <p class="text-[11px] text-sky-200/70 font-medium">{{ $isPetugas ? 'Panel Petugas' : 'Panel Pengelola' }}</p>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto no-scrollbar px-3 pb-3 space-y-0.5 text-[13.5px] font-medium">
            @foreach ($menus as [$label, $href, $patterns, $icon])
            @php $active = Request::is(...$patterns); @endphp
            <a href="{{ $href }}"
                class="relative flex items-center gap-3 px-3.5 py-2 rounded-xl transition-all duration-200
                    {{ $active
                        ? 'bg-white/12 text-white font-semibold'
                        : 'text-sky-100/75 hover:bg-white/10 hover:text-white' }}">
                @if ($active)
                <span class="absolute -left-3 top-1/2 h-6 w-1 -translate-y-1/2 rounded-r bg-orange-400"></span>
                @endif
                <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $active ? 'text-orange-300' : 'text-sky-200/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
                </svg>
                <span>{{ $label }}</span>
            </a>
            @endforeach
        </nav>

        <!-- Info akses + Keluar -->
        <div class="p-4 flex-shrink-0 space-y-3">
            <div class="rounded-xl bg-white/10 ring-1 ring-white/10 px-4 py-3">
                <p class="text-xs font-bold text-white">{{ $isPetugas ? 'Akses petugas' : 'Akses admin' }}</p>
                <p class="text-[11px] text-sky-100/70 mt-0.5 leading-snug">
                    {{ $isPetugas ? 'Layani peminjaman dan pengembalian.' : 'Kelola koleksi, tinjau peminjaman.' }}
                </p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sky-100/80 hover:bg-rose-500/20 hover:text-rose-200 font-medium text-[13.5px] transition">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col overflow-y-auto scroll-stable">
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3 ml-auto">

                <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">

                    {{-- Tombol --}}
                    <button type="button" @click="open = !open"
                        class="flex items-center gap-3 rounded-full py-1 pl-1 pr-3 transition hover:bg-slate-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-orange-300"
                        :aria-expanded="open" aria-haspopup="true">
                        @if (Auth::user()?->photo)
                        <img src="{{ asset('storage/' . Auth::user()->photo) }}" alt="Foto profil" class="h-9 w-9 rounded-full object-cover">
                        @else
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-orange-100 text-sm font-bold text-orange-600">
                            {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                        </span>
                        @endif

                        <span class="hidden text-left leading-tight sm:block">
                            <span class="block text-sm font-semibold text-slate-800">{{ Auth::user()->name ?? 'Pengguna' }}</span>
                            <span class="block text-[11px] text-slate-500">{{ $roleLabel }}</span>
                        </span>

                        <svg class="h-4 w-4 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''"
                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- Panel dropdown --}}
                    <div x-show="open" style="display: none;"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1 scale-95"
                        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 scale-100"
                        x-transition:leave-end="opacity-0 scale-95"
                        class="absolute right-0 mt-2 w-60 origin-top-right overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg"
                        role="menu">

                        <div class="border-b border-slate-100 px-4 py-3">
                            <p class="truncate text-sm font-semibold text-slate-800">{{ Auth::user()->name ?? 'Pengguna' }}</p>
                            <p class="truncate text-xs text-slate-500">{{ Auth::user()->email ?? '' }}</p>
                        </div>

                        <div class="p-1.5">
                            <a href="{{ route('admin.profile') }}" role="menuitem"
                                class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition
                              {{ request()->routeIs('admin.profile') ? 'bg-orange-50 text-orange-700' : 'text-slate-700 hover:bg-slate-100' }}">
                                <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profil
                            </a>
                        </div>

                        <div class="border-t border-slate-100 p-1.5">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" role="menuitem"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium text-rose-600 transition hover:bg-rose-50">
                                    <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

            </div>
        </header>

        <main class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
        @include('partials.konfirmasi-hapus')
    </div>

    {{-- Cegah form terkirim dua kali saat tombol diklik berulang --}}
    <script>
        (function () {
            var KUNCI = 'submitting';

            function setTombol(form, nonaktif) {
                form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]').forEach(function (b) {
                    b.disabled = nonaktif;
                    b.classList.toggle('opacity-60', nonaktif);
                    b.classList.toggle('cursor-not-allowed', nonaktif);
                });
            }

            document.addEventListener('submit', function (e) {
                var form = e.target;
                if (!(form instanceof HTMLFormElement) || e.defaultPrevented) return;

                // Submit kedua dan seterusnya diabaikan
                if (form.dataset[KUNCI] === '1') {
                    e.preventDefault();
                    return;
                }
                form.dataset[KUNCI] = '1';

                // Ditunda agar nilai tombol submit tetap ikut terkirim
                setTimeout(function () { setTombol(form, true); }, 0);
            });

            // Tombol "Kembali" di browser: pulihkan form yang sempat terkunci
            window.addEventListener('pageshow', function (e) {
                if (!e.persisted) return;
                document.querySelectorAll('form').forEach(function (form) {
                    delete form.dataset[KUNCI];
                    setTombol(form, false);
                });
            });
        })();
    </script>

    @stack('scripts')
</body>

</html>