<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\BookController;
use App\Models\Genres;
use App\Models\Author;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/authors', [AuthorController::class, 'index']);

Route::get('/genres', [GenresController::class, 'index']);

Route::get('/books', [BookController::class, 'index']);