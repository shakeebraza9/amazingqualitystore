<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MenuController;
use App\Http\Controllers\Api\SliderController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\sSettingSController;

Route::prefix('v1')->group(function () {
    Route::get('/menu/{id}', [MenuController::class, 'getMenuWithItems']);
    Route::get('/sliders', [SliderController::class, 'index']);
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/products/popular', [ProductController::class, 'popular']);
    Route::get('products/search', [ProductController::class, 'search']);
    Route::get('/settings', [sSettingSController::class, 'index']);
});