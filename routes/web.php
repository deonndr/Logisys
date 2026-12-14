<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:Admin,Staff Inbound,Staff Inventory Control,Staff Outbound,Warehouse Manager'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'role:Staff Inbound'])
    ->prefix('dashboard/inbound')
    ->name('inbound.')
    ->group(function () {
        Route::get('/purchase-order', [DashboardController::class, 'purchaseOrder'])->name('purchase-order');
        Route::get('/qc-karantina', [DashboardController::class, 'qcKarantina'])->name('qc-karantina');
        Route::get('/putaway', [DashboardController::class, 'putaway'])->name('putaway');
        Route::get('/riwayat-mutasi', [DashboardController::class, 'riwayatMutasi'])->name('riwayat-mutasi');
    });

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->middleware('role:Admin')->name('profile.destroy');
});

require __DIR__.'/auth.php';
