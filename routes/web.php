<?php

use App\Http\Controllers\BookController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/books');
});

Route::get('/books', [BookController::class, 'index']);
Route::get('/books/create', [BookController::class, 'create']);
Route::post('/books', [BookController::class, 'store']);

Route::get('/books/{id}/edit', [BookController::class, 'edit']);
Route::post('/books/{id}', [BookController::class, 'update']);
Route::post('/books/{id}/delete', [BookController::class, 'destroy']);