<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaundryOrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::get('/layanan', [ServiceInfoController::class, 'index'])->name('services.index');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', fn () => view('admin.dashboard'))->name('admin.dashboard');
    });
});

// Fitur pelanggan: Pemesanan Laundry dan Riwayat Pesanan

Route::middleware('auth')->group(function () {
    Route::get('/pesanan/buat', [LaundryOrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan', [LaundryOrderController::class, 'store'])->name('orders.store');
    Route::get('/riwayat-pesanan', [LaundryOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [LaundryOrderController::class, 'show'])->name('orders.show');
});
