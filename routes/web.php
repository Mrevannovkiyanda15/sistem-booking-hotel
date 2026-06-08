<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\UlasanController;
use App\Http\Controllers\KamarController;
use App\Http\Controllers\PembayaranController;
use Illuminate\Support\Facades\Route;

// ==========================================
// GERBANG UTAMA APLIKASI (LANDING PAGE)
// ==========================================
// Mengarahkan halaman awal (/) langsung ke LandingController khusus pengunjung umum
Route::get('/', [LandingController::class, 'index'])->name('home');

// ==========================================
// JALUR MASUK BEBAS (GUEST / SEBELUM LOGIN)
// ==========================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegister'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// FITUR PROTEKSI STRATA AKSES (WAJIB AUTH)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // Fitur Utama Pelanggan & Dashboard Internal
    Route::get('/dashboard', [ReservasiController::class, 'dashboard'])->name('dashboard');
    Route::get('/reservasi', [ReservasiController::class, 'index'])->name('reservasi.index');
    Route::get('/reservasi/create', [ReservasiController::class, 'create'])->name('reservasi.create');
    Route::post('/reservasi', [ReservasiController::class, 'store'])->name('reservasi.store');
    Route::get('/reservasi/detail/{id}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::get('/reservasi/{id}/edit', [ReservasiController::class, 'edit'])->name('reservasi.edit');
    Route::put('/reservasi/{id}', [ReservasiController::class, 'update'])->name('reservasi.update');
    Route::post('/reservasi/checkout/{id}', [ReservasiController::class, 'checkout'])->name('reservasi.checkout');
    Route::delete('/reservasi/{id}', [ReservasiController::class, 'destroy'])->name('reservasi.destroy');
    Route::post('/ulasan/store', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::put('/reservasi/reschedule/{id}', [ReservasiController::class, 'reschedule'])->name('reservasi.reschedule');
    Route::delete('/reservasi/cancel/{id}', [ReservasiController::class, 'cancel'])->name('reservasi.cancel');

    // CRUD Khusus Resepsionis / Manajemen Hotel Only
    Route::middleware('is.resepsionis')->group(function () {
        Route::resource('kamar', KamarController::class);
        Route::resource('pembayaran', PembayaranController::class)->only(['index', 'show', 'edit', 'update', 'destroy']);
        Route::get('/pembayaran/filter/{status}', [PembayaranController::class, 'filter'])->name('pembayaran.filter');
    });
    
});