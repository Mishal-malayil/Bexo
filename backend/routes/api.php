
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\AdminProductController;
use App\Http\Controllers\Api\AdminProductImageController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\CustomerAuthController;


// ========================================
// ADMIN LOGIN (PUBLIC)
// ========================================

Route::post('/admin/login', [AdminAuthController::class, 'login']);


// ========================================
// PROTECTED ADMIN ROUTES
// ========================================

Route::middleware(['auth:sanctum', 'admin'])
    ->prefix('admin')
    ->group(function () {

        // Admin Authentication
        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);

        // Product Management
        Route::get('/products', [AdminProductController::class, 'index']);
        Route::post('/products', [AdminProductController::class, 'store']);
        Route::get('/products/{id}', [AdminProductController::class, 'show']);
        Route::put('/products/{id}', [AdminProductController::class, 'update']);
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy']);

        // Product Image Management
        Route::post('/products/{productId}/images', [AdminProductImageController::class, 'store']);
        Route::delete('/product-images/{imageId}', [AdminProductImageController::class, 'destroy']);
    });


// ========================================
// PUBLIC CATEGORY APIs
// ========================================

Route::get('/categories', [CategoryController::class, 'index']);


// ========================================
// PUBLIC PRODUCT APIs
// ========================================

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{slug}', [ProductController::class, 'show']);


// ========================================
// CUSTOMER AUTHENTICATION (PUBLIC)
// ========================================

Route::post('/register', [CustomerAuthController::class, 'register']);
Route::post('/login', [CustomerAuthController::class, 'login']);


// ========================================
// PROTECTED CUSTOMER ROUTES
// ========================================

Route::middleware('auth:sanctum')->group(function () {

    // Customer Authentication
    Route::post('/logout', [CustomerAuthController::class, 'logout']);
    Route::get('/customer/me', [CustomerAuthController::class, 'me']);

    // Cart Management
    Route::get('/cart', [CartController::class, 'index']);
    Route::post('/cart', [CartController::class, 'store']);
    Route::put('/cart/{id}', [CartController::class, 'update']);
    Route::delete('/cart/{id}', [CartController::class, 'destroy']);

    // Order Management
    Route::get('/orders', [OrderController::class, 'index']);
    Route::post('/orders', [OrderController::class, 'store']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
});
