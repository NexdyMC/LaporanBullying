<?php

use App\Http\Controllers\Dashboard\Admin\DashboardController;
use App\Http\Controllers\Dashboard\Admin\KategoriController;
use App\Http\Controllers\Dashboard\Admin\KelasController;
use App\Http\Controllers\Dashboard\Admin\PenggunaController;
use Illuminate\Support\Facades\Route;

// --- Admin --- //

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::redirect('/', '/admin/home');

    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
    Route::get('/kelas', [KelasController::class, 'index'])->name('kelas.index');
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
});
