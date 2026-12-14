<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});

// --- auth --- //

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/forgot-password', function () {
    return view('auth.forgot');
});

Route::get('/reset-password', function () {
    return view('auth.reset');
});

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

Route::get('/lengkapi-data', [AuthController::class, 'showLengkapiData'])->name('lengkapi-data');
Route::post('/lengkapi-data', [AuthController::class, 'storeLengkapiData'])->name('lengkapi-data.post');
Route::get('/menunggu-persetujuan', [AuthController::class, 'menungguPersetujuan'])->name('menunggu-persetujuan');

Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

Route::get('/profil', [ProfileController::class, 'index'])->middleware('auth')->name('profil');

include 'siswa.php';
include 'guru.php';
include 'sekolah.php';
include 'admin.php';