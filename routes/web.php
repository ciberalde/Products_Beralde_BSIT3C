<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/welcome', function () {
    return view('welcome');
});

route::get('/productlist', [ProductController::class, 'viewProduct'])->name('product.list');
route::post('/product/add', [ProductController::class,'addProduct'])->name('product.add');
route::post('/products/add', [ProductController::class,'addProduct'])->name('products.add');
route::get('/product/edit/{index}', [ProductController::class, 'editProduct'])->name('product.edit');
route::post('/product/update/{index}', [ProductController::class, 'updateProduct'])->name('product.update');
route::delete('/product/delete/{index}', [ProductController::class, 'deleteproduct'])->name('product.delete');