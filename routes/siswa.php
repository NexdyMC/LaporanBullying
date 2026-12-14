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
    Route::get('/riwayat/sync', [RiwayatController::class, 'sync'])->name('riwayat.sync');
    Route::put('/riwayat/{laporan}', [RiwayatController::class, 'update'])->name('riwayat.update');
    Route::delete('/riwayat/{laporan}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
    Route::post('/riwayat/{laporan}/evaluasi', [RiwayatController::class, 'evaluasi'])->name('riwayat.evaluasi');
    Route::delete('/riwayat/{laporan}', [RiwayatController::class, 'destroy'])->name('riwayat.destroy');
    Route::get('/darurat', [DaruratController::class, 'index'])->name('darurat');
    Route::post('/darurat', [DaruratController::class, 'store'])->name('darurat.store');
    Route::post('/darurat/{sosAlert}/lokasi', [DaruratController::class, 'updateLokasi'])->name('darurat.lokasi');
    Route::post('/darurat/{sosAlert}/selesai', [DaruratController::class, 'selesai'])->name('darurat.selesai');
});
