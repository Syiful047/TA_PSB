<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\Pendaftaran;

use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PublikPendaftaranController;
use App\Http\Controllers\Admin\PendaftaranController;
use App\Http\Controllers\Admin\GaleriController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/

Route::get('/', [BerandaController::class, 'index'])->name('home');
Route::get('/sejarah', fn() => view('pages.sejarah'))->name('sejarah');
Route::get('/vimis', fn() => view('pages.vimis'))->name('vimis');
Route::get('/pendaftaran', fn() => view('pages.pendaftaran'))->name('pendaftaran');
Route::get('/informasi-psb', fn() => view('pages.informasi_psb'))->name('informasi_psb');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak'); // Sebaiknya pakai controller
Route::post('/kontak', [KontakController::class, 'kirim'])->name('kontak.kirim');

// Cek status berdasarkan NIK
Route::get('/status', function (Request $request) {
    $pendaftar = null;
    if ($request->has('nik')) {
        $pendaftar = Pendaftaran::where('nik', $request->nik)->first();
    }
    return view('pages.status', compact('pendaftar'));
})->name('status');

/*
|--------------------------------------------------------------------------
| AUTHENTICATION ROUTES
|--------------------------------------------------------------------------
*/

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (USER & OTP)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {
    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Submit Pendaftaran
    Route::post('/pendaftaran', [PublikPendaftaranController::class, 'store'])->name('pendaftaran.store');

    // Verifikasi OTP (Hanya satu definisi rute saja)
    Route::get('/verifikasi-otp', [AuthController::class, 'otpForm'])->name('otp.form');
    Route::post('/verifikasi-otp', [AuthController::class, 'verifikasiOtp'])->name('otp.verifikasi');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES (PROTECTED)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    // 📊 Dashboard
    Route::get('/dashboard', [PendaftaranController::class, 'dashboard'])->name('admin.dashboard');

    // 📩 Pesan/Kontak
    Route::get('/pesan', [AdminController::class, 'kontak'])->name('admin.kontak');
    Route::delete('/pesan/{id}', [AdminController::class, 'hapus'])->name('admin.pesan.hapus');

    // 📋 Manajemen Pendaftar
    Route::controller(PendaftaranController::class)->group(function () {
        Route::get('/pendaftar', 'index')->name('admin.pendaftar');
        Route::get('/pendaftar/{id}', 'show')->name('admin.pendaftar.show');
        Route::get('/pendaftar/{id}/edit', 'edit')->name('admin.pendaftar.edit');
        Route::put('/pendaftar/{id}', 'update')->name('admin.pendaftar.update');
        Route::delete('/pendaftar/{id}', 'destroy')->name('admin.pendaftar.delete');
    });

    // 🖼️ Manajemen Galeri
    Route::controller(GaleriController::class)->group(function () {
        Route::get('/galeri', 'index')->name('admin.galeri');
        Route::post('/galeri', 'store')->name('admin.galeri.store');
        Route::get('/galeri/{id}/edit', 'edit')->name('admin.galeri.edit');
        Route::put('/galeri/{id}', 'update')->name('admin.galeri.update');
        Route::delete('/galeri/{id}', 'destroy')->name('admin.galeri.delete');
    });

    // 👤 🔥 TAMBAHKAN DI SINI (MANAGEMENT USER)
    Route::controller(AuthController::class)->group(function () {
        Route::get('/users', 'indexUser')->name('admin.users');
        Route::get('/users/{id}/edit', 'editUser')->name('admin.users.edit');
        Route::put('/users/{id}', 'updateUser')->name('admin.users.update');
        Route::delete('/users/{id}', 'deleteUser')->name('admin.users.delete');
    });
});
