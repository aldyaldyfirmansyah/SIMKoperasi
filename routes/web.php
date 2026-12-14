<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DapurController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ListBelanjaController;
use App\Http\Controllers\PreOrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Supplier (Hanya Superadmin)
    Route::middleware('role:superadmin')->resource('supplier', SupplierController::class)->except(['show', 'create', 'edit']);

    // ==========================================
    // AKSES: Superadmin & Aslap
    // ==========================================
    Route::middleware('role:superadmin,aslap')->group(function () {
        // Manajemen Dapur
        Route::resource('dapur', DapurController::class);

        // Master Data (Kategori)
        Route::prefix('master')->name('master.')->group(function () {
            Route::resource('categories', CategoryController::class)->except(['show']);
        });
    });

    // ==========================================
    // AKSES: Superadmin & Keuangan
    // ==========================================
    Route::middleware('role:superadmin,keuangan')->group(function () {
        // Pre-Order
        Route::prefix('pre_order')->name('pre_order.')->group(function () {
            Route::get('/', [PreOrderController::class, 'index'])->name('index');
            Route::post('/', [PreOrderController::class, 'store'])->name('store');
            Route::put('/{id}', [PreOrderController::class, 'update'])->name('update');
            Route::delete('/{id}', [PreOrderController::class, 'destroy'])->name('destroy');
        });
    });

    // Pre-Order Additional Actions & Aliases
    Route::post('/pre-order-item/{id}/update-supplier', [PreOrderController::class, 'updateSupplier'])->name('pre_order.update_supplier');
    Route::post('/pre-order-item/{id}/update-penerima', [PreOrderController::class, 'updatePenerima'])->name('pre_order.update_penerima');
    Route::get('/pre_order', [PreOrderController::class, 'index'])->name('pre_order.index'); // Alias pendukung sidebar

    // List Belanja (Superadmin, Keuangan, Supplier)
    Route::middleware('role:superadmin,keuangan,supplier')->prefix('list_belanja')->name('list_belanja.')->group(function () {
        Route::get('/', [ListBelanjaController::class, 'index'])->name('index');
        Route::patch('/{id}/update-realization', [ListBelanjaController::class, 'updateRealization'])->name('update-realization');
        Route::patch('/{id}/update-status', [ListBelanjaController::class, 'updateStatus'])->name('update-status');
    });

    Route::middleware('role:superadmin,keuangan')->group(function () {
        Route::post('/list-belanja/update-status', [ListBelanjaController::class, 'updateStatus'])->name('rekap.update-status');
        Route::get('/list-belanja/export', [ListBelanjaController::class, 'exportExcel'])->name('list_belanja.export');
    });

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Barang (per kategori)
    Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/{category}', [BarangController::class, 'index'])->name('barang.show');
    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::delete('/barang/{item}', [BarangController::class, 'destroy'])->name('barang.destroy');
    Route::post('/items/store-ajax', [BarangController::class, 'storeAjax'])->name('items.store_ajax');

    // Transaksi & Export Harga (Superadmin & Keuangan)
    Route::middleware('role:superadmin,keuangan')->group(function () {
        Route::get('/transaksi/export-price', [TransactionController::class, 'exportPrice'])->name('transaksi.export-price');
        Route::resource('transaksi', TransactionController::class);
        Route::get('/transaksi', [TransactionController::class, 'index'])->name('transaksi.index');
        Route::get('/transaksi/create', [TransactionController::class, 'create'])->name('transaksi.create');
        Route::post('/transaksi', [TransactionController::class, 'store'])->name('transaksi.store');
        Route::get('/transaksi/{transaction}/bukti', [TransactionController::class, 'showProof'])->name('transaksi.bukti');
        Route::put('/transaksi/{id}', [TransactionController::class, 'update'])->name('transaksi.update');
        Route::delete('/transaksi/{id}', [TransactionController::class, 'destroy'])->name('transaksi.destroy');
        Route::put('/transaksi/update-prices', [TransactionController::class, 'updatePrices'])->name('transaksi.update_prices');
        Route::post('/transaksi/update-single-price', [TransactionController::class, 'updateSinglePrice'])->name('transaksi.updateSinglePrice');
    });

    // Category Export
    Route::get('/categories/export', [CategoryController::class, 'export'])->name('categories.export');

    // ==========================================
    // SUPERADMIN AREA
    // ==========================================
    Route::middleware('role:superadmin')->prefix('admin')->group(function () {
        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
        Route::post('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
        Route::post('/manajemen-user', [UserController::class, 'store'])->name('manajemen-user.store');
    });
});

require __DIR__.'/auth.php';