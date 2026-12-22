<?php

use App\Http\Controllers\Api\CatalogController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/catalog', [CatalogController::class, 'index'])->name('api.catalog.index');
Route::get('/catalog/{slug}', [CatalogController::class, 'show'])->name('api.catalog.show');
Route::middleware(['auth:sanctum', 'can:manage-catalog'])->group(function (): void {
    Route::apiResource('products', ProductController::class)->except('update')->names('api.products');
    Route::put('products/{product}', [ProductController::class, 'update'])->name('api.products.update');
    Route::patch('products/{product}', [ProductController::class, 'update'])->name('api.products.patch');
    Route::apiResource('categories', CategoryController::class)->except('update')->names('api.categories');
    Route::put('categories/{category}', [CategoryController::class, 'update'])->name('api.categories.update');
    Route::patch('categories/{category}', [CategoryController::class, 'update'])->name('api.categories.patch');
});
