<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RegionController;
use App\Http\Controllers\Api\WeatherController;

// REST API PRODUK - 5 ENDPOINT
Route::apiResource('products', ProductController::class);

// API FORM PESANAN
Route::post('/orders', [OrderController::class, 'store']);

// API WILAYAH
Route::get('/wilayah/provinces', [RegionController::class, 'provinces']);

Route::get(
    '/wilayah/regencies/{provinceCode}',
    [RegionController::class, 'regencies']
);

// API CUACA
Route::get('/weather', [WeatherController::class, 'index']);