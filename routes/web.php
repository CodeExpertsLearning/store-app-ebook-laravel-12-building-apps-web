<?php

use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\Site\HomeController::class, 'index'])->name('site.home');
Route::get('/product/{product:slug}', [\App\Http\Controllers\Site\HomeController::class, 'single'])->name('site.single');

Route::view('login', 'auth.login')->name('login.view');
Route::post('login', [\App\Http\Controllers\Auth\LoginController::class, 'login'])->name('login');
Route::post('logout', [\App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');

Route::prefix('cart')->name('site.cart.')->group(function(){
    Route::get('/', [\App\Http\Controllers\Site\CartController::class, 'index'])->name('index');
    Route::post('/add', [\App\Http\Controllers\Site\CartController::class, 'add'])->name('add');
    Route::delete('/remove/{item}', [\App\Http\Controllers\Site\CartController::class, 'remove'])->name('remove');
    Route::get('/cancel', [\App\Http\Controllers\Site\CartController::class, 'cancel'])->name('cancel');
});

Route::prefix('admin')->middleware('auth')->group(function () {

    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
    Route::resource('categories', \App\Http\Controllers\Admin\CategoryController::class);

    Route::resource('products/{product}/photos', \App\Http\Controllers\Admin\ProductPhotoController::class)
          ->only(['index', 'store', 'destroy']);
});

