<?php

use App\Http\Controllers\Dashboard\Guru\Bk\DashboardController as BkDashboardController;
use App\Http\Controllers\Dashboard\Guru\Bk\LaporanController as BkLaporanController;
use App\Http\Controllers\Dashboard\Guru\Bk\ReopenController as BkReopenController;
use App\Http\Controllers\Dashboard\Guru\Bk\SosController as BkSosController;
use App\Http\Controllers\Dashboard\Guru\Wali\DashboardController as WaliDashboardController;
use App\Http\Controllers\Dashboard\Guru\Wali\LaporanController as WaliLaporanController;
use App\Http\Controllers\Dashboard\Guru\Wali\SiswaController as WaliSiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Guru BK & Wali Kelas (sesuai docs/flowchart-bk-wali.html)
|--------------------------------------------------------------------------
| Model kolaborasi serentak:
| - Guru BK   : peninjau bukti, eksekutor tindak lanjut, reopen & SOS.
| - Wali Kelas: pemantau siswa kelasnya & input catatan observasi.
*/

Route::prefix('guru')->name('guru.')->group(function (): void {
    Route::redirect('/', '/guru/bk/home');

    // --- Guru BK --- //
    Route::prefix('bk')->name('bk.')->group(function (): void {
        Route::get('/home', [BkDashboardController::class, 'index'])->name('home');
        Route::get('/laporan', [BkLaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/{id}/tanggapan', [BkLaporanController::class, 'storeTanggapan'])->name('laporan.tanggapan');
        Route::get('/reopen', [BkReopenController::class, 'index'])->name('reopen.index');
        Route::get('/sos', [BkSosController::class, 'index'])->name('sos.index');
    });

    // --- Wali Kelas --- //
    Route::prefix('wali')->name('wali.')->group(function (): void {
        Route::get('/home', [WaliDashboardController::class, 'index'])->name('home');
        Route::get('/laporan', [WaliLaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/{id}/observasi', [WaliLaporanController::class, 'storeObservasi'])->name('laporan.observasi');
        Route::get('/siswa', [WaliSiswaController::class, 'index'])->name('siswa.index');
    });
});
