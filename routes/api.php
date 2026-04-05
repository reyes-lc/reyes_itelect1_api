<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AuthController;

// Public routes (no auth)
Route::get('/test', function() {
    return response()->json(['message' => 'API is working!']);
});

// Product routes
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::post('/products', [ProductController::class, 'store']);
Route::put('/products/{id}', [ProductController::class, 'update']);
Route::put('/categories/{id}', [CategoryController::class, 'update']);
Route::get('/categories', [CategoryController::class, 'index']);
Route::delete('/products/{id}', [ProductController::class, 'destroy']);

// Category routes
Route::post('/categories', [CategoryController::class, 'store']);
Route::get('/categories/{id}/products', [CategoryController::class, 'getProducts']);

// Auth routes
Route::post('/auth/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->post('/auth/logout', [AuthController::class, 'logout']);