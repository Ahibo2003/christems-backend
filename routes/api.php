<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AutoController;

// 1. مسارات المصادقة (الدخول والتسجيل)
Route::post('/register', [AutoController::class, 'register']);
Route::post('/login', [AutoController::class, 'login']);

// 2. مسارات المنتجات العامة (البحث والمميزة يجب أن تكون قبل {id})
Route::get('/products/search', [ProductController::class, 'search']);
Route::get('/products/featured', [ProductController::class, 'featuredProducts']);
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);

// 3. مسارات التصنيفات
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{categoryId}/products', [ProductController::class, 'categoryProducts']);

// 4. المسارات المحمية (تتطلب Token عبر auth:sanctum)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::post('/logout', [AutoController::class, 'logout']);

    // إدارة الطلبات (للمستخدمين المسجلين)
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::put('/orders/{id}', [OrderController::class, 'update']);

    // إدارة المنتجات (محمية للأدمن فقط)
    Route::middleware('is_admin')->group(function () {
        Route::post('/products', [ProductController::class, 'store']);
        Route::put('/products/{id}', [ProductController::class, 'update']);
        Route::delete('/products/{id}', [ProductController::class, 'destroy']);
    });
});
