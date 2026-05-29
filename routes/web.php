<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});

/* Resource Routes */

Route::resource('products', ProductController::class);
Route::resource('category', CategoryController::class);
Route::resource('posts', PostController::class);
Route::resource('comments', CommentController::class);
Route::get('/order', [OrderController::class,'order']);
// Route::get('/user', [UserController::class,'singleuser'])
//     ->name('view.user');
Route::get('/user', [UserController::class, 'index'])->name('view.user');