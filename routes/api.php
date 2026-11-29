<?php

use App\Http\Controllers\BookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Store Book Route
Route::post('/book', [BookController::class, 'storeBook'])->middleware(['auth:sanctum', 'CheckRole']);
