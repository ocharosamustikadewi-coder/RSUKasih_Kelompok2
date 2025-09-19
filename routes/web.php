<?php 

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DokterController;

// ============================
// Halaman Utama
// ============================
Route::get('/', function () {
    return redirect()->route('login');
});

// ============================
// Autentikasi
// ============================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// Dashboard (hanya untuk user login)
// ============================
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/konsultasi', [KonsultasiController::class, 'create'])->name('konsultasi.create');
    Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store');
});

// ============================
// Halaman statis
// ============================
Route::view('/about', 'about')->name('about');

// ============================
// Kontak
// ============================
Route::get('/kontak', [ContactController::class, 'index'])->name('kontak');

// ============================
// Cari Dokter
// ============================
Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
