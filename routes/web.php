<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\BookController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\AuthorController;

Route::get('/', function () {
    return Inertia::render('welcome');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('dashboard', function () {
        return Inertia::render('dashboard');
    })->name('dashboard');
});

// Route::get('/books', [BookController::class, 'index']);
// Route::get('/genres', [GenreController::class, 'index']);
// Route::get('/authors', [AuthorController::class, 'index']);

require __DIR__ . '/settings.php';
require __DIR__ . '/auth.php';
