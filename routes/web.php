<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\Admin\{
    DashboardController,
    ProductController,
    CategoryController,
    OrderController,
    UserController
};

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', [WebController::class, 'home'])->name('home');

// All Products
Route::get('/all-products', [WebController::class, 'allProducts'])->name('products.all');

// Products
Route::group(['prefix' => 'products'], function () {
    // Route::get('/all', [WebController::class, 'allProducts'])->name('products.all');
    Route::get('/{id}', [WebController::class, 'productDetails'])->name('products.show');
});

// Categories
Route::group(['prefix' => 'categories'], function () {
    Route::get('/', [WebController::class, 'categories'])->name('categories.index');
    Route::get('/{slug}', [WebController::class, 'categoryProducts'])->name('categories.show');
});

// Cart
Route::group(['prefix' => 'cart'], function () {
    Route::get('/', [WebController::class, 'viewCart'])->name('cart.view');
    Route::get('/add/{id}', [WebController::class, 'addtoCart'])->name('cart.add');
    Route::get('/remove/{id}', [WebController::class, 'removefromCart'])->name('cart.remove');
});

// Checkout
Route::get('/checkout', [WebController::class, 'showCheckout'])->name('checkout.show');
Route::post('/checkout', [WebController::class, 'processCheckout'])->name('checkout.process');
Route::get('/order-confirmation/{id}', [WebController::class, 'orderConfirmation'])->name('order.confirmation');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| Authenticated User Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => 'auth'], function () {
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    Route::get('/my-orders', [WebController::class, 'myOrders'])->name('my-orders');
    Route::get('/my-orders/{id}', [WebController::class, 'orderDetails'])->name('orders.show');
});

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/
Route::group(['middleware' => ['auth', 'admin'], 'prefix' => 'admin', 'as' => 'admin.'], function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Products Management
    Route::group(['prefix' => 'products', 'as' => 'products.'], function () {
        Route::get('/', [ProductController::class, 'index'])->name('index');
        Route::get('/create', [ProductController::class, 'create'])->name('create');
        Route::post('/', [ProductController::class, 'store'])->name('store');
        Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
        Route::put('/{product}', [ProductController::class, 'update'])->name('update');
        Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    });

    // Categories Management
    Route::group(['prefix' => 'categories', 'as' => 'categories.'], function () {
        Route::get('/', [CategoryController::class, 'index'])->name('index');
        Route::get('/create', [CategoryController::class, 'create'])->name('create');
        Route::post('/', [CategoryController::class, 'store'])->name('store');
        Route::get('/{category}/edit', [CategoryController::class, 'edit'])->name('edit');
        Route::put('/{category}', [CategoryController::class, 'update'])->name('update');
        Route::delete('/{category}', [CategoryController::class, 'destroy'])->name('destroy');
    });

    // Orders Management
    Route::group(['prefix' => 'orders', 'as' => 'orders.'], function () {
        Route::get('/', [OrderController::class, 'index'])->name('index');
        Route::get('/{order}', [OrderController::class, 'show'])->name('show');
    });

    // Users Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
});
