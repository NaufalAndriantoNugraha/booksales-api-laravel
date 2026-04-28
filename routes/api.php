<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\TransactionController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:api');

Route::middleware(['auth:api', 'role:admin'])->group(function () {
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/genres', [GenreController::class, 'index']);
    Route::get('/authors', [AuthorController::class, 'show']);
    Route::get('/transactions', [TransactionController::class, 'index']);

    Route::post('/books', [BookController::class, 'store']);
    Route::post('/books/{id}', [BookController::class, 'update']);
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    Route::post('/genres', [GenreController::class, 'store']);
    Route::post('/genres/{id}', [GenreController::class, 'update']);
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']);
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::post('/authors/{id}', [AuthorController::class, 'update']);
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);
});

Route::middleware(['auth:api', 'role:customer'])->group(function () {
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::get('/genres/{id}', [GenreController::class, 'show']);
    Route::get('/authors/{id}', [AuthorController::class, 'show']);
    Route::post('/transactions', [TransactionController::class, 'store']);
});
