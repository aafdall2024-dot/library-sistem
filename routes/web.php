<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\RakBukuController;
use App\Http\Controllers\EksemplarBukuController;
use App\Http\Controllers\BerkasDigitalController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\RiwayatAktivitasController;


// 1. Route Publik (Bisa diakses siapa saja)
Route::get('/', [HomeController::class, 'index']);

// Route Login & Register
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Route Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// 1. Rute untuk Anggota / Pengguna Biasa
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.user');
    })->name('dashboard.user');
});

// 2. Rute Khusus Admin
Route::middleware(['auth', \App\Http\Middleware\AdminMiddleware::class])->group(function () {
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])->name('dashboard.admin');

    // Rute kelola pengguna lainnya (contoh)
    Route::put('/dashboard/pengguna/{id}', [UserManagementController::class, 'update']);
    Route::delete('/dashboard/pengguna/{id}', [UserManagementController::class, 'destroy']);
});

// Manajemen Buku
Route::get('/admin/buku', [BukuController::class, 'index'])->name('buku.index');
Route::post('/admin/buku/store', [BukuController::class, 'store'])->name('buku.store');
Route::post('/admin/buku/update/{id}', [BukuController::class, 'update'])->name('buku.update');
Route::post('/admin/buku/delete/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

Route::prefix('admin')->group(function () {
    // Manajemen Buku (Otomatis membuat semua route CRUD dengan awalan /admin/buku)
    Route::resource('buku', BukuController::class);

    // Manajemen Kategori (Otomatis membuat semua route CRUD dengan awalan /admin/kategori)
    Route::resource('kategori', KategoriController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen Penulis (Disamakan menggunakan Resource & Prefiks Admin)
    Route::resource('penulis', App\Http\Controllers\PenulisController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen Penerbit (Diubah ke sini agar konsisten)
    Route::resource('penerbit', PenerbitController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen Rak Buku
    Route::resource('rak', RakBukuController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen Eksemplar Buku
    Route::resource('eksemplar', EksemplarBukuController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen File Digital (Berkas Digital)
    Route::resource('file-digital', BerkasDigitalController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('anggota', AnggotaController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    Route::resource('pengguna', UserManagementController::class)
        ->only(['index', 'store', 'update', 'destroy']);

    // Manajemen Laporan
    Route::get('/laporan', [App\Http\Controllers\LaporanController::class, 'index'])->name('laporan.index');

    // Manajemen Riwayat Aktivitas (Tambahkan di sini)
    Route::get('/riwayat-aktivitas', [App\Http\Controllers\RiwayatAktivitasController::class, 'index'])->name('riwayat-aktivitas.index');

     

    
});



