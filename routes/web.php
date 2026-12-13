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

Route::get('/register', function () {
    return view('auth.register');
});

Route::get('/profil', [ProfileController::class, 'index'])->name('profil');

include 'siswa.php';
include 'guru.php';
include 'sekolah.php';
include 'admin.php';