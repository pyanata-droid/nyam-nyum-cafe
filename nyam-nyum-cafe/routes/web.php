<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::view('/products', 'products.index')->name('products.index');
    Route::view('/history', 'history.index')->name('history.index');

    Route::view('/pos', 'pos.index')->name('pos.index');

    Route::resource('categories', App\Http\Controllers\CategoryController::class);
    Route::resource('products', ProductController::class);

    Route::post('/pos/add/{product}', [PosController::class, 'addToCart'])
        ->name('pos.add');

    Route::post('/pos/checkout', [PosController::class, 'checkout'])
        ->name('pos.checkout');

    Route::get('/pos', [PosController::class, 'index'])
        ->name('pos.index');
    
    Route::get('/history', [HistoryController::class,'index'])
        ->name('history.index');

    Route::get('/receipt/{transaction}', [App\Http\Controllers\TransactionController::class, 'receipt'])
        ->name('transactions.receipt');
    
    Route::get('/transactions/{transaction}/receipt', [TransactionController::class, 'receipt'])
        ->name('transactions.receipt');
}); 

require __DIR__.'/auth.php';
