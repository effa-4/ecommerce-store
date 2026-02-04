<?php

use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\WebController;


//homepage
Route::get('/', [WebController::class, 'home']);

//products
Route::get('/all-products', [WebController::class, 'allProducts']);
Route::get('/products/{id}', [WebController::class, 'productDetails']);

//categories
Route::get('/categories', [WebController::class, 'categories']);
Route::get('/categories/{slug}', [WebController::class, 'categoryProducts']);

//cart
Route::get('/cart', [WebController::class, 'viewCart']);
Route::get('/cart/add/{id}', [WebController::class, 'addtoCart']);
Route::get('/cart/remove/{id}', [WebController::class, 'removefromCart']);

//checkout
Route::get('/checkout', [WebController::class, 'showCheckout']);
Route::post('/checkout', [WebController::class, 'processCheckout']);

//order confirmation
Route::get('/order-confirmation/{id}', [WebController::class, 'orderConfirmation']);

//order history
Route::get('/my-orders', [WebController::class, 'orderHistory']);




//authentication routes
require __DIR__.'/auth.php';




//dashboard (protected route)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    });

Route::get('/my-orders', [WebController::class, 'myOrders'])->name('my-orders');
Route::get('/my-orders/{id}', [WebController::class, 'orderDetails'])->name('orders.show');




//admin panel routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

// Dashboard
Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])
    ->name('dashboard');

// Products
Route::get('/products', [App\Http\Controllers\Admin\ProductController::class, 'index'])
    ->name('products.index');
Route::get('/products/create', [App\Http\Controllers\Admin\ProductController::class, 'create'])
    ->name('products.create');
Route::post('/products', [App\Http\Controllers\Admin\ProductController::class, 'store'])
    ->name('products.store');
Route::get('/products/{product}/edit', [App\Http\Controllers\Admin\ProductController::class, 'edit'])
    ->name('products.edit');
Route::put('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'update'])
    ->name('products.update');
Route::delete('/products/{product}', [App\Http\Controllers\Admin\ProductController::class, 'destroy'])
    ->name('products.destroy');

// Categories
Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])
    ->name('categories.index');
Route::get('/categories/create', [App\Http\Controllers\Admin\CategoryController::class, 'create'])
    ->name('categories.create');
Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])
    ->name('categories.store');
Route::get('/categories/{category}/edit', [App\Http\Controllers\Admin\CategoryController::class, 'edit'])
    ->name('categories.edit');
Route::put('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])
    ->name('categories.update');
Route::delete('/categories/{category}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])
    ->name('categories.destroy');

// Orders
Route::get('/orders', [App\Http\Controllers\Admin\OrderController::class, 'index'])
    ->name('orders.index');
Route::get('/orders/{order}', [App\Http\Controllers\Admin\OrderController::class, 'show'])
    ->name('orders.show');

// Users
Route::get('/users', [App\Http\Controllers\Admin\UserController::class, 'index'])
    ->name('users.index');
});
