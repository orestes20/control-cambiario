<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\POSController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

use App\Http\Controllers\CategoryController;

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('index',[POSController::class,'index'])->name('pos.index');
    Route::get('/pos/receipt/{id}', [POSController::class, 'receipt'])->name('pos.receipt');

    // Rutas para categorías
    Route::resource('categories', CategoryController::class);

    // Productos
    Route::resource('products', ProductController::class);
});

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
