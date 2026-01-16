<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminAuthController;


Route::get('/', function () {
    return view('welcome');
});




Route::get('products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show'])->name('produk.show');


Route::get('/orders/create/{product_id}', [OrderController::class, 'create'])
    ->name('orders.create');

Route::post('/orders/store', [OrderController::class, 'store'])
    ->name('orders.store');


Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'loginForm'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');





Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/products', [DashboardController::class, 'products'])
        ->name('products');

    Route::get('/products/create', [DashboardController::class, 'create'])
        ->name('products.create');

    Route::post('/products', [DashboardController::class, 'store'])
        ->name('products.store');

    Route::get('/products/{id}/edit', [DashboardController::class, 'edit'])
        ->name('products.edit');

    Route::put('/products/{id}', [DashboardController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{id}', [DashboardController::class, 'destroy'])
        ->name('products.destroy');
});