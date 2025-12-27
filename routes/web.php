<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\BarcodeController;
use App\Http\Controllers\Admin\StafController;
use App\Http\Controllers\Admin\RiwayatController as AdminRiwayat;
use App\Http\Controllers\Staf\DashboardController as StafDashboard;
use App\Http\Controllers\Staf\ScanController;
use App\Http\Controllers\Staf\RiwayatController as StafRiwayat;

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    
    // Barang Management
    Route::resource('barang', BarangController::class);
    
    // Barcode Management
    Route::post('/barang/{barang}/generate-barcode', [BarcodeController::class, 'generate'])->name('barang.generate');
    Route::get('/barang/{barang}/download-barcode', [BarcodeController::class, 'download'])->name('barang.download');
    Route::post('/barang/generate-all-barcodes', [BarcodeController::class, 'generateAll'])->name('barang.generateAll');
    
    // Staf Management
    Route::resource('staf', StafController::class);
    
    // Riwayat Scan
    Route::get('/riwayat', [AdminRiwayat::class, 'index'])->name('riwayat.index');
});

// Staf Routes
Route::middleware(['auth', App\Http\Middleware\StafMiddleware::class])->prefix('staf')->name('staf.')->group(function () {
    Route::get('/dashboard', [StafDashboard::class, 'index'])->name('dashboard');
    
    // Scan Barcode
    Route::get('/scan', [ScanController::class, 'index'])->name('scan.index');
    Route::post('/scan/store', [ScanController::class, 'store'])->name('scan.store');
    
    // Riwayat Scan
    Route::get('/riwayat', [StafRiwayat::class, 'index'])->name('riwayat.index');
});