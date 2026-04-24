<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SuratController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\AsetController;
use App\Http\Controllers\Admin\PengumumanController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/pengumuman', [PublicController::class, 'pengumuman'])->name('pengumuman');
Route::get('/pengumuman/{pengumuman}', [PublicController::class, 'pengumumanShow'])->name('pengumuman.show');
Route::get('/katalog-aset', [PublicController::class, 'katalogAset'])->name('katalog.aset');

// Auth
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Warga
Route::middleware(['auth', 'role:warga'])->prefix('warga')->name('warga.')->group(function () {
    Route::get('/dashboard', [WargaController::class, 'dashboard'])->name('dashboard');

    Route::get('/pengajuan', [WargaController::class, 'pengajuanIndex'])->name('pengajuan.index');
    Route::get('/pengajuan/buat', [WargaController::class, 'pengajuanCreate'])->name('pengajuan.create');
    Route::post('/pengajuan', [WargaController::class, 'pengajuanStore'])->name('pengajuan.store');
    Route::get('/pengajuan/{pengajuan}', [WargaController::class, 'pengajuanShow'])->name('pengajuan.show');

    Route::get('/peminjaman', [WargaController::class, 'peminjamanIndex'])->name('peminjaman.index');
    Route::get('/peminjaman/buat', [WargaController::class, 'peminjamanCreate'])->name('peminjaman.create');
    Route::post('/peminjaman', [WargaController::class, 'peminjamanStore'])->name('peminjaman.store');
});

// Admin & Kepala Desa
Route::middleware(['auth', 'role:admin|kepala_desa'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/surat', [SuratController::class, 'index'])->name('surat.index');
    Route::get('/surat/{surat}', [SuratController::class, 'show'])->name('surat.show');
    Route::post('/surat/{surat}/approve', [SuratController::class, 'approve'])->name('surat.approve');
    Route::post('/surat/{surat}/reject', [SuratController::class, 'reject'])->name('surat.reject');

    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::post('/peminjaman/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('peminjaman.approve');
    Route::post('/peminjaman/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('peminjaman.reject');
    Route::post('/peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'konfirmasiKembali'])->name('peminjaman.kembali');

    Route::resource('aset', AsetController::class);
    Route::resource('pengumuman', PengumumanController::class);
});
