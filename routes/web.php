<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StokHarianController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::redirect('/', '/dashboard');
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('barang', BarangController::class)->except('show');
    Route::get('/stok-harian/input', [StokHarianController::class, 'input'])->name('stok-harian.input');
    Route::post('/stok-harian/simpan', [StokHarianController::class, 'simpan'])->name('stok-harian.simpan');
    Route::get('/stok-harian/riwayat', [StokHarianController::class, 'riwayat'])->name('stok-harian.riwayat');
    Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
});
