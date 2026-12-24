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

Route::get('/relawan/antrean', [\App\Http\Controllers\RelawanController::class, 'antrean']);
