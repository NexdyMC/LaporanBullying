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

    Route::prefix('pengguna')->name('pengguna.')->group(function (): void {
        Route::get('/', [PenggunaController::class, 'index'])->name('index');
        Route::post('/', [PenggunaController::class, 'store'])->name('store');
        Route::put('/{user}', [PenggunaController::class, 'update'])->name('update');
        Route::put('/{user}/reset-password', [PenggunaController::class, 'resetPassword'])->name('reset-password');
        Route::delete('/{user}', [PenggunaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('kelas')->name('kelas.')->group(function (): void {
        Route::get('/', [KelasController::class, 'index'])->name('index');
        Route::post('/', [KelasController::class, 'store'])->name('store');
        Route::put('/{kelas}', [KelasController::class, 'update'])->name('update');
        Route::delete('/{kelas}', [KelasController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('kategori')->name('kategori.')->group(function (): void {
        Route::get('/', [KategoriController::class, 'index'])->name('index');
        Route::post('/', [KategoriController::class, 'store'])->name('store');
        Route::put('/{kategori}', [KategoriController::class, 'update'])->name('update');
        Route::delete('/{kategori}', [KategoriController::class, 'destroy'])->name('destroy');
    });
});
