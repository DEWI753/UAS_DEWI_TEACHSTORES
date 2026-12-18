<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\TransactionController;

Route::apiResource('products', ProductController::class)
    ->names('api.products');

Route::post('/transactions', [TransactionController::class, 'store']);