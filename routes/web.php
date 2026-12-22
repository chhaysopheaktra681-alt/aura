<?php

use App\Http\Controllers\FrontController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\BrandController as AdminBrandController;
use App\Http\Controllers\Admin\CollectionController as AdminCollectionController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Admin\PaymentController as AdminPaymentController;
use App\Http\Controllers\Admin\ReviewController as AdminReviewController;
use App\Http\Controllers\Admin\SettingController as AdminSettingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Front Customer Routes (with Rapid Refresh Limiter)
|--------------------------------------------------------------------------
*/
Route::middleware(['rapid.refresh'])->group(function () {
    Route::get('/', [FrontController::class, 'index'])->name('home');
    Route::get('/products', [FrontController::class, 'products'])->name('products.index');
    Route::get('/product/{id?}', [FrontController::class, 'productDetail'])->name('product.detail');
    Route::get('/collections', [FrontController::class, 'collections'])->name('collections');
    Route::get('/collection/{slug}', [FrontController::class, 'collectionDetail'])->name('collection.show');
    Route::get('/collections/{slug}', [FrontController::class, 'collectionDetail']);
    Route::get('/about', [FrontController::class, 'about'])->name('about');
    Route::get('/contact', [FrontController::class, 'contact'])->name('contact');
    Route::get('/cart', [FrontController::class, 'cart'])->name('cart.index');
    Route::get('/cart/data', [FrontController::class, 'cartData'])->name('cart.data');
    Route::post('/cart/add', [FrontController::class, 'addToCart'])->name('cart.add');
    Route::post('/cart/update', [FrontController::class, 'updateCart'])->name('cart.update');
    Route::post('/cart/remove/{key}', [FrontController::class, 'removeFromCart'])->name('cart.remove');

    Route::get('/checkout', [FrontController::class, 'checkout'])->name('checkout.index');
    Route::post('/checkout', [FrontController::class, 'postCheckout'])->name('checkout.post');
    Route::post('/coupon/apply', [FrontController::class, 'applyCoupon'])->name('coupon.apply');
    Route::post('/coupon/remove', [FrontController::class, 'removeCoupon'])->name('coupon.remove');

    Route::get('/my-orders', [FrontController::class, 'myOrders'])->name('orders.my');
    Route::get('/my-orders/{order_number}', [FrontController::class, 'orderReceipt'])->name('orders.receipt');

    Route::get('/login', [FrontController::class, 'login'])->name('login');
    Route::post('/login', [FrontController::class, 'postLogin'])->name('login.post');
    Route::get('/register', [FrontController::class, 'register'])->name('register');
    Route::post('/register', [FrontController::class, 'postRegister'])->name('register.post');
    Route::post('/logout', [FrontController::class, 'logout'])->name('logout');
    Route::post('/product/{id}/review', [FrontController::class, 'storeReview'])->name('product.review');
});

/*
|--------------------------------------------------------------------------
| Admin Control Panel Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    // Public Admin Authentication Routes
    Route::get('/login', [AdminAuthController::class, 'login'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'authenticate'])->name('login.post');
    Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

    // All Admin Control Panel Management Routes Require Admin Login
    Route::middleware(['admin'])->group(function () {
        // Dashboard
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

        // Products Management
        Route::get('/products', [AdminProductController::class, 'index'])->name('products.index');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{id}', [AdminProductController::class, 'update'])->name('products.update');
        Route::get('/products/{id}/delete', [AdminProductController::class, 'delete'])->name('products.delete');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.destroy');

        // Categories Management (view folder: admin/categoty)
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
        Route::get('/categories/create', [AdminCategoryController::class, 'create'])->name('categories.create');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::get('/categories/{id}/edit', [AdminCategoryController::class, 'edit'])->name('categories.edit');
        Route::put('/categories/{id}', [AdminCategoryController::class, 'update'])->name('categories.update');
        Route::get('/categories/{id}/delete', [AdminCategoryController::class, 'delete'])->name('categories.delete');
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

        // Brands Management
        Route::get('/brands', [AdminBrandController::class, 'index'])->name('brands.index');
        Route::get('/brands/create', [AdminBrandController::class, 'create'])->name('brands.create');
        Route::post('/brands', [AdminBrandController::class, 'store'])->name('brands.store');
        Route::get('/brands/{id}/edit', [AdminBrandController::class, 'edit'])->name('brands.edit');
        Route::put('/brands/{id}', [AdminBrandController::class, 'update'])->name('brands.update');
        Route::get('/brands/{id}/delete', [AdminBrandController::class, 'delete'])->name('brands.delete');
        Route::delete('/brands/{id}', [AdminBrandController::class, 'destroy'])->name('brands.destroy');

        // Collections Management
        Route::get('/collections', [AdminCollectionController::class, 'index'])->name('collections.index');
        Route::get('/collections/create', [AdminCollectionController::class, 'create'])->name('collections.create');
        Route::post('/collections', [AdminCollectionController::class, 'store'])->name('collections.store');
        Route::get('/collections/{id}', [AdminCollectionController::class, 'show'])->name('collections.show');
        Route::post('/collections/{id}/products', [AdminCollectionController::class, 'addProduct'])->name('collections.products.add');
        Route::delete('/collections/{id}/products/{productId}', [AdminCollectionController::class, 'removeProduct'])->name('collections.products.remove');
        Route::get('/collections/{id}/edit', [AdminCollectionController::class, 'edit'])->name('collections.edit');
        Route::put('/collections/{id}', [AdminCollectionController::class, 'update'])->name('collections.update');
        Route::get('/collections/{id}/delete', [AdminCollectionController::class, 'delete'])->name('collections.delete');
        Route::delete('/collections/{id}', [AdminCollectionController::class, 'destroy'])->name('collections.destroy');

        // Coupons Management
        Route::get('/coupons', [AdminCouponController::class, 'index'])->name('coupons.index');
        Route::get('/coupons/create', [AdminCouponController::class, 'create'])->name('coupons.create');
        Route::post('/coupons', [AdminCouponController::class, 'store'])->name('coupons.store');
        Route::get('/coupons/{id}/edit', [AdminCouponController::class, 'edit'])->name('coupons.edit');
        Route::put('/coupons/{id}', [AdminCouponController::class, 'update'])->name('coupons.update');
        Route::get('/coupons/{id}/delete', [AdminCouponController::class, 'delete'])->name('coupons.delete');
        Route::delete('/coupons/{id}', [AdminCouponController::class, 'destroy'])->name('coupons.destroy');

        // Orders Management
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders.index');
        Route::post('/orders/{id}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');

        // Users / Clients Management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::get('/users/{id}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
        Route::put('/users/{id}', [AdminUserController::class, 'update'])->name('users.update');
        Route::get('/users/{id}/delete', [AdminUserController::class, 'delete'])->name('users.delete');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.destroy');

        // System: Payment, Reviews, Settings
        Route::get('/payments', [AdminPaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments', [AdminPaymentController::class, 'update'])->name('payments.update');

        Route::get('/reviews', [AdminReviewController::class, 'index'])->name('reviews.index');
        Route::post('/reviews/{id}/toggle', [AdminReviewController::class, 'toggleStatus'])->name('reviews.toggle');

        Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    });
});
