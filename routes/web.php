<?php

use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', function () {
    return view('landing.index');
})->name('landing');

// Homepage
Route::get('/beranda', function () {
    return view('home.index');
})->name('home');

// Route autentikasi (register, login, logout)
Route::middleware(['guest', 'throttle:5,1'])->group(function () {
    // Proses daftar akun baru
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register'])->name('register.store');

    // Proses masuk akun
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login'])->name('login.store');
});

// Proses keluar akun
Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Verifikasi OTP
Route::post('/verify-otp', [\App\Http\Controllers\AuthController::class, 'verifyOtp'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('otp.verify');

// Profil
Route::middleware('auth')->group(function () {
    Route::get('/profil', [\App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});

// Verifikasi KTP/NIM: user kirim foto
Route::post('/verifikasi', [\App\Http\Controllers\VerifikasiController::class, 'kirim'])
    ->middleware(['auth', 'throttle:5,1'])
    ->name('verifikasi.kirim');

// Verifikasi KTP/NIM: khusus admin
Route::middleware(['auth', 'role:admin'])->prefix('admin/verifikasi')->name('admin.verifikasi.')->group(function () {
    // Daftar pengajuan yang menunggu
    Route::get('/', [\App\Http\Controllers\VerifikasiController::class, 'daftar'])->name('daftar');

    // Lihat foto KTP/NIM
    Route::get('/{verifikasi}/foto', [\App\Http\Controllers\VerifikasiController::class, 'foto'])->name('foto');

    // Setujui pengajuan
    Route::post('/{verifikasi}/setujui', [\App\Http\Controllers\VerifikasiController::class, 'setujui'])->name('setujui');

    // Tolak pengajuan
    Route::post('/{verifikasi}/tolak', [\App\Http\Controllers\VerifikasiController::class, 'tolak'])->name('tolak');
});