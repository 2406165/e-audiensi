<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('cara-kerja', function () {
    return view('cara-kerja');
})->name('cara-kerja');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login'])->middleware('throttle:6,1');

    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);
});

Route::post('logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Socialite Routes (Google)
Route::middleware('guest')->group(function () {
    Route::get('auth/google', [\App\Http\Controllers\Auth\SocialAuthController::class, 'redirectToGoogle'])->name('auth.google');
    Route::get('auth/google/callback', [\App\Http\Controllers\Auth\SocialAuthController::class, 'handleGoogleCallback']);
});

// ==============================================================================
// 2. ROUTES PEMOHON (Masyarakat/Instansi)
// ==============================================================================
Route::prefix('pemohon')
    ->name('pemohon.')
    ->middleware(['auth', 'role:Pemohon'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Pemohon\DashboardController::class, 'index'])->name('dashboard');
        
        // Audience Routes
        Route::get('/pengajuan/create', [\App\Http\Controllers\Pemohon\AudienceController::class, 'create'])->name('pengajuan.create');
        Route::post('/pengajuan', [\App\Http\Controllers\Pemohon\AudienceController::class, 'store'])->name('pengajuan.store')->middleware('throttle:3,1');
        
        // Tracking Routes
        Route::get('/tracking', [\App\Http\Controllers\Pemohon\AudienceController::class, 'tracking'])->name('tracking.index');
        Route::get('/tracking/{id}', [\App\Http\Controllers\Pemohon\AudienceController::class, 'showTracking'])->name('tracking.show');
        
        // Kotak Masuk Routes
        Route::get('/kotak-masuk', [\App\Http\Controllers\Pemohon\AudienceController::class, 'kotakMasuk'])->name('kotak-masuk.index');
        
        // Profile Routes
        Route::get('/profile', [\App\Http\Controllers\Pemohon\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\Pemohon\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profile/reveal-nik', [\App\Http\Controllers\Pemohon\ProfileController::class, 'revealNik'])->name('profile.reveal-nik');
    });

// ==============================================================================
// 3. ROUTES TU (Tata Usaha)
// ==============================================================================
Route::prefix('tu')
    ->name('tu.')
    ->middleware(['auth', 'role:TU'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Tu\DashboardController::class, 'index'])->name('dashboard');
        
        // Kelola Surat Masuk
        Route::get('/surat-masuk', [\App\Http\Controllers\Tu\SuratMasukController::class, 'index'])->name('surat-masuk.index');
        Route::get('/surat-masuk/{id}', [\App\Http\Controllers\Tu\SuratMasukController::class, 'show'])->name('surat-masuk.show');
        Route::post('/surat-masuk/{id}/verifikasi', [\App\Http\Controllers\Tu\SuratMasukController::class, 'verifikasi'])->name('surat-masuk.verifikasi');
        
        // Manajemen Disposisi
        Route::get('/disposisi', [\App\Http\Controllers\Tu\DisposisiController::class, 'index'])->name('disposisi.index');
        Route::post('/disposisi/{id}/forward', [\App\Http\Controllers\Tu\DisposisiController::class, 'forward'])->name('disposisi.forward');
        
        // Pembuatan Surat Balasan
        Route::get('/surat-balasan', [\App\Http\Controllers\Tu\SuratBalasanController::class, 'index'])->name('surat-balasan.index');
        Route::post('/surat-balasan/{id}/upload', [\App\Http\Controllers\Tu\SuratBalasanController::class, 'upload'])->name('surat-balasan.upload');
        
        // Arsip & Laporan
        Route::get('/arsip', [\App\Http\Controllers\Tu\ArsipController::class, 'index'])->name('arsip.index');
        Route::post('/arsip/{id}/upload-dokumen', [\App\Http\Controllers\Tu\ArsipController::class, 'uploadDokumen'])->name('arsip.upload-dokumen');
        
        // Profile Routes
        Route::get('/profile', [\App\Http\Controllers\Tu\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\Tu\ProfileController::class, 'update'])->name('profile.update');
    });

