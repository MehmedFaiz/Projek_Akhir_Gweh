<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaundryOrderController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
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

// Fitur admin: Kelola Pesanan dan Kelola Layanan

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/pesanan', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('/pesanan/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::patch('/pesanan/{order}', [AdminOrderController::class, 'update'])->name('orders.update');

    Route::get('/layanan', [AdminServiceController::class, 'index'])->name('services.index');
    Route::get('/layanan/tambah', [AdminServiceController::class, 'create'])->name('services.create');
    Route::post('/layanan', [AdminServiceController::class, 'store'])->name('services.store');
    Route::get('/layanan/{service}/ubah', [AdminServiceController::class, 'edit'])->name('services.edit');
    Route::put('/layanan/{service}', [AdminServiceController::class, 'update'])->name('services.update');
    Route::patch('/layanan/{service}/status', [AdminServiceController::class, 'toggle'])->name('services.toggle');
    Route::delete('/layanan/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
});
