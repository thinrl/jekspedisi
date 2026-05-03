<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\TrackingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;     // BARU
use App\Http\Controllers\ManagerController;      // BARU
use Illuminate\Support\Facades\Auth;

// Auth
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : app(AuthController::class)->showLogin();
});
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Tracking (public) - SUDAH ADA
Route::get('/tracking', [TrackingController::class, 'index'])->name('tracking.index');
Route::get('/tracking/search', [TrackingController::class, 'search'])->name('tracking.search');

// ========== BARU: API untuk Map Tracking ==========
Route::get('/api/tracking/latest/{tracking_number}', [TrackingController::class, 'getLatestLocation']);

// ========== BARU: Landing Page & Customer Transaksi ==========
Route::get('/landing', [CustomerController::class, 'landing'])->name('landing');
Route::get('/customer/transaksi', [CustomerController::class, 'create'])->name('customer.transaksi');
Route::post('/customer/transaksi', [CustomerController::class, 'store'])->name('customer.transaksi.store');

// Protected routes (harus login)
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Shipments (SUDAH ADA)
    Route::get('/shipments', [ShipmentController::class, 'index'])->name('shipments.index');
    Route::get('/shipments/create', [ShipmentController::class, 'create'])->name('shipments.create');
    Route::post('/shipments', [ShipmentController::class, 'store'])->name('shipments.store');
    Route::get('/shipments/{shipment}/edit', [ShipmentController::class, 'edit'])->name('shipments.edit');
    Route::put('/shipments/{shipment}', [ShipmentController::class, 'update'])->name('shipments.update');
    Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])->name('shipments.destroy');

    // ========== BARU: Manager Laporan (PDF & Pendapatan) ==========
    // Hanya manager yang bisa akses
    Route::get('/manager/laporan', [ManagerController::class, 'laporan'])->name('manager.laporan');
    Route::get('/manager/laporan/pdf', [ManagerController::class, 'exportPdf'])->name('manager.laporan.pdf');
});
