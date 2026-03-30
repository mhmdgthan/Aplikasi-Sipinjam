<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\AuthController;

// Landing page
Route::get('/', [AuthController::class, 'landing'])->name('landing');

// Auth routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('index');
    })->name('dashboard');
    
    Route::resource('barang', BarangController::class);
    Route::resource('peminjam', PeminjamController::class);
    
    Route::get('peminjaman/laporan', [PeminjamanController::class, 'laporan'])->name('peminjaman.laporan');
    Route::post('peminjaman/check-terlambat', [PeminjamanController::class, 'checkTerlambat'])->name('peminjaman.checkTerlambat');
    Route::post('peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::resource('peminjaman', PeminjamanController::class);
    
    Route::get('barang/{barang}/check-stock', [BarangController::class, 'checkStock'])->name('barang.checkStock');
    Route::get('peminjam/{peminjam}/riwayat', [PeminjamController::class, 'riwayat'])->name('peminjam.riwayat');
});

// User routes
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');
    
    Route::get('/user/peminjaman', [PeminjamanController::class, 'userIndex'])->name('user.peminjaman.index');
    Route::post('/user/peminjaman', [PeminjamanController::class, 'userStore'])->name('user.peminjaman.store');
    Route::get('/user/barang', [BarangController::class, 'userIndex'])->name('user.barang.index');
});
