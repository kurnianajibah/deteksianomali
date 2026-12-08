<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DataHargaController;
use App\Http\Controllers\DeteksiAnomaliController;
use App\Http\Controllers\KomoditasController;
use App\Http\Controllers\PasarController;
use App\Http\Controllers\PublicDashboardController;
use App\Http\Controllers\RekapitulasiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Aplikasi Deteksi Anomali Harga BPS Kota Palembang
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. AREA PUBLIK (Tanpa Login)
// ==========================================
Route::get('/', [PublicDashboardController::class, 'index'])->name('public.dashboard');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');


// ==========================================
// 2. AREA INTERNAL (Memerlukan Login)
// ==========================================
Route::middleware(['auth'])->group(function () {

    // Dashboard Internal (Operator, Kepala Seksi)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Rekapitulasi & Laporan (Dapat dilihat oleh semua pengguna internal)
    Route::get('/rekapitulasi', [RekapitulasiController::class, 'index'])->name('rekapitulasi.index');

    // Lihat Detail Hasil Deteksi (Semua pengguna internal)
    Route::get('/deteksi-anomali/{deteksi}', [DeteksiAnomaliController::class, 'show'])->name('deteksi.show');


    // ==========================================
    // 3. FITUR KHUSUS OPERATOR
    // ==========================================
    Route::middleware(['role:operator'])->group(function () {

        // Pengelolaan Data Harga
        Route::prefix('data-harga')->name('data-harga.')->group(function () {
            Route::get('/', [DataHargaController::class, 'index'])->name('index');
            Route::get('/upload', [DataHargaController::class, 'upload'])->name('upload');
            Route::post('/import', [DataHargaController::class, 'importExcel'])->name('import');
            Route::get('/template', [DataHargaController::class, 'downloadTemplate'])->name('template');
            Route::get('/{dataHarga}/edit', [DataHargaController::class, 'edit'])->name('edit');
            Route::put('/{dataHarga}', [DataHargaController::class, 'update'])->name('update');
            Route::delete('/{dataHarga}', [DataHargaController::class, 'destroy'])->name('destroy');
        });

        // Pelaksanaan Deteksi Anomali
        Route::get('/deteksi-anomali', [DeteksiAnomaliController::class, 'index'])->name('deteksi.index');
        Route::post('/deteksi-anomali/run', [DeteksiAnomaliController::class, 'run'])->name('deteksi.run');
        Route::post('/deteksi-anomali/pemeriksaan/{hasilDeteksi}', [DeteksiAnomaliController::class, 'updatePemeriksaan'])->name('deteksi.pemeriksaan');

        // Master Data Pasar
        Route::prefix('pasar')->name('pasar.')->group(function () {
            Route::get('/', [PasarController::class, 'index'])->name('index');
            Route::post('/', [PasarController::class, 'store'])->name('store');
            Route::put('/{pasar}', [PasarController::class, 'update'])->name('update');
            Route::delete('/{pasar}', [PasarController::class, 'destroy'])->name('destroy');
        });

        // Master Data Komoditas
        Route::prefix('komoditas')->name('komoditas.')->group(function () {
            Route::get('/', [KomoditasController::class, 'index'])->name('index');
            Route::post('/', [KomoditasController::class, 'store'])->name('store');
            Route::put('/{komoditas}', [KomoditasController::class, 'update'])->name('update');
            Route::delete('/{komoditas}', [KomoditasController::class, 'destroy'])->name('destroy');
        });

        // SEMENTARA: Manajemen Pengguna tetap dibuka untuk Operator.
        // Keputusan (dipertahankan atau dihapus) diambil di langkah 6.
        Route::resource('users', UserController::class)->except(['show']);
    });

});