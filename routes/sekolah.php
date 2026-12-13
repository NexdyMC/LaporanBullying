<?php

use App\Http\Controllers\Dashboard\Sekolah\DashboardController;
use App\Http\Controllers\Dashboard\Sekolah\LaporanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Kepala Sekolah
|--------------------------------------------------------------------------
| Pemantauan ringkasan statistik & rekap laporan perundungan sekolah.
*/

Route::prefix('sekolah')->name('sekolah.')->group(function (): void {
    Route::redirect('/', '/sekolah/home');

    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
