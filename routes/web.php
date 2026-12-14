<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\KoleksiController;
use App\Http\Controllers\PengunjungController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;

// Menampilkan gambar lama dan gambar hasil upload
Route::get('/media/{path}', function ($path) {
    // Cek gambar di penyimpanan Laravel
    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

    // Jika tidak ditemukan, cek folder gambar lama
    $file = public_path('storage/' . $path);
    $folder = realpath(public_path('storage'));
    $realFile = realpath($file);

    abort_unless(
        $realFile && $folder &&
        str_starts_with($realFile, $folder . DIRECTORY_SEPARATOR) &&
        is_file($realFile),
        404
    );

    return response()->file($realFile);
})->where('path', '.*')->name('media');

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