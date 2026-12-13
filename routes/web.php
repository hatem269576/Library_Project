<?php

use App\Http\Controllers\DashboardAuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\WalletController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

Route::get('/', function () {
    return redirect()->route('admin.login');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [DashboardAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [DashboardAuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [DashboardAuthController::class, 'logout'])->name('logout');

    Route::middleware('admin.web')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/books/create', [DashboardController::class, 'create'])->name('books.create');
        Route::post('/books', [BookController::class, 'storeBook'])->name('books.store');

        Route::get('/wallets', [WalletController::class, 'index'])->name('wallets');
        Route::post('/wallets/{user_id}/deposit', [WalletController::class, 'deposit'])->whereNumber('user_id')->name('wallets.deposit');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    });
});
