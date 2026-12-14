<?php

use App\Http\Controllers\Admin\MasterDataController;
use App\Http\Controllers\Admin\PartnerController;
use App\Http\Controllers\Admin\PurchaseOrderController;
use App\Http\Controllers\Admin\SalesOrderController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'role:Admin,Staff Inbound,Staff Inventory Control,Staff Outbound,Warehouse Manager'])
    ->name('dashboard');

Route::middleware(['auth', 'verified', 'role:Admin'])
    ->prefix('dashboard/admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');

        Route::get('/master', [MasterDataController::class, 'index'])->name('master.index');
        Route::post('/products', [MasterDataController::class, 'storeProduct'])->name('products.store');
        Route::post('/locations', [MasterDataController::class, 'storeLocation'])->name('locations.store');

        Route::get('/partners', [PartnerController::class, 'index'])->name('partners.index');
        Route::post('/suppliers', [PartnerController::class, 'storeSupplier'])->name('suppliers.store');
        Route::post('/customers', [PartnerController::class, 'storeCustomer'])->name('customers.store');

        Route::get('/purchase-orders', [PurchaseOrderController::class, 'index'])->name('purchase-orders.index');
        Route::post('/purchase-orders', [PurchaseOrderController::class, 'store'])->name('purchase-orders.store');
        Route::post('/purchase-orders/import', [PurchaseOrderController::class, 'import'])->name('purchase-orders.import');

        Route::get('/sales-orders', [SalesOrderController::class, 'index'])->name('sales-orders.index');
        Route::post('/sales-orders', [SalesOrderController::class, 'store'])->name('sales-orders.store');
        Route::post('/sales-orders/import', [SalesOrderController::class, 'import'])->name('sales-orders.import');
    });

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
