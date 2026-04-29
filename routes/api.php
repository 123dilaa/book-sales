<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\GenreController;


//  ADMIN 
Route::middleware('admin')->group(function () {

    // READ ALL
    Route::get('/books', [BookController::class, 'index']);
    Route::get('/authors', [AuthorController::class, 'index']);
    Route::get('/genres', [GenreController::class, 'index']);

    // DELETE
    Route::delete('/books/{id}', [BookController::class, 'destroy']);
    Route::delete('/authors/{id}', [AuthorController::class, 'destroy']);
    Route::delete('/genres/{id}', [GenreController::class, 'destroy']);
});


//  CUSTOMER 
Route::middleware('customer')->group(function () {

    // SHOW
    Route::get('/books/{id}', [BookController::class, 'show']);
    Route::get('/authors/{id}', [AuthorController::class, 'show']);
    Route::get('/genres/{id}', [GenreController::class, 'show']);

    // CREATE
    Route::post('/books', [BookController::class, 'store']);
    Route::post('/authors', [AuthorController::class, 'store']);
    Route::post('/genres', [GenreController::class, 'store']);

    // UPDATE
    Route::put('/books/{id}', [BookController::class, 'update']);
    Route::put('/authors/{id}', [AuthorController::class, 'update']);
    Route::put('/genres/{id}', [GenreController::class, 'update']);
});