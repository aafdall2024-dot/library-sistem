<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Anggota — Library Sistem</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen flex flex-col selection:bg-indigo-500 selection:text-white">

    <!-- Navbar Dashboard Modern Dark -->
    <header class="bg-slate-900/80 backdrop-blur-md border-b border-slate-800/80 sticky top-0 z-30">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-extrabold shadow-lg shadow-indigo-600/30">
                    L
                </div>
                <div>
                    <h1 class="font-bold text-white text-sm tracking-tight leading-tight">Portal Anggota</h1>
                    <p class="text-xs text-slate-400 font-medium">LibraSistem Perpustakaan</p>
                </div>
            </div>
            
            <div class="flex items-center gap-4">
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-xs text-slate-500 font-medium">Masuk Sebagai</span>
                    <span class="text-sm font-semibold text-slate-200">{{ auth()->user()->name ?? 'Anggota' }}</span>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 text-rose-400 text-xs font-semibold border border-rose-500/20 transition-all">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        <span>Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Konten Utama Dashboard -->
    <main class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8 flex-grow">
        
        <!-- Welcome Hero Banner -->
        <div class="relative overflow-hidden bg-gradient-to-r from-indigo-950 via-slate-900 to-slate-900 rounded-2xl p-6 md:p-8 text-white shadow-xl border border-indigo-500/20">
            <div class="absolute -right-10 -bottom-10 w-60 h-60 bg-indigo-600/10 rounded-full blur-3xl pointer-events-none"></div>
            <div class="relative z-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div class="space-y-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-indigo-500/10 text-indigo-400 text-xs font-semibold tracking-wider uppercase border border-indigo-500/20">
                        ✨ Selamat Datang Kembali
                    </span>
                    <h2 class="text-2xl md:text-3xl font-extrabold tracking-tight text-white">{{ auth()->user()->name ?? 'Anggota' }}!</h2>
                    <p class="text-slate-400 text-sm max-w-xl leading-relaxed">
                        Jelajahi ribuan koleksi buku digital dan cetak perpustakaan kami, pantau status peminjaman, serta nikmati literasi dengan mudah.
                    </p>
                </div>
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-500 text-white font-bold px-5 py-3 rounded-xl shadow-lg shadow-indigo-600/25 transition-all transform hover:-translate-y-0.5 text-xs flex-shrink-0">
                    <span>Lihat Beranda Katalog</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                </a>
            </div>
        </div>

        <!-- Statistik Grid Modern Dark -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            
            <!-- Card 1 -->
            <div class="bg-slate-900/60 backdrop-blur-sm p-6 rounded-2xl border border-slate-800 hover:border-slate-700 transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-indigo-500/10 text-indigo-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform border border-indigo-500/20">📚</div>
                    <span class="text-[11px] font-semibold text-indigo-400 bg-indigo-500/10 px-2 py-0.5 rounded-md border border-indigo-500/20">Aktif</span>
                </div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Buku Sedang Dipinjam</p>
                <h3 class="text-3xl font-extrabold text-white mt-1">0</h3>
                <p class="text-xs text-slate-500 mt-2 font-medium">Buku dalam masa peminjaman aktif</p>
            </div>

            <!-- Card 2 -->
            <div class="bg-slate-900/60 backdrop-blur-sm p-6 rounded-2xl border border-slate-800 hover:border-slate-700 transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-500/10 text-emerald-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform border border-emerald-500/20">🕒</div>
                    <span class="text-[11px] font-semibold text-emerald-400 bg-emerald-500/10 px-2 py-0.5 rounded-md border border-emerald-500/20">Riwayat</span>
                </div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Riwayat Peminjaman</p>
                <h3 class="text-3xl font-extrabold text-white mt-1">0</h3>
                <p class="text-xs text-slate-500 mt-2 font-medium">Total buku yang pernah dipinjam</p>
            </div>

            <!-- Card 3 -->
            <div class="bg-slate-900/60 backdrop-blur-sm p-6 rounded-2xl border border-slate-800 hover:border-slate-700 transition-all group">
                <div class="flex items-center justify-between mb-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-500/10 text-amber-400 flex items-center justify-center font-bold text-lg group-hover:scale-110 transition-transform border border-amber-500/20">💳</div>
                    <span class="text-[11px] font-semibold text-amber-400 bg-amber-500/10 px-2 py-0.5 rounded-md border border-amber-500/20">Tagihan</span>
                </div>
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Denda</p>
                <h3 class="text-2xl font-extrabold text-white mt-1">Rp 0</h3>
                <p class="text-xs text-slate-500 mt-2 font-medium">Akumulasi denda keterlambatan</p>
            </div>

        </div>

        <!-- Section Aktivitas / Informasi Tambahan -->
        <div class="bg-slate-900/60 backdrop-blur-sm border border-slate-800 rounded-2xl p-8 shadow-xl">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 border-b border-slate-800 pb-6 mb-6">
                <div>
                    <h3 class="text-base font-bold text-white">Aktivitas Peminjaman Terakhir</h3>
                    <p class="text-xs text-slate-400 mt-0.5">Daftar buku yang sedang Anda pinjam atau antrekan saat ini.</p>
                </div>
                <a href="{{ url('/') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 transition">Cari Buku Baru →</a>
            </div>
            
            <!-- Empty State -->
            <div class="text-center py-10 px-4">
                <div class="w-16 h-16 bg-slate-800/60 text-slate-400 rounded-2xl flex items-center justify-center mx-auto mb-4 text-2xl border border-slate-700">📖</div>
                <h4 class="text-sm font-bold text-slate-200">Belum ada peminjaman aktif