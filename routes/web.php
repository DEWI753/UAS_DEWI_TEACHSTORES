<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionReceiptController;

Route::get('/', function () {
    return view('home');
})->name('home');

// Pengelolaan produk
Route::resource('products', ProductController::class);

// Cetak struk transaksi
Route::get('/transactions/{transaction}/receipt', [
    TransactionReceiptController::class,
    'show'
])->name('transactions.receipt');

// Route Login, Register dan autentikasi Laravel Breeze
require __DIR__.'/auth.php';
