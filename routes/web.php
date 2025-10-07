<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/create', [ProductController::class, 'create']);
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products/{id}/show', [ProductController::class, 'show']);
Route::delete('/products/{id}/delete', [ProductController::class, 'destroy']);

Route::get('/products/{id}/edit', [ProductController::class, 'edit']);
Route::put('/products/{id}/update', [ProductController::class, 'update']);
