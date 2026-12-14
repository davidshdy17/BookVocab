<?php

namespace App\Http\Controllers;

use App\Http\Requests\BookRequest;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        return $this->success(
            Book::paginate(10),
            'Books retrieved successfully'
        );
    }

    public function store(BookRequest $request)
    {
        $book = Book::create($request->validated());

        return $this->success($book, 'Book created successfully', 201);
    }

    public function show(Book $book)
    {
        return $this->success($book, 'Book retrieved successfully');
    }

    public function update(BookRequest $request, Book $book)
    {
        $book->update($request->validated());

        return $this->success($book, 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return $this->success(null, 'Book deleted successfully');
    }
}
