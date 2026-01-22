<?php

use App\Http\Controllers\RetribusiController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PemanfaatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DkpController;
use App\Http\Controllers\MasterDataController;

Route::get('/', function () {
    return view('welcome');
});




Route::get('/retribusi', [RetribusiController::class, 'index'])->name('index');
Route::post('/simpan-transaksi', [RetribusiController::class, 'store'])->name('transaksi.store');




Route::get('/transaksi', [TransactionController::class, 'index'])->name('data');
Route::post('/bayar', [TransactionController::class, 'store'])->name('bayar.store');



Route::get('/tarif', [DkpController::class, 'index'])->name('lia');



// Route Halaman Utama
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('show');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

Route::get('/pemanfaatan', [PemanfaatanController::class, 'index'])->name('lihat');



// 1. Halaman Tampilan (HTML)
Route::get('/portal', [MasterDataController::class, 'index'])->name('database');

// 2. API Data Lengkap (JSON)
// Satu link ini akan memberikan data transaksi DAN penjualan sekaligus
Route::get('/api/public/all-data', [MasterDataController::class, 'getAllData']);