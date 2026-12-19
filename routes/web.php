<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\RekapController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use Illuminate\Support\Facades\Route;

// ---------- Publik (masyarakat, tanpa login) ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/peta-lokasi', [HomeController::class, 'peta'])->name('lokasi.index');

Route::get('/lapor', [LaporanController::class, 'create'])->name('laporan.create');
Route::post('/lapor', [LaporanController::class, 'store'])->name('laporan.store')->middleware('throttle:10,1');
Route::get('/lapor/berhasil/{kode_tiket}', [LaporanController::class, 'sukses'])->name('laporan.sukses');
Route::get('/cek-status', [LaporanController::class, 'cek'])->name('laporan.cek')->middleware('throttle:30,1');

// ---------- Autentikasi admin ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Admin (wajib login) ----------
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/laporan/{laporan}', [AdminLaporanController::class, 'show'])->name('laporan.show');
    Route::put('/laporan/{laporan}/data', [AdminLaporanController::class, 'updateData'])->name('laporan.update-data');
    Route::put('/laporan/{laporan}', [AdminLaporanController::class, 'update'])->name('laporan.update');

    Route::get('/rekap', [RekapController::class, 'index'])->name('rekap');
    Route::get('/rekap/pdf', [RekapController::class, 'pdf'])->name('rekap.pdf');
});
