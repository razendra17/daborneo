<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\UmkmController;
use App\Http\Controllers\Admin\CategoryController;
// FRONTEND
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// ADMIN AUTHENTICATION
Route::prefix('admin')->name('admin.')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // ADMIN AREA
    // ADMIN AREA
    Route::middleware('admin')->group(function () {

        Route::get('/', function () {
            return redirect()->route('admin.products.index');
        })->name('dashboard');

        Route::resource('products', \App\Http\Controllers\Admin\ProductController::class)
            ->names('products');

        Route::get('/products/create', [ProductController::class, 'create'])
            ->name('products.create');

        Route::post('/products', [ProductController::class, 'store'])
            ->name('products.store');

        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
            ->name('products.edit');

        Route::put('/products/{product}', [ProductController::class, 'update'])
            ->name('products.update');

        Route::delete('/products/{product}', [ProductController::class, 'destroy'])
            ->name('products.destroy');
        Route::get('/umkms', [UmkmController::class, 'index'])
            ->name('umkms.index');

        Route::get('/umkms/create', [UmkmController::class, 'create'])
            ->name('umkms.create');

        Route::post('/umkms', [UmkmController::class, 'store'])
            ->name('umkms.store');

        Route::get('/umkms/{umkm}/edit', [UmkmController::class, 'edit'])
            ->name('umkms.edit');

        Route::put('/umkms/{umkm}', [UmkmController::class, 'update'])
            ->name('umkms.update');

        Route::delete('/umkms/{umkm}', [UmkmController::class, 'destroy'])
            ->name('umkms.destroy');

        Route::get('/categories', [CategoryController::class, 'index'])
            ->name('categories.index');

        Route::get('/categories/create', [CategoryController::class, 'create'])
            ->name('categories.create');

        Route::post('/categories', [CategoryController::class, 'store'])
            ->name('categories.store');

        Route::get('/categories/{category}/edit', [CategoryController::class, 'edit'])
            ->name('categories.edit');

        Route::put('/categories/{category}', [CategoryController::class, 'update'])
            ->name('categories.update');

        Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])
            ->name('categories.destroy');
    });
});
