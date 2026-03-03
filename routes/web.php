<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\StockEntryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('products.index');
});

// Products (put create/store BEFORE {product})
Route::get('/products', [ProductController::class , 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class , 'create'])->name('products.create');
Route::post('/products', [ProductController::class , 'store'])->name('products.store');
Route::get('/products/{product}', [ProductController::class , 'show'])->name('products.show');

// Suppliers (put create/store BEFORE {supplier})
Route::get('/suppliers', [SupplierController::class , 'index'])->name('suppliers.index');
Route::get('/suppliers/create', [SupplierController::class , 'create'])->name('suppliers.create');
Route::post('/suppliers', [SupplierController::class , 'store'])->name('suppliers.store');
Route::get('/suppliers/{supplier}', [SupplierController::class , 'show'])->name('suppliers.show');

// Stock Entries
Route::get('/stock-entries/create', [StockEntryController::class , 'create'])->name('stock_entries.create');
Route::post('/stock-entries', [StockEntryController::class , 'store'])->name('stock_entries.store');