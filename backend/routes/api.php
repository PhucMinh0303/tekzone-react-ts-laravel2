<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

Route::get('/health', fn() => response()->json(['status' => 'ok']));

Route::apiResource('products', ProductController::class);
