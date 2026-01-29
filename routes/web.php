<?php


use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PemanfaatanController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DkpController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\LoginController;
Route::get('/', function () {
    return view('welcome');
});


Route::get('/transaksi', [TransactionController::class, 'index'])->name('data');
Route::post('/bayar', [TransactionController::class, 'store'])->name('bayar.store');



Route::get('/tarif', [DkpController::class, 'index'])->name('lia');
Route::post('/retribusi/store', [DkpController::class, 'store']);


// Route Halaman Utama
Route::get('/penjualan', [PenjualanController::class, 'index'])->name('show');
Route::post('/penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');

Route::get('/pemanfaatan', [PemanfaatanController::class, 'index'])->name('lihat');
Route::post('/tambah/store', [PemanfaatanController::class, 'store']);



// 1. Halaman Tampilan (HTML)
Route::get('/portal', [MasterDataController::class, 'index'])->name('database')->middleware('auth');

// 2. API Data Lengkap (JSON)
// Satu link ini akan memberikan data transaksi DAN penjualan sekaligus
Route::get('/api/public/all-data', [MasterDataController::class, 'getAllData']);


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'authenticate'])->name('login.auth');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');