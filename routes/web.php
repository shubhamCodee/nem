<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/products', [ProductController::class, 'index'])->name('products.index');

Route::get("/tasks", [TaskController::class, "index"])->name("tasks.index");

Route::get('/orders', [OrderController::class, 'index']);
