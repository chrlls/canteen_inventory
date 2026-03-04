<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\StockEntryController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

// Root → redirect to product list
Route::get('/', fn() => redirect()->route('products.index'));

// Products
Route::get('/products', [ProductController::class , 'index'])->name('products.index');
Route::get('/products/create', [ProductController::class , 'create'])->name('products.create');
Route::post('/products', [ProductController::class , 'store'])->name('products.store');
Route::get('/products/{product}', [ProductController::class , 'show'])->name('products.show');

// Suppliers
Route::get('/suppliers', [SupplierController::class , 'index'])->name('suppliers.index');
Route::get('/suppliers/create', [SupplierController::class , 'create'])->name('suppliers.create');
Route::post('/suppliers', [SupplierController::class , 'store'])->name('suppliers.store');
Route::get('/suppliers/{supplier}', [SupplierController::class , 'show'])->name('suppliers.show');

// Stock Entries (create + store only — no index/show/edit/delete needed)
Route::get('/stock-entries/create', [StockEntryController::class , 'create'])->name('stock_entries.create');
Route::post('/stock-entries', [StockEntryController::class , 'store'])->name('stock_entries.store');