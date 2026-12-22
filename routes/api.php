<?php

use App\Http\Controllers\Api\V1\AddressController;
use App\Http\Controllers\Api\V1\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Api\V1\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Api\V1\Admin\CollectionController as AdminCollectionController;
use App\Http\Controllers\Api\V1\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Api\V1\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Api\V1\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Api\V1\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\V1\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Api\V1\Admin\SettingController as AdminSettingController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\BrandController;
use App\Http\Controllers\Api\V1\CategoryController;
use App\Http\Controllers\Api\V1\CollectionController;
use App\Http\Controllers\Api\V1\CouponController;
use App\Http\Controllers\Api\V1\OrderController;
use App\Http\Controllers\Api\V1\ProductController;
use App\Http\Controllers\Api\V1\WishlistController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| AURA Haute Parfumerie REST API - Version 1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('api.v1.')->group(function (): void {

    // -------------------------------------------------------------
    // Public Endpoints
    // -------------------------------------------------------------

    // Authentication
    Route::prefix('auth')->group(function (): void {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
    });

    // Fragrances Catalogue
    Route::prefix('products')->group(function (): void {
        Route::get('/', [ProductController::class, 'index']);
        Route::get('featured', [ProductController::class, 'featured']);
        Route::get('new-arrivals', [ProductController::class, 'newArrivals']);
        Route::get('{idOrSlug}', [ProductController::class, 'show']);
        Route::get('{idOrSlug}/reviews', [ProductController::class, 'reviews']);
    });

    // Maisons / Brands
    Route::prefix('brands')->group(function (): void {
        Route::get('/', [BrandController::class, 'index']);
        Route::get('{idOrSlug}', [BrandController::class, 'show']);
    });

    // Categories
    Route::prefix('categories')->group(function (): void {
        Route::get('/', [CategoryController::class, 'index']);
        Route::get('{idOrSlug}', [CategoryController::class, 'show']);
    });

    // Collections
    Route::prefix('collections')->group(function (): void {
        Route::get('/', [CollectionController::class, 'index']);
        Route::get('{idOrSlug}', [CollectionController::class, 'show']);
    });

    // Coupons Validation
    Route::post('coupons/validate', [CouponController::class, 'validateCoupon']);

    // -------------------------------------------------------------
    // Authenticated Client Endpoints
    // -------------------------------------------------------------
    Route::middleware('auth:sanctum')->group(function (): void {

        // Client Profile & Session
        Route::prefix('auth')->group(function (): void {
            Route::get('me', [AuthController::class, 'me']);
            Route::put('profile', [AuthController::class, 'updateProfile']);
            Route::post('logout', [AuthController::class, 'logout']);
        });

        // Submit Review
        Route::post('products/{id}/reviews', [ProductController::class, 'storeReview']);

        // Orders History & Placement
        Route::prefix('orders')->group(function (): void {
            Route::get('/', [OrderController::class, 'index']);
            Route::post('/', [OrderController::class, 'store']);
            Route::get('{orderNumber}', [OrderController::class, 'show']);
            Route::post('{orderNumber}/cancel', [OrderController::class, 'cancel']);
        });

        // Address Book
        Route::apiResource('addresses', AddressController::class)->except(['show']);

        // Wishlist
        Route::prefix('wishlist')->group(function (): void {
            Route::get('/', [WishlistController::class, 'index']);
            Route::post('{productId}', [WishlistController::class, 'toggle']);
            Route::delete('{productId}', [WishlistController::class, 'destroy']);
        });

        // ---------------------------------------------------------
        // Administrative Management Endpoints
        // ---------------------------------------------------------
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {

            // Dashboard Metrics
            Route::get('dashboard', [AdminDashboardController::class, 'index']);

            // Products Management
            Route::apiResource('products', AdminProductController::class);

            // Brands Management
            Route::apiResource('brands', AdminBrandController::class)->except(['index', 'show']);

            // Categories Management
            Route::apiResource('categories', AdminCategoryController::class)->except(['index', 'show']);

            // Collections Management
            Route::apiResource('collections', AdminCollectionController::class)->except(['index', 'show']);

            // Coupons Management
            Route::apiResource('coupons', AdminCouponController::class)->except(['show']);

            // Orders Fulfillment
            Route::get('orders', [AdminOrderController::class, 'index']);
            Route::get('orders/{id}', [AdminOrderController::class, 'show']);
            Route::put('orders/{id}/status', [AdminOrderController::class, 'updateStatus']);

            // Reviews Moderation
            Route::get('reviews', [AdminReviewController::class, 'index']);
            Route::put('reviews/{id}/status', [AdminReviewController::class, 'updateStatus']);
            Route::delete('reviews/{id}', [AdminReviewController::class, 'destroy']);

            // System Configuration
            Route::get('settings', [AdminSettingController::class, 'index']);
            Route::put('settings', [AdminSettingController::class, 'update']);
        });
    });
});
