<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Models\Product;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('products', ProductController::class);
Route::get('/', function () {
    $productCount = Product::count();
    $totalStock = Product::sum('stock');
    $averagePrice = Product::avg('price');
    $mostExpensive = Product::orderByDesc('price')->first();

    return view('dashboard', compact('productCount', 'totalStock', 'averagePrice', 'mostExpensive'));
})->name('dashboard');

Route::resource('products', App\Http\Controllers\ProductController::class);