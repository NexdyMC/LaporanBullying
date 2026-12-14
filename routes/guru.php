<?php

use App\Http\Controllers\Dashboard\ExportController;
use App\Http\Controllers\Dashboard\Guru\Bk\DashboardController as BkDashboardController;
use App\Http\Controllers\Dashboard\Guru\Bk\LaporanController as BkLaporanController;
use App\Http\Controllers\Dashboard\Guru\Bk\PemantauanController as BkPemantauanController;
use App\Http\Controllers\Dashboard\Guru\Bk\ReopenController as BkReopenController;
use App\Http\Controllers\Dashboard\Guru\Bk\SosController as BkSosController;
use App\Http\Controllers\Dashboard\SettingsController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes Guru BK (3 Role: admin, guru_bk, siswa)
|--------------------------------------------------------------------------
| 7 Menu Dashboard Guru BK:
| 1. Dashboard          (/guru/bk/home)
| 2. Laporan Masuk      (/guru/bk/laporan)
| 3. Manajemen Kasus    (/guru/bk/kasus)
| 4. Konseling          (/guru/bk/konseling)
| 5. Tugas Pemantauan   (/guru/bk/pemantauan)
| 6. Export Data        (/guru/bk/export)
| 7. Pengaturan Website (/guru/bk/pengaturan)
*/

Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru_bk'])->group(function (): void {
    Route::redirect('/', '/guru/bk/home');

    Route::prefix('bk')->name('bk.')->group(function (): void {
        Route::get('/home', [BkDashboardController::class, 'index'])->name('home');
        Route::get('/laporan', [BkLaporanController::class, 'index'])->name('laporan.index');
        Route::post('/laporan/{id}/tanggapan', [BkLaporanController::class, 'storeTanggapan'])->name('laporan.tanggapan');
        Route::delete('/laporan/{laporan}', [BkLaporanController::class, 'destroy'])->name('laporan.destroy');

        Route::get('/kasus', [BkReopenController::class, 'index'])->name('kasus.index');
        Route::post('/kasus/{id}/tindak-lanjut', [BkReopenController::class, 'storeTindakLanjut'])->name('kasus.tindak-lanjut');
        Route::post('/kasus/{id}/selesai', [BkReopenController::class, 'markSelesai'])->name('kasus.selesai');
        Route::get('/reopen', [BkReopenController::class, 'index'])->name('reopen.index');
        Route::get('/konseling', [BkSosController::class, 'index'])->name('konseling.index');
        Route::post('/konseling', [BkSosController::class, 'store'])->name('konseling.store');
        Route::get('/sos', [BkSosController::class, 'index'])->name('sos.index');
        Route::get('/sos/aktif', [BkSosController::class, 'aktif'])->name('sos.aktif');
        Route::post('/sos/{sosAlert}/selesai', [BkSosController::class, 'selesai'])->name('sos.selesai');
        Route::get('/export', [ExportController::class, 'index'])->name('export.index');
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');

        Route::get('/pemantauan', [BkPemantauanController::class, 'index'])->name('pemantauan.index');
        Route::post('/pemantauan', [BkPemantauanController::class, 'store'])->name('pemantauan.store');
        Route::get('/export', [ExportController::class, 'index'])->name('export.index');
        Route::get('/pengaturan', [SettingsController::class, 'index'])->name('pengaturan.index');
    });
});
