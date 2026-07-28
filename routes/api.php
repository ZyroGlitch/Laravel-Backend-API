<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostsController;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

// Basic CRUD API
Route::get('/', [PostsController::class, 'index'])->name('post.index');
Route::post('/post', [PostsController::class, 'store'])->name('post.store');
Route::get('/post/{post_id}', [PostsController::class, 'show'])->name('post.show');
Route::put('/post/{post_id}', [PostsController::class, 'update'])->name('post.update');
Route::delete('/post/{post_id}', [PostsController::class, 'delete'])->name('post.delete');

// Basic CRUD API with Authentication
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');
