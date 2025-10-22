// routes/api.php
<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\ProductController;
use App\Http\Controllers\API\POSController;

Route::middleware('auth:sanctum')->group(function () {
    // Productos
    Route::get('/products/search', [ProductController::class, 'search']);
    Route::get('/products/available', [ProductController::class, 'available']);

    // Punto de Venta
    Route::post('/pos/sale', [POSController::class, 'processSale']);
});

// Tasas de cambio
Route::get('/exchange-rate/current', function () {
    $rate = app(\App\Services\ExchangeRateService::class)->getCurrentRate();
    return response()->json($rate);
});
