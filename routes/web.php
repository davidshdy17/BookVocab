<?php

use App\Models\Book;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/books', 'books.index')->name('books.index');
Route::get('/books/{book}', function (Book $book) {
    return view('books.show', ['bookId' => $book->id]);
})->name('books.show');
Route::view('/vocabularies', 'vocabularies.index')->name('vocabularies.index');
Route::view('/review', 'review.index')->name('review.index');
