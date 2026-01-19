<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KasirController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\KelolaProdukController;
use App\Http\Controllers\RekapController;
use App\Http\Controllers\RiwayatTransaksiController;


Route::get('/kasir', [KasirController::class, 'index'])
    ->name('kasir.index');

Route::get('/kasir/struk/{id}', [KasirController::class, 'struk'])
    ->name('kasir.struk');

Route::get('/transaksi/{id}/struk', [TransactionController::class, 'struk'])
     ->name('transaksi.struk');

Route::get('/', function() {
    return view('/auth/login');
});
/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.process');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTE PROTEKSI LOGIN
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    /* ======================
    REKAP TRANSAKSI
    ====================== */
    Route::get('/rekap-harian', [TransactionController::class, 'rekapHarian'])
    ->name('transaksi.rekap-harian');

    /* ======================
       KASIR & CART
    ====================== */
    Route::post('/cart/add', [CartController::class, 'add'])
        ->name('cart.add');

    Route::post('/cart/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/delete/{id}', [CartController::class, 'delete'])
        ->name('cart.delete');

    Route::post('/kasir/bayar', [TransactionController::class, 'store'])
        ->name('kasir.bayar');

    /* ======================
       PRODUK (KASIR VIEW)
    ====================== */
    Route::get('/produk', [ProdukController::class, 'index'])
        ->name('produk.index');

    /* ======================
       RIWAYAT TRANSAKSI
    ====================== */
    Route::get('/transaksi', [TransactionController::class, 'index'])
        ->name('transaksi.index');

    Route::get('/transaksi/{id}/struk', 
    [TransactionController::class, 'struk']
)->name('transaksi.struk');


    /* ======================
       KELOLA PRODUK (CRUD)
    ====================== */
    Route::get('/kelola-produk', [KelolaProdukController::class, 'index'])->name('kelola.index');
    Route::get('/kelola-produk/create', [KelolaProdukController::class, 'create'])->name('kelola.create');
    Route::post('/kelola-produk', [KelolaProdukController::class, 'store'])->name('kelola.store');

    // ✅ EDIT & UPDATE
    Route::get('/kelola-produk/{id}/edit', [KelolaProdukController::class, 'edit'])->name('kelola.edit');
    Route::put('/kelola-produk/{id}', [KelolaProdukController::class, 'update'])->name('kelola.update');

    Route::delete('/kelola-produk/{id}', [KelolaProdukController::class, 'destroy'])
        ->name('kelola.destroy');
});

