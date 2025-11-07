<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PassportAuthController;

Route::middleware(['basic.auth'])->group(function () {
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/products/{type?}', [ProductController::class, 'index']);
    Route::get('/products/{product}', [ProductController::class, 'show']);
    Route::get('/categories/{type?}', [CategoryController::class, 'index'])->where('type', 'is_products|default');
    Route::get('/categories/{category}', [CategoryController::class, 'show']);

    Route::middleware(['optional.auth'])->group(function () {
    Route::get('/cart/items', [CartController::class, 'cartItems']);
    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::delete('/cart/item/{id}', [CartController::class, 'deleteCartItem']);
    Route::post('/cart/add', [CartController::class, 'addToCart']);
    Route::get('cart/count', [CartController::class, 'getCartCounts']);
});

});


//sanctum
// Route::middleware(['auth:sanctum',])->group(function () {
//     Route::post('/logout', [AuthController::class, 'logout']);
//     Route::get('/profile', [AuthController::class, 'profile']);
//     Route::put('/profile', [AuthController::class, 'updateProfile']);
//     Route::post('/products/{id}', [ProductController::class, 'update']);

//     // 🔒 ADMIN ONLY ROUTES
//     Route::middleware('is_admin')->group(function () {
//        Route::apiResource('products', ProductController::class)
//        ->except(['index', 'show', 'update']);
//        Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
//        Route::get('/orders', [OrderController::class, 'orders'])->name('orders.index'); 
//        Route::get('/orders/{id}', [OrderController::class, 'show']);
//        Route::get('/users', [AuthController::class, 'getUsers']);
//        Route::get('/stats', [AuthController::class, 'stats']);
//        Route::get('/orders/{id}/invoice', [OrderController::class, 'generateInvoice']);
//     });
// });
//passport

Route::prefix('passport')
    ->middleware(['basic.auth'])
    ->group(function () {
        Route::post('register', [PassportAuthController::class, 'register']);
        Route::post('login', [PassportAuthController::class, 'login']);
    });
Route::middleware(['basic.auth','convert.auth','auth:api'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);
    Route::post('/products/{id}', [ProductController::class, 'update']);

    // 🔒 ADMIN ONLY ROUTES
    Route::middleware('is_admin')->group(function () {
       Route::apiResource('products', ProductController::class)
       ->except(['index', 'show', 'update']);
       Route::apiResource('categories', CategoryController::class)->except(['index', 'show']);
       Route::get('/orders', [OrderController::class, 'orders'])->name('orders.index'); 
       Route::get('/orders/{id}', [OrderController::class, 'show']);
       Route::get('/users', [AuthController::class, 'getUsers']);
       Route::get('/stats', [AuthController::class, 'stats']);
       Route::get('/orders/{id}/invoice', [OrderController::class, 'generateInvoice']);
    });
});
