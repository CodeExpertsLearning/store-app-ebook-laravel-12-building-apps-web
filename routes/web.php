<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('hello-world', [\App\Http\Controllers\HelloWorldController::class, 'index']);

Route::resource('users', \App\Http\Controllers\UserController::class);


Route::prefix('admin')->group(function () {

    Route::resource('products', \App\Http\Controllers\Admin\ProductController::class);
});
