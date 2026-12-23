<?php

use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route cho Admin Dashboard
Route::get('/admin', function () {
    return view('dashboard');
})->name('admin.dashboard');
Route::get('/admin/products', [ProductController::class, 'adminIndex'])
    ->name('admin.products');
// Tạo sản phẩm mới
Route::get('/admin/products/create', [ProductController::class, 'create'])
    ->name('admin.products.create');
Route::post('/admin/products', [ProductController::class, 'adminStore'])
    ->name('admin.products.store');
Route::get('/admin/products/{product}/edit', [ProductController::class, 'adminEdit'])
    ->name('admin.products.edit');
Route::put('/admin/products/{product}', [ProductController::class, 'adminUpdate'])
    ->name('admin.products.update');
Route::get('/admin/cart', function () {
    $orders = DB::table('store_orders')->orderByDesc('id')->get();

    return view('cart', compact('orders'));
})->name('admin.cart');
Route::get('/admin/cart/{order}', function (string $order) {
    $order = DB::table('store_orders')->where('id', $order)->first();
    abort_if(! $order, 404);
    $items = json_decode($order->items, true, 512, JSON_THROW_ON_ERROR);

    return view('detail.cart_detail', compact('order', 'items'));
})->whereNumber('order')->name('admin.cart.show');
// Route cho Admin Articles
Route::get('/admin/articles', function () {
    return view('articles');
})->name('admin.articles');
// Route cho Admin AI Chatbot
Route::get('/admin/ai-chatbot', function () {
    return view('ai-chatbot');
})->name('admin.ai-chatbot');
