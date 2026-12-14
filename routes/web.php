<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;

// Halaman pengunjung
Route::get('/', [PengunjungController::class, 'beranda'])->name('beranda');
Route::get('/koleksi', [PengunjungController::class, 'index'])->name('pengunjung.koleksi.index');
Route::get('/koleksi/{koleksi}', [PengunjungController::class, 'show'])->name('pengunjung.koleksi.show');

// Login admin
Route::get('/admin/login', [AuthController::class, 'index'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.process');

// Halaman admin wajib login
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::resource('koleksi', KoleksiController::class);
    Route::resource('kategori', KategoriController::class);

    Route::get('/laporan/koleksi', [LaporanController::class, 'koleksi'])
        ->name('laporan.koleksi');

    Route::get('/laporan/koleksi/pdf', [LaporanController::class, 'cetakPdf'])
        ->name('laporan.koleksi.pdf');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});