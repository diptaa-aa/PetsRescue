
<?php

use Illuminate\Support\Facades\Route;
use App\Models\Report;

use App\Http\Controllers\RelawanController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\RegistrationController;
use App\Http\Controllers\Auth\LoginController;

// ==========================================
// LANDING PAGE
// ==========================================

Route::get('/', function () {
    return view('landing.index');
})->name('landing');


// ==========================================
// HOMEPAGE
// ==========================================

Route::get('/beranda', function () {

    // Tiga laporan terbaru untuk homepage
    $homeReports = Report::with('primaryPhoto')
        ->where('verification_status', 'terverifikasi')
        ->latest()
        ->take(3)
        ->get();

    // Data koordinat laporan untuk peta homepage
    $homeMapReports = Report::where('verification_status', 'terverifikasi')
        ->whereNotNull('latitude')
        ->whereNotNull('longitude')
        ->latest()
        ->get()
        ->map(function ($report) {
            return [
                'id' => $report->id,
                'title' => $report->title,
                'location' => $report->location_name,
                'city' => $report->city,
                'latitude' => (float) $report->latitude,
                'longitude' => (float) $report->longitude,
                'detail_url' => route('reports.show', $report->id),
            ];
        })
        ->values();

    return view('home.index', compact(
        'homeReports',
        'homeMapReports'
    ));

})->name('home');


// ==========================================
// LOGIN
// ==========================================

Route::get('/login', [LoginController::class, 'create'])
    ->name('login');

Route::post('/login', [LoginController::class, 'store'])
    ->name('login.store');


// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');


// ==========================================
// REGISTRASI
// ==========================================

Route::get('/register', [RegistrationController::class, 'create'])
    ->name('register');

Route::post('/register', [RegistrationController::class, 'store'])
    ->name('register.store');


// ==========================================
// PETA LAPORAN
// ==========================================

Route::get('/peta-laporan', [ReportController::class, 'index'])
    ->name('reports.map');


// ==========================================
// SEMUA LAPORAN
// ==========================================

Route::get('/laporan', [ReportController::class, 'listing'])
    ->name('reports.index');


// ==========================================
// DETAIL LAPORAN
// ==========================================

Route::get('/peta-laporan/{report}', [ReportController::class, 'show'])
    ->name('reports.show');

// ==========================================
// LAPORKAN HEWAN
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/laporkan-hewan', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/laporkan-hewan', [ReportController::class, 'store'])
        ->name('reports.store');

});

// ==========================================
// TENTANG KAMI
// ==========================================

Route::get('/tentang-kami', function () {
    return view('about.index');
})->name('about');


// ==========================================
// RELAWAN
// ==========================================

Route::get('/relawan/antrean', [RelawanController::class, 'antrean'])
    ->name('relawan.antrean');


// ==========================================
// PROFIL PENGGUNA
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/profil', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profil', [ProfileController::class, 'update'])
        ->name('profile.update');

});


// ==========================================
// ANTREAN VERIFIKASI ADMIN
// ==========================================

Route::middleware('auth')->group(function () {
    Route::get('/admin/antrean', [\App\Http\Controllers\AntreanLaporanController::class, 'index'])
        ->name('antrean.index');

    Route::patch('/admin/antrean/{report}', [\App\Http\Controllers\AntreanLaporanController::class, 'putuskan'])
        ->name('antrean.putuskan');
});
