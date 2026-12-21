<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\RakBukuController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\BerkasDigitalController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AnggotaProfileController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\RiwayatAktivitasController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\Admin\ProfileController;



// 1. Route Publik (Bisa diakses siapa saja)
Route::get('/', [HomeController::class, 'index']);

// Route Login & Register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Rute untuk Anggota / Pengguna Biasa (DI LUAR prefix admin)
Route::middleware(['auth'])->group(function () {

    // Melengkapi data buku: nama penerbit, id kategori (untuk filter), dan stok dari eksemplar
    $perkayaBuku = function ($koleksi) {
        $penerbit = \Illuminate\Support\Facades\DB::table('penerbit')->pluck('nama_penerbit', 'id');

        $kategoriPerBuku = collect();
        if (
            \Illuminate\Support\Facades\Schema::hasTable('buku_kategori')
            && \Illuminate\Support\Facades\Schema::hasColumn('buku_kategori', 'kategori_id')
        ) {
            $kategoriPerBuku = \Illuminate\Support\Facades\DB::table('buku_kategori')
                ->get()
                ->groupBy('buku_id')
                ->map(fn($baris) => $baris->pluck('kategori_id')->implode(','));
        }

        return $koleksi->map(function ($b) use ($penerbit, $kategoriPerBuku) {
            $q = \Illuminate\Support\Facades\DB::table('eksemplar_buku')
                ->where('buku_id', $b->id)
                ->where('status', 'Tersedia');

            if (\Illuminate\Support\Facades\Schema::hasColumn('eksemplar_buku', 'kondisi')) {
                $q->where('kondisi', 'Baik');
            }

            $b->stok_tersedia = $q->count();
            $b->nama_penerbit = $penerbit[$b->publisher_id] ?? '-';
            $b->kategori_ids  = $kategoriPerBuku[$b->id] ?? '';

            return $b;
        });
    };

    Route::get('/dashboard', function () {
        return redirect()->route('dashboard.anggota');
    })->name('dashboard.user');

    Route::get('/dashboard/anggota', function () use ($perkayaBuku) {
        $userId    = \Illuminate\Support\Facades\Auth::id();
        $anggota   = \Illuminate\Support\Facades\DB::table('anggota')->where('user_id', $userId)->whereNull('deleted_at')->first();
        $anggotaId = $anggota->id ?? 0;

        $pinjamanAktif = \Illuminate\Support\Facades\DB::table('peminjaman as p')
            ->leftJoin('detail_peminjaman as d', 'd.peminjaman_id', '=', 'p.id')
            ->leftJoin('eksemplar_buku as e', 'e.id', '=', 'd.eksemplar_id')
            ->leftJoin('buku as b', 'b.id', '=', 'e.buku_id')
            ->where('p.anggota_id', $anggotaId)
            ->where('p.status', 'Aktif')
            ->orderByDesc('p.id')
            ->select('p.*', 'p.tanggal_jatuh_tempo as jatuh_tempo', 'b.judul')
            ->get();

        $sedangDipinjam = $pinjamanAktif->count();
        $totalRiwayat   = \Illuminate\Support\Facades\DB::table('peminjaman')->where('anggota_id', $anggotaId)->count();
        $totalDenda     = (float) \Illuminate\Support\Facades\DB::table('denda as dn')
            ->join('peminjaman as p', 'p.id', '=', 'dn.id_peminjaman')
            ->where('p.anggota_id', $anggotaId)
            ->where('dn.status', 'BELUM_BAYAR')
            ->sum('dn.jumlah_denda');
        $bukuTerbaru    = $perkayaBuku(\App\Models\Buku::orderByDesc('id')->take(10)->get());

        return view('dashboard.user', compact('sedangDipinjam', 'totalRiwayat', 'totalDenda', 'pinjamanAktif', 'bukuTerbaru'));
    })->name('dashboard.anggota');

    Route::get('/katalog', fn() => redirect('/anggota/katalog'));

    Route::get('/anggota/katalog', function () use ($perkayaBuku) {
        $bukuList = $perkayaBuku(\App\Models\Buku::orderByDesc('id')->get());
        $kategoriList = \Illuminate\Support\Facades\DB::table('kategori')->get();
        $penerbitList = \Illuminate\Support\Facades\DB::table('penerbit')->get();

        return view('katalog.index', compact('bukuList', 'kategoriList', 'penerbitList'));
    })->name('anggota.katalog');

    Route::get('/anggota/pinjam/{id}', function ($id) {
        $buku = \App\Models\Buku::findOrFail($id);

        return back()->with('success', 'Permintaan pinjam buku "' . $buku->judul . '" berhasil diproses.');
    })->name('anggota.pinjam.show');

    Route::post('/anggota/pinjam/{id}', function (\Illuminate\Http\Request $request, $id) {
        $buku   = \App\Models\Buku::findOrFail($id);
        $userId = \Illuminate\Support\Facades\Auth::id();

        $anggota = \Illuminate\Support\Facades\DB::table('anggota')
            ->where('user_id', $userId)->whereNull('deleted_at')
            ->first();

        if (!$anggota) {
            return back()->with('error', 'Akun kamu belum terdaftar sebagai anggota. Hubungi petugas perpustakaan.');
        }

        $anggotaId = $anggota->id;

        $petugasId = \Illuminate\Support\Facades\DB::table('users')
            ->where('id', '!=', $userId)
            ->value('id') ?? $userId;

        try {
            \Illuminate\Support\Facades\DB::transaction(function () use ($buku, $anggotaId, $petugasId) {
                // Cek kuota pinjam (aturan sama dengan admin)
                $anggotaRow = \Illuminate\Support\Facades\DB::table('anggota')
                    ->where('id', $anggotaId)
                    ->lockForUpdate()
                    ->first();

                $sedangDipinjam = \Illuminate\Support\Facades\DB::table('detail_peminjaman as d')
                    ->join('peminjaman as p', 'p.id', '=', 'd.peminjaman_id')
                    ->where('p.anggota_id', $anggotaId)
                    ->where('d.status', 'Dipinjam')
                    ->count();

                abort_if(
                    $sedangDipinjam >= (int) $anggotaRow->maksimal_peminjaman,
                    422,
                    'Kuota pinjam kamu sudah penuh (maksimal ' . $anggotaRow->maksimal_peminjaman . ' buku).'
                );

                // Ambil satu eksemplar yang benar-benar tersedia (dikunci agar tidak bentrok)
                $q = \Illuminate\Support\Facades\DB::table('eksemplar_buku')
                    ->where('buku_id', $buku->id)
                    ->where('status', 'Tersedia');

                if (\Illuminate\Support\Facades\Schema::hasColumn('eksemplar_buku', 'kondisi')) {
                    $q->where('kondisi', 'Baik');
                }

                $eksemplarId = $q->lockForUpdate()->value('id');

                abort_if(!$eksemplarId, 422, 'Eksemplar buku ini sedang tidak tersedia.');

                $peminjamanId = \Illuminate\Support\Facades\DB::table('peminjaman')->insertGetId([
                    'kode_transaksi'      => 'PJM-' . now()->format('YmdHis') . '-' . rand(10, 99),
                    'anggota_id'          => $anggotaId,
                    'petugas_id'          => $petugasId,
                    'tanggal_pinjam'      => now()->toDateString(),
                    'tanggal_jatuh_tempo' => now()->addDays(7)->toDateString(),
                    'status'              => 'Aktif',
                ]);

                \Illuminate\Support\Facades\DB::table('detail_peminjaman')->insert([
                    'peminjaman_id' => $peminjamanId,
                    'eksemplar_id'  => $eksemplarId,
                    'status'        => 'Dipinjam',
                ]);

                \Illuminate\Support\Facades\DB::table('eksemplar_buku')
                    ->where('id', $eksemplarId)
                    ->update(['status' => 'Dipinjam']);
            });
        } catch (\Symfony\Component\HttpKernel\Exception\HttpException $e) {
            // Kuota penuh / stok habis: kembali ke halaman sebelumnya dengan pesan
            return back()->with('error', $e->getMessage());
        }

        return redirect('/anggota/peminjaman')
            ->with('success', 'Buku "' . $buku->judul . '" berhasil dipinjam.');
    })->name('anggota.pinjam.store');

    Route::get('/anggota/peminjaman', function () {
        $userId = \Illuminate\Support\Facades\Auth::id();

        $anggota = \Illuminate\Support\Facades\DB::table('anggota')
            ->where('user_id', $userId)->whereNull('deleted_at')
            ->first();

        $anggotaId = $anggota->id ?? 0;

        $peminjamanList = \Illuminate\Support\Facades\DB::table('peminjaman')
            ->where('anggota_id', $anggotaId)
            ->orderByDesc('id')
            ->get();

        return view('anggota.peminjaman', compact('peminjamanList'));
    })->name('anggota.peminjaman');
});

