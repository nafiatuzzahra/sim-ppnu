<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik (Pengunjung Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::get('/', [PublicController::class, 'index'])->name('beranda');
Route::get('/berita', [PublicController::class, 'berita'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'detailBerita'])->name('berita.detail');
Route::get('/pendaftaran', [PublicController::class, 'pendaftaran'])->name('pendaftaran');

/*
|--------------------------------------------------------------------------
| Rute Dashboard Utama (Redirect Sesuai Peran)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Rute Khusus Administrator
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/reset-password', [\App\Http\Controllers\Admin\UserController::class, 'resetPassword'])->name('users.reset-password');

    // Profil Pondok (Admin Mengelola)
    Route::get('profil', [\App\Http\Controllers\Admin\ProfilPondokController::class, 'index'])->name('profil.index');
    Route::get('profil/{profil}/edit', [\App\Http\Controllers\Admin\ProfilPondokController::class, 'edit'])->name('profil.edit');
    Route::put('profil/{profil}', [\App\Http\Controllers\Admin\ProfilPondokController::class, 'update'])->name('profil.update');

    // Data Master Admin
    Route::resource('santris', \App\Http\Controllers\Admin\SantriController::class);
    Route::resource('asatidz', \App\Http\Controllers\Admin\AsatidzController::class);
    Route::resource('beritas', \App\Http\Controllers\Admin\BeritaController::class);
    Route::resource('programs', \App\Http\Controllers\ProgramController::class);
    Route::resource('jadwal-piket', \App\Http\Controllers\Admin\JadwalPiketController::class);

    // Iuran & Pembayaran Admin (Masak & Beras)
    Route::resource('jenis-iurans', \App\Http\Controllers\Admin\JenisIuranController::class);
    Route::get('verifikasi', [\App\Http\Controllers\VerifikasiPembayaranController::class, 'index'])->name('verifikasi.index');
    Route::put('verifikasi/{pembayaran}', [\App\Http\Controllers\VerifikasiPembayaranController::class, 'update'])->name('verifikasi.update');
    Route::get('tunai/catat', [\App\Http\Controllers\PembayaranTunaiController::class, 'create'])->name('tunai.create');
    Route::post('tunai/catat', [\App\Http\Controllers\PembayaranTunaiController::class, 'store'])->name('tunai.store');
    
    // Rekap & Export
    Route::get('rekap', [\App\Http\Controllers\RekapPembayaranController::class, 'index'])->name('rekap.index');
    Route::get('rekap/export/excel', [\App\Http\Controllers\RekapPembayaranController::class, 'exportExcel'])->name('rekap.export.excel');
    Route::get('rekap/export/pdf', [\App\Http\Controllers\RekapPembayaranController::class, 'exportPdf'])->name('rekap.export.pdf');
});

/*
|--------------------------------------------------------------------------
| Rute Khusus Pengasuh Pondok (HANYA MEMANTAU / READ-ONLY)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:pengasuh'])->prefix('pengasuh')->name('pengasuh.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'pengasuh'])->name('dashboard');
    
    // Pemantauan Profil Pondok & Program (Read-only)
    Route::get('profil', [\App\Http\Controllers\Pengasuh\ProfilPondokController::class, 'index'])->name('profil.index');
    Route::get('programs', [\App\Http\Controllers\ProgramController::class, 'index'])->name('programs.index');
    
    // Rekap & Export
    Route::get('rekap', [\App\Http\Controllers\RekapPembayaranController::class, 'index'])->name('rekap.index');
    Route::get('rekap/export/excel', [\App\Http\Controllers\RekapPembayaranController::class, 'exportExcel'])->name('rekap.export.excel');
    Route::get('rekap/export/pdf', [\App\Http\Controllers\RekapPembayaranController::class, 'exportPdf'])->name('rekap.export.pdf');
});

/*
|--------------------------------------------------------------------------
| Rute Khusus Bendahara Pondok
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:bendahara'])->prefix('bendahara')->name('bendahara.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'bendahara'])->name('dashboard');

    // Verifikasi SPP & Sampah, Catat Tunai, Rekap & Tunggakan
    Route::get('verifikasi', [\App\Http\Controllers\VerifikasiPembayaranController::class, 'index'])->name('verifikasi.index');
    Route::put('verifikasi/{pembayaran}', [\App\Http\Controllers\VerifikasiPembayaranController::class, 'update'])->name('verifikasi.update');
    Route::get('tunai/catat', [\App\Http\Controllers\PembayaranTunaiController::class, 'create'])->name('tunai.create');
    Route::post('tunai/catat', [\App\Http\Controllers\PembayaranTunaiController::class, 'store'])->name('tunai.store');
    
    // Rekap & Export
    Route::get('rekap', [\App\Http\Controllers\RekapPembayaranController::class, 'index'])->name('rekap.index');
    Route::get('rekap/export/excel', [\App\Http\Controllers\RekapPembayaranController::class, 'exportExcel'])->name('rekap.export.excel');
    Route::get('rekap/export/pdf', [\App\Http\Controllers\RekapPembayaranController::class, 'exportPdf'])->name('rekap.export.pdf');
});

/*
|--------------------------------------------------------------------------
| Rute Khusus Santri
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:santri'])->prefix('santri')->name('santri.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'santri'])->name('dashboard');
    Route::get('piket', [\App\Http\Controllers\Santri\SantriPiketController::class, 'index'])->name('piket');

    // Ajukan Iuran, Kirim WA, Riwayat
    Route::get('bayar', [\App\Http\Controllers\Santri\PembayaranSantriController::class, 'create'])->name('bayar.create');
    Route::post('bayar', [\App\Http\Controllers\Santri\PembayaranSantriController::class, 'store'])->name('bayar.store');
    Route::get('bayar/{pembayaran}/sukses', [\App\Http\Controllers\Santri\PembayaranSantriController::class, 'sukses'])->name('bayar.sukses');
    Route::get('riwayat', [\App\Http\Controllers\Santri\PembayaranSantriController::class, 'riwayat'])->name('riwayat');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
