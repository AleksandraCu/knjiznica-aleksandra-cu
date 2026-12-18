<?php

use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/books');

Route::get('/pozdrav', function () {
    return 'Pozdrav iz moje Laravel aplikacije!';
});

Route::get('/o-nas', [PageController::class, 'about']);
Route::get('/pozdrav/{ime}', [PageController::class, 'greet']);
Route::get('/info', [PageController::class, 'info']);

Route::resource('authors', AuthorController::class);
Route::resource('books', BookController::class);
