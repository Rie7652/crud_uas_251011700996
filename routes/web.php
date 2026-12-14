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

    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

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

    // Menyalin gambar lama ke penyimpanan permanen
    Route::get('/salin-gambar-lama', function () {

        $daftarGambar = [
            'ivU0wqXSevdmkFbucPWhS7zRD8tZ09ecFvyFuHxp.jpg',
            'uwXhdKUB3eHaiQaQX3ySlfdiscpUIjpaRfYvScS2.jpg',
            'Xqu8uTnwKr1pULri9NfoKIY5vKpQ3aFo5ZQjzsmZ.jpg',
        ];

        $berhasil = 0;

        foreach ($daftarGambar as $nama) {
            $sumber = public_path('storage/koleksi/' . $nama);

            if (file_exists($sumber)) {
                Storage::disk('public')->put(
                    'koleksi/' . $nama,
                    file_get_contents($sumber)
                );

                $berhasil++;
            }
        }

        return 'Berhasil menyalin ' . $berhasil . ' dari 3 gambar lama.';
    })->name('salin.gambar.lama');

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