<?php

use App\Http\Controllers\Dashboard\Siswa\BerandaController;
use App\Http\Controllers\Dashboard\Siswa\DaruratController;
use App\Http\Controllers\Dashboard\Siswa\LaporanController;
use App\Http\Controllers\Dashboard\Siswa\RiwayatController;
use Illuminate\Support\Facades\Route;

// --- Siswa --- //

Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function (): void {
    Route::redirect('/', '/siswa/home');

    Route::get('/home', [BerandaController::class, 'index'])->name('home');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/buat', [LaporanController::class, 'create'])->name('laporan.create');
    Route::post('/laporan', [LaporanController::class, 'store'])->name('laporan.store');

    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/darurat', [DaruratController::class, 'index'])->name('darurat');
});
