<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SpecificationController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::post('categories', [CategoryController::class, 'store']);
    Route::put('categories/{id}', [CategoryController::class, 'update']);
    Route::delete('categories/{id}', [CategoryController::class, 'destroy']);
});
Route::get('categories', [CategoryController::class, 'index']);
Route::get('categories/{id}', [CategoryController::class, 'show']);

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::post('specifications', [SpecificationController::class, 'store']);
    Route::put('specifications/{id}', [SpecificationController::class, 'update']);
    Route::delete('specifications/{id}', [SpecificationController::class, 'destroy']);
});
Route::get('specifications', [SpecificationController::class, 'index']);
Route::get('specifications/{id}', [SpecificationController::class, 'show']);

Route::middleware(['admin'])->prefix('admin')->group(function () {
    Route::post('products', [ProductController::class, 'store']);
    Route::put('products/{id}', [ProductController::class, 'update']);
    Route::delete('products/{id}', [ProductController::class, 'destroy']);
});

Route::get('admin/products', [ProductController::class, 'index']);
Route::get('admin/products/{id}', [ProductController::class, 'show']);

