<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\StockTransactionController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';

/*
|--------------------------------------------------------------------------
| AUTHENTICATED ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // PROFILE
    Route::get('/profile', function () {
        return view('profile.edit');
    })->name('profile.edit');

    // PRODUCTS
    Route::resource('products', ProductController::class);

    // CATEGORIES
    Route::resource('categories', CategoryController::class)
        ->middleware('role:admin,manager');

    // SUPPLIERS
    Route::resource('suppliers', SupplierController::class)
        ->middleware('role:admin,manager');

    // STOCK
    Route::resource('stock-transactions', StockTransactionController::class)
        ->only(['index', 'create', 'store', 'show']);

    Route::resource('stock-opnames', StockOpnameController::class)
        ->only(['index', 'create', 'store']);

    Route::post('stock-opnames/{id}/approve', [StockOpnameController::class, 'approve'])
        ->name('stock-opnames.approve')
        ->middleware('role:admin,manager');

    Route::post('stock-opnames/{id}/reject', [StockOpnameController::class, 'reject'])
        ->name('stock-opnames.reject')
        ->middleware('role:admin,manager');

    // REPORTS
    Route::prefix('reports')->name('reports.')->middleware('role:admin,manager')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/stock-summary', [ReportController::class, 'stockSummary'])->name('stock-summary');
        Route::get('/transactions', [ReportController::class, 'transactions'])->name('transactions');
    });

    // USERS
    Route::resource('users', UserController::class)
        ->middleware('role:admin');
});