// ==============================================================================
// 4. ROUTES PIMPINAN
// ==============================================================================
Route::prefix('pimpinan')
    ->name('pimpinan.')
    ->middleware(['auth', 'role:Pimpinan'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Pimpinan\DashboardController::class, 'index'])->name('dashboard');
        
        // Telaah & Disposisi
        Route::get('/disposisi', [\App\Http\Controllers\Pimpinan\DisposisiController::class, 'index'])->name('disposisi.index');
        Route::post('/disposisi/{id}/forward', [\App\Http\Controllers\Pimpinan\DisposisiController::class, 'forward'])->name('disposisi.forward');
        
        // Arahan Penjadwalan Ulang
        Route::get('/reschedule', [\App\Http\Controllers\Pimpinan\RescheduleController::class, 'index'])->name('reschedule.index');
        Route::post('/reschedule/{id}/process', [\App\Http\Controllers\Pimpinan\RescheduleController::class, 'process'])->name('reschedule.process');
        
        // Profile Routes
        Route::get('/profile', [\App\Http\Controllers\Pimpinan\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\Pimpinan\ProfileController::class, 'update'])->name('profile.update');
    });
// ==============================================================================
// 5. ROUTES SEKWAN
// ==============================================================================
Route::prefix('sekwan')
    ->name('sekwan.')
    ->middleware(['auth', 'role:Sekwan'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Sekwan\DashboardController::class, 'index'])->name('dashboard');

        // Disposisi Masuk & Teruskan
        Route::get('/disposisi', [\App\Http\Controllers\Sekwan\DisposisiController::class, 'index'])->name('disposisi.index');
        Route::post('/disposisi/{id}/forward', [\App\Http\Controllers\Sekwan\DisposisiController::class, 'forward'])->name('disposisi.forward');

        // Profile Routes
        Route::get('/profile', [\App\Http\Controllers\Sekwan\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\Sekwan\ProfileController::class, 'update'])->name('profile.update');
    });


// ==============================================================================
// 6. ROUTES KABAG UMUM
// ==============================================================================
Route::prefix('kabag-umum')
    ->name('kabag-umum.')
    ->middleware(['auth', 'role:Kabag Umum'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\KabagUmum\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/disposisi', [\App\Http\Controllers\KabagUmum\DisposisiController::class, 'index'])->name('disposisi.index');
        Route::post('/disposisi/{id}/forward', [\App\Http\Controllers\KabagUmum\DisposisiController::class, 'forward'])->name('disposisi.forward');
        Route::get('/reschedule', [\App\Http\Controllers\KabagUmum\RescheduleController::class, 'index'])->name('reschedule.index');
        Route::post('/reschedule/{id}/instruct-tu', [\App\Http\Controllers\KabagUmum\RescheduleController::class, 'instructTU'])->name('reschedule.instruct-tu');
        Route::get('/profile', [\App\Http\Controllers\KabagUmum\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\KabagUmum\ProfileController::class, 'update'])->name('profile.update');
    });

// ==============================================================================
// 7. ROUTES NOTULEN KOMISI
// ==============================================================================
Route::prefix('notulen-komisi')
    ->name('notulen-komisi.')
    ->middleware(['auth', 'role:Notulen Komisi'])
    ->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\NotulenKomisi\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/jadwal', [\App\Http\Controllers\NotulenKomisi\JadwalController::class, 'index'])->name('jadwal.index');
        Route::get('/tindak-lanjut', [\App\Http\Controllers\NotulenKomisi\TindakLanjutController::class, 'index'])->name('tindak-lanjut.index');
        Route::post('/tindak-lanjut/{id}/approve', [\App\Http\Controllers\NotulenKomisi\TindakLanjutController::class, 'approve'])->name('tindak-lanjut.approve');
        Route::post('/tindak-lanjut/{id}/reject', [\App\Http\Controllers\NotulenKomisi\TindakLanjutController::class, 'reject'])->name('tindak-lanjut.reject');
        Route::get('/profile', [\App\Http\Controllers\NotulenKomisi\ProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile', [\App\Http\Controllers\NotulenKomisi\ProfileController::class, 'update'])->name('profile.update');
    });
