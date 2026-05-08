<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/centralPage', function () {
    return view('centralPageSystem');
})->name('HubCenter');

Route::get('/', function () {
    return view('welcome');
});

Route::get('leapYearCheck', function () {
    return view("leapYearCheck");
})->name('leap.check');

Route::get('/hello', function () {
    return view('hello');
});

Route::controller(ProductController::class)->group(function () {
    Route::get('/products', 'index')
        ->name('product.index');

    Route::get('/products/create', 'create')
        ->name('products.create');

    Route::post('/products/store', 'store')
        ->name('products.store');

    Route::get('/products/{id}', 'show')
        ->name('products.show')
        ->where('id', '[0-9]+');

    Route::get('/products/{product}/edit', 'edit')
        ->name('products.edit');

    Route::patch('products/{product}', 'update')
        ->name('products.update');

    Route::delete('/products{product}', 'destroy')
        ->name('products.destroy');
});

// Laravel for beginners - Learn Laravel 11 Basics in 1 Hour
// Dave Hollingworth
// Editing existing records
// 47:59

// Terminal command: composer require barryvdh/laravel-debugbar --dev
// feature for easier debugging
