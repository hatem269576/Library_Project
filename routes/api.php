<?php

use App\Http\Controllers\AuthController;

use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::post('/register',[AuthController::class,'register']);
Route::post('/login',[AuthController::class,'login']);
Route::post('/logout',[AuthController::class,'logout'])->middleware('auth:sanctum');

// Store Book Route (Owner/Admin only)
Route::post('/book', [BookController::class, 'storeBook'])->middleware(['auth:sanctum', 'CheckRole']);

Route::middleware('auth:sanctum')->group(function () {

    Route::get('/categories', [CategoryController::class, 'index']);
    Route::get('/categories/{id}/books', [BookController::class, 'getBooksByCategory']);
    Route::get('orders/', [OrderController::class, 'getUserOrder']);
    
});

Route::get('/book/{title}', [BookController::class, 'getBookByTitle']);
Route::get('/books/all', [BookController::class, 'getAllBooks']);