<?php

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\ProductController;

Route::apiResource('categories', CategoryController::class);
Route::apiResource('products', ProductController::class);

// extra del parcial
Route::get('categories/active-with-products', [CategoryController::class, 'activeWithProducts']);
