<?php

use App\Http\Controllers\Api\V1\AdminController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| eBazaar Panel - Versioned REST API (v1)
|--------------------------------------------------------------------------
| Headless Laravel 12 API designed for Next.js storefront, React/Next.js
| admin panel, and future mobile apps (Laravel Sanctum auth).
*/

Route::prefix('v1')->group(function () {
    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);

        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
        });
    });

    // Public Storefront Routes (Next.js SSR/ISR)
    Route::prefix('store')->group(function () {
        Route::get('products', [ProductController::class, 'index']);
        Route::get('products/{product:slug}', [ProductController::class, 'show']);
        Route::get('categories', [CatalogController::class, 'categories']);
        Route::get('brands', [CatalogController::class, 'brands']);
    });

    // Authenticated Routes (Laravel Sanctum)
    Route::middleware('auth:sanctum')->group(function () {
        // Vendor Portal Routes
        Route::prefix('vendor')->middleware('role:vendor')->group(function () {
            Route::get('products', [ProductController::class, 'vendorIndex']);
            Route::post('products', [ProductController::class, 'store']);
            Route::put('products/{product}', [ProductController::class, 'update']);
        });

        // Admin Panel Routes
        Route::prefix('admin')->middleware('role:super-admin|admin|staff')->group(function () {
            Route::get('overview', [AdminController::class, 'overview']);
            Route::get('vendors', [AdminController::class, 'vendors']);
            Route::patch('vendors/{vendor}/status', [AdminController::class, 'updateVendorStatus']);
            Route::get('customers', [AdminController::class, 'customers']);
            Route::get('categories', [AdminController::class, 'categories']);
            Route::post('categories', [AdminController::class, 'storeCategory']);
            Route::delete('categories/{category}', [AdminController::class, 'destroyCategory']);
            Route::apiResource('products', ProductController::class);
            Route::patch('products/{product}/approval', [ProductController::class, 'updateApproval']);
        });
    });
});