// 2. Dasbor (masing-masing role punya dasbornya sendiri)
Route::middleware(['auth', 'role:1'])->get('/dashboard/admin', [DashboardController::class, 'index'])
    ->name('dashboard.admin');

Route::middleware(['auth', 'role:2'])->get('/dashboard/petugas', [PetugasDashboardController::class, 'index'])
    ->name('dashboard.petugas');

// 3. Profil (dipakai admin dan petugas lewat layout yang sama)
Route::middleware(['auth', 'role:1,2'])->prefix('dashboard/admin')->group(function () {
    Route::get('/profil', [ProfileController::class, 'show'])->name('admin.profile');
    Route::put('/profil', [ProfileController::class, 'update'])->name('admin.profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('admin.profile.password');
});

// Profil anggota
Route::middleware(['auth', 'role:3'])->prefix('anggota/profil')->group(function () {
    Route::get('/', [AnggotaProfileController::class, 'show'])->name('anggota.profile');
    Route::put('/', [AnggotaProfileController::class, 'update'])->name('anggota.profile.update');
    Route::put('/password', [AnggotaProfileController::class, 'password'])->name('anggota.profile.password');
});


// 4. Halaman yang dipakai ADMIN dan PETUGAS
Route::middleware(['auth', 'role:1,2'])->group(function () {

    // Manajemen Buku
    Route::get('/admin/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::post('/admin/buku/store', [BukuController::class, 'store'])->name('buku.store');
    Route::post('/admin/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::post('/admin/buku/delete/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
    Route::get('/admin/buku/{id}', [BukuController::class, 'show'])->name('buku.show');
    Route::post('/admin/buku/bulk', [BukuController::class, 'bulkStore'])->name('buku.bulk');

    Route::prefix('admin')->group(function () {
        // Manajemen Buku (Otomatis membuat semua route CRUD dengan awalan /admin/buku)
        Route::resource('buku', BukuController::class);

        // Manajemen Kategori
        Route::resource('kategori', KategoriController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Penulis
        Route::resource('penulis', App\Http\Controllers\PenulisController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Penerbit
        Route::resource('penerbit', PenerbitController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Rak Buku
        Route::resource('rak', RakBukuController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Eksemplar Buku
        Route::resource('eksemplar', EksemplarBukuController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen File Digital (Berkas Digital)
        Route::post('/file-digital/cek-link', [BerkasDigitalController::class, 'cekLink'])
            ->name('file-digital.cek-link');
        Route::resource('file-digital', BerkasDigitalController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Anggota
        Route::resource('anggota', AnggotaController::class)
            ->only(['index', 'store', 'update', 'destroy']);

        // Manajemen Laporan
        Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');

        // Peminjaman & Pengembalian
        Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
        Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');

        Route::get('pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('peminjaman/{id}/kembali', [PeminjamanController::class, 'formKembali'])->name('peminjaman.kembali.form');
        Route::post('peminjaman/{id}/kembali', [PeminjamanController::class, 'kembali'])->name('peminjaman.kembali');
        Route::post('peminjaman/{id}/lunasi-denda', [PeminjamanController::class, 'lunasi'])->name('peminjaman.denda.lunas');
    });
});

// 5. Khusus ADMIN
Route::middleware(['auth', 'role:1'])->prefix('admin')->group(function () {
    // Kelola data petugas → /admin/petugas (route name: petugas.index, petugas.store, dst.)
    Route::resource('petugas', PetugasController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Riwayat Aktivitas
    Route::get('/riwayat-aktivitas', [RiwayatAktivitasController::class, 'index'])
        ->name('riwayat-aktivitas.index');
});
