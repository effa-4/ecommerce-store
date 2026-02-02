<?php

use Illuminate\Support\Facades\Route;
USE App\Http\Controllers\WebController;


//homepage
Route::get('/', [WebController::class, 'home']);

//products
Route::get('/all-products', [WebController::class, 'allProducts']);
Route::get('/products/{id}', [WebController::class, 'productDetails']);

//categories
Route::get('/categories', [WebController::class, 'allproducts']);
Route::get('/categories/{slug}', [WebController::class, 'categoryProducts']);

//cart
Route::get('/cart', [WebController::class, 'viewCart']);
Route::get('/cart/add/{id}', [WebController::class, 'addtoCart']);
Route::get('/cart/remove/{id}', [WebController::class, 'removefromCart']);

//checkout
Route::get('/checkout', [WebController::class, 'showCheckout']);
Route::get('/checkout', [WebController::class, 'processCheckout']);

//order confirmation
Route::get('/order-confirmation/{id}', [WebController::class, 'orderConfirmation']);


//authentication routes
require __DIR__.'/auth.php';


//dashboard (protected route)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [WebController::class, 'dashboard'])->name('dashboard');
    });

