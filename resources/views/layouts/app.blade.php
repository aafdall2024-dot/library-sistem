<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Library Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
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
    <!-- Sidebar -->
    <aside class="w-64 h-screen sticky top-0 flex flex-col bg-slate-900 border-r border-slate-800 z-40">

        <!-- 1. Header: Logo & Teks Admin (Diam di atas) -->
        <div class="p-6 border-b border-slate-800/60 flex items-center gap-3 flex-shrink-0">
            <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-indigo-600 to-violet-500 flex items-center justify-center text-white font-bold text-lg shadow-lg shadow-indigo-600/30">
                D
            </div>
            <div class="flex flex-col">
                <div class="flex items-center gap-2">
                    <span class="font-extrabold text-white tracking-wide text-base">DalzSistem</span>
                    <span class="px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest bg-indigo-500/20 text-indigo-400 border border-indigo-500/30 rounded-full">ADMIN</span>
                </div>
                <span class="text-xs text-slate-400 font-medium">Panel Pengelola</span>
            </div>
        </div>

        <!-- 2. Navigasi Menu Tengah (Bisa di-scroll mandiri jika menu berlebih, scrollbar disembunyikan agar rapi) -->

        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-1.5 text-sm font-medium scrollbar-thin scrollbar-thumb-slate-700">
            <p class="px-2 text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-3">Menu Utama</p>
        <nav class="space-y-1.5 text-sm font-medium">

            <!-- Dashboard -->
            <a href="{{ url('/dashboard/admin') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('dashboard/admin*') || Request::is('admin/dashboard*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('dashboard/admin*') || Request::is('admin/dashboard*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span>Dashboard</span>
            </a>

            <!-- Data Buku -->
            <a href="{{ route('buku.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/buku*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/buku*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <span>Data Buku</span>
            </a>

            <!-- Kategori -->
            <a href="{{ url('/admin/kategori') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/kategori*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/kategori*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                </svg>
                <span>Kategori</span>
            </a>

            <!-- Penulis -->
            <a href="{{ url('/admin/penulis') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/penulis*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/penulis*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                </svg>
                <span>Penulis</span>
            </a>

            <!-- Penerbit -->
            <a href="{{ url('/admin/penerbit') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/penerbit*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/penerbit*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                <span>Penerbit</span>
            </a>

            <!-- Rak Buku -->
            <a href="{{ url('/admin/rak') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/rak*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/rak*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16" />
                </svg>
                <span>Rak Buku</span>
            </a>

            <!-- Eksemplar -->
            <a href="{{ url('/admin/eksemplar') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/eksemplar*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/eksemplar*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                </svg>
                <span>Eksemplar</span>
            </a>

            <!-- File Digital -->
            <a href="{{ url('/admin/file-digital') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/file-digital*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/file-digital*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                <span>File Digital</span>
            </a>

            <!-- Data Anggota -->
            <a href="{{ url('/admin/anggota') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/anggota*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/anggota*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                <span>Data Anggota</span>
            </a>

            <!-- Data Pengguna -->
            <a href="{{ url('/admin/pengguna') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/pengguna*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/pengguna*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <span>Data Pengguna</span>
            </a>

            <!-- Laporan -->
            <a href="{{ url('/admin/laporan') }}" class="flex items-center gap-3 px-4 py-3 rounded-2xl transition-all duration-200 {{ Request::is('admin/laporan*') ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/25 font-semibold' : 'text-slate-400 hover:bg-slate-900 hover:text-white' }}">
                <svg class="w-5 h-5 {{ Request::is('admin/laporan*') ? 'text-white' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
                <span>Laporan</span>
            </a>

            <!-- Menu Riwayat Aktivitas Baru -->
            <a href="{{ url('/admin/riwayat-aktivitas') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-400 hover:text-white hover:bg-slate-800 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Riwayat Aktivitas</span>
            </a>
        </nav>
        </div>

        <!-- 3. Tombol Keluar di Paling Bawah (Diam / Sticky di bawah) -->
        <div class="p-4 border-t border-slate-800 flex-shrink-0 bg-slate-900">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 rounded-xl bg-rose-500/10 text-rose-400 hover:bg-rose-500/20 font-semibold text-sm transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Keluar Sistem
                </button>
            </form>
        </div>

    </aside>

    <!-- Content Area -->
    <div class="flex-1 flex flex-col overflow-y-auto">
        <header class="h-16 bg-white border-b border-slate-200 px-8 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3 ml-auto">
                <span class="text-sm font-medium text-slate-600">Halo, <strong>{{ Auth::user()->name ?? 'Pengguna' }}</strong></span>
                <div class="w-9 h-9 rounded-full bg-indigo-100 text-indigo-700 flex items-center justify-center font-bold text-sm">
                    {{ substr(Auth::user()->name ?? 'A', 0, 1) }}
                </div>
            </div>
        </header>

        <main class="p-8 space-y-6 max-w-7xl w-full mx-auto">
            @yield('content')
        </main>
    </div>

    @stack('scripts')
</body>

</html>