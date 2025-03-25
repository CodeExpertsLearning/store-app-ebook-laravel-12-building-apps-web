<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello-world', [\App\Http\Controllers\HelloWorldController::class, 'index']);

Route::resource('users', \App\Http\Controllers\UserController::class);


Route::prefix('admin')->group(function () {

    Route::prefix('products')->name('products.')->group(function () {

        Route::get('/create', [\App\Http\Controllers\Admin\ProductController::class, 'create'])->name('create');

        Route::post('/store', [\App\Http\Controllers\Admin\ProductController::class, 'store'])->name('store');
    });
});
