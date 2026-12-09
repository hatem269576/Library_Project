<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DeviceTokenController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\WalletController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Admin routes
Route::middleware(['auth:sanctum', 'CheckRole'])->group(function () {
    Route::post('/book', [BookController::class, 'storeBook']);
    Route::get('/admin/orders', [OrderController::class, 'getAllOrders']);
    Route::put('/admin/orders/{id}', [OrderController::class, 'updateOrderStatus'])->whereNumber('id');
});

// Authenticated user routes (Browse, Search, Details, Orders)
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/search/{name}', [CategoryController::class, 'searchByName']);
    Route::get('/categories/{id}/books', [BookController::class, 'getBooksByCategory'])->whereNumber('id');

    Route::get('/books/all', [BookController::class, 'getAllBooks']);
    Route::get('/books/search/{title}', [BookController::class, 'getBookByTitle']);
    Route::get('/books/{id}', [BookController::class, 'show'])->whereNumber('id');   //return books with its categories

    Route::get('/orders', [OrderController::class, 'getUserOrders']);

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead']);

    // Register FCM device token
    // Can be tested temporarily with Bruno using a dummy token.
    // Final integration and real FCM token testing will be done through Flutter.

    Route::post('/device-tokens', [DeviceTokenController::class, 'store']);
});

// Customer routes (Cart, Checkout, Wallet, Favorites)
Route::middleware(['auth:sanctum', 'AuthCustomer'])->group(function () {
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/{book_id}', [CartController::class, 'addToCart']);
        Route::put('/{book_id}', [CartController::class, 'editQuantity']);
        Route::put('/{book_id}/return-date', [CartController::class, 'setReturnDate']);
        Route::delete('/{book_id}', [CartController::class, 'removeFromCart']);
        Route::delete('/', [CartController::class, 'clearCart']);
    });

    Route::post('/confirmOrder', [OrderController::class, 'confirmOrder']);

    Route::prefix('wallet')->group(function () {
        Route::get('/', [WalletController::class, 'show']);
        Route::put('/pay-method', [WalletController::class, 'updatePayMethod']);
        Route::post('/deposit', [WalletController::class, 'deposit']);
    });

    Route::prefix('favorites')->group(function () {
        Route::get('/', [FavoriteController::class, 'index']);
        Route::post('/{book_id}', [FavoriteController::class, 'add'])->whereNumber('book_id');
        Route::delete('/{book_id}', [FavoriteController::class, 'remove'])->whereNumber('book_id');
    });
});
