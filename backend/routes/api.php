<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;

Route::get('/health', fn() => response()->json(['status' => 'ok']));

Route::get('/catalog/products', [ProductController::class, 'catalogIndex']);
Route::get('/catalog/products/{product}', [ProductController::class, 'catalogShow']);
Route::post('/orders', [OrderController::class, 'store']);
Route::apiResource('products', ProductController::class);
