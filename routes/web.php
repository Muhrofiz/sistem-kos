<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\KamarController;
use App\Http\Controllers\Admin\PenyewaController;
use App\Http\Controllers\Admin\TagihanController;
use App\Http\Controllers\Admin\PembayaranController as AdminPembayaran;
use App\Http\Controllers\Penyewa\DashboardController as PenyewaDashboard;
use App\Http\Controllers\Penyewa\TagihanController as PenyewaTagihan;
use App\Http\Controllers\Penyewa\PembayaranController as PenyewaPembayaran;

// Root redirect
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('penyewa.dashboard');
    }
    return redirect()->route('login');
});

// Auth routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])
     ->middleware('auth')
     ->name('logout');

// Admin routes
Route::prefix('admin')
     ->name('admin.')
     ->middleware(['auth', 'role:admin'])
     ->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    // Kamar
    Route::resource('kamar', KamarController::class);

    // Penyewa
    Route::resource('penyewa', PenyewaController::class)->except(['show']);

    // Tagihan
    Route::get('/tagihan', [TagihanController::class, 'index'])->name('tagihan.index');
    Route::get('/tagihan/create', [TagihanController::class, 'create'])->name('tagihan.create');
    Route::post('/tagihan', [TagihanController::class, 'store'])->name('tagihan.store');
    Route::delete('/tagihan/{tagihan}', [TagihanController::class, 'destroy'])->name('tagihan.destroy');
    Route::post('/tagihan/generate', [TagihanController::class, 'generateBulanan'])->name('tagihan.generate');

    // Pembayaran
    Route::get('/pembayaran', [AdminPembayaran::class, 'index'])->name('pembayaran.index');
    Route::get('/pembayaran/{pembayaran}', [AdminPembayaran::class, 'show'])->name('pembayaran.show');
    Route::post('/pembayaran/{pembayaran}/verifikasi', [AdminPembayaran::class, 'verifikasi'])->name('pembayaran.verifikasi');
});

// Penyewa routes
Route::prefix('penyewa')
     ->name('penyewa.')
     ->middleware(['auth', 'role:penyewa'])
     ->group(function () {

    // Dashboard
    Route::get('/dashboard', [PenyewaDashboard::class, 'index'])->name('dashboard');

    // Tagihan
    Route::get('/tagihan', [PenyewaTagihan::class, 'index'])->name('tagihan.index');

    // Pembayaran
    Route::post('/pembayaran/upload/{tagihan}', [PenyewaPembayaran::class, 'upload'])->name('pembayaran.upload');
    Route::get('/pembayaran/riwayat', [PenyewaPembayaran::class, 'riwayat'])->name('pembayaran.riwayat');
});