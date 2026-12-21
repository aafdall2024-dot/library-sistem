<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard Anggota') — Library Sistem</title>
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
            --ink: #0f172a;
            --muted: #64748b;
            --line: #eef0f6;
            --brand: #4f46e5;
            --brand-soft: #eef2ff;
            --amber: #b45309;
            --amber-soft: #fff7e6;
            --danger: #dc2626;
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
            box-shadow: 0 8px 20px rgba(79, 70, 229, .3);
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
            background: #fafbff;
        }

        .kt-table td {
            padding: 1.1rem 1.75rem;
            border-top: 1px solid var(--line);
            vertical-align: middle;
        }
    </style>
    @stack('styles')
</head>

<body class="bg-slate-50 text-slate-800 antialiased flex h-screen overflow-hidden">

    @php
    // Daftar menu khusus anggota: label, url, pola route aktif, path ikon
    $menus = [
    [
    'Dashboard Anggota',
    url('/dashboard/anggota'),
    ['dashboard/anggota*', 'anggota/dashboard*'],
    'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z'
    ],
    [
    'Katalog Buku',
    url('/anggota/katalog'),
    ['anggota/katalog*', 'katalog*'],
    'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'
    ],
    [
    'Peminjaman Saya',
    url('/anggota/peminjaman'),
    ['anggota/peminjaman*', 'peminjaman-saya*'],
    'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4'
    ],
    ];
    @endphp

    <!-- Sidebar -->
    <aside class="w-64 h-screen sticky top-0 flex flex-col bg-gradient-to-b from-[#232850] to-[#0e1129] z-40 shadow-xl">

        <!-- Header / Logo -->
        <div class="px-5 py-5 flex items-center gap-3 flex-shrink-0">
            <div class="w-10 h-10 rounded-xl bg-white/15 ring-1 ring-white/20 flex items-center justify-center text-white font-extrabold text-lg">
                D
            </div>
            <div class="leading-tight">
                <p class="font-extrabold text-white text-base tracking-wide">DalzSistem</p>
                <p class="text-[11px] text-indigo-200/70 font-medium">Portal Anggota</p>
            </div>
        </div>

        <!-- Menu -->
        <nav class="flex-1 overflow-y-auto no-scrollbar px-3 pb-3 space-y-1 text-[13.5px] font-medium">
            @foreach ($menus as [$label, $href, $patterns, $icon])
            @php $active = Request::is(...$patterns); @endphp
            <a href="{{ $href }}"
                class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-200
                    {{ $active
                        ? 'bg-blue-500 text-white font-semibold shadow-lg shadow-blue-600/40'
                        : 'text-indigo-100/75 hover:bg-white/10 hover:text-white' }}">
                <svg class="w-[18px] h-[18px] flex-shrink-0 {{ $active ? 'text-white' : 'text-indigo-200/70' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $icon }}" />
                </svg>
                <span>{{ $label }}</span>
            </a>
            @endforeach
        </nav>

        <!-- Info akses + Keluar -->
        <div class="p-4 flex-shrink-0 space-y-3">
            <div class="rounded-xl bg-white/10 ring-1 ring-white/10 px-4 py-3">
                <p class="text-xs font-bold text-white">Akses anggota</p>
                <p class="text-[11px] text-indigo-100/70 mt-0.5 leading-snug">Jelajahi katalog buku dan pantau status pinjaman Anda.</p>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-indigo-100/80 hover:bg-rose-500/20 hover:text-rose-200 font-medium text-[13.5px] transition">
                    <svg class="w-[18px] h-[18px]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar
                </button>
            </form>
        </div>

    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col overflow-y-auto">
      <header class="h-16 shrink-0 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-20">
    <nav class="text-sm text-slate-500" aria-label="Breadcrumb">
        Anggota <span class="mx-2">&rsaquo;</span>
        <span class="font-medium text-slate-800">{!! \Illuminate\Support\Str::before(View::yieldContent('title', 'Dashboard Anggota'), ' —') !!}</span>
    </nav>

    <div class="relative" x-data="{ open: false }" @click.outside="open = false">
        <button type="button" @click="open = !open" class="flex items-center gap-2 rounded-lg px-2 py-1 hover:bg-slate-100">
            <svg class="w-7 h-7 text-slate-700" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <circle cx="12" cy="9.5" r="3"/>
                <path stroke-linecap="round" d="M6.5 18.5c1-2.5 3-3.5 5.5-3.5s4.5 1 5.5 3.5"/>
            </svg>
            <span class="text-sm font-medium text-slate-800">{{ Auth::user()->name ?? 'Anggota' }}</span>
            <svg class="h-4 w-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg text-sm">
            <a href="{{ route('anggota.profile') }}" class="block px-4 py-2.5 text-slate-700 hover:bg-slate-100">Profil</a>
            <form action="{{ route('logout') }}" method="POST" class="border-t border-slate-100">
                @csrf
                <button type="submit" class="w-full px-4 py-2.5 text-left text-rose-600 hover:bg-rose-50">Keluar</button>
            </form>
        </div>
    </div>
</header>
        <main class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            @if (session('error'))
            <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                <svg class="w-5 h-5 shrink-0 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>{{ session('error') }}</span>
            </div>
            @endif

            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>

</html>