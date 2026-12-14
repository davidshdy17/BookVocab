<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::query()
            ->with('readingLogs:id,book_id,started_page,ended_page')
            ->withCount(['readingLogs', 'vocabularies']);

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $pattern = "%{$escaped}%";
            $query->where(function ($q) use ($pattern): void {
                $q->whereRaw("title LIKE ? ESCAPE '!'", [$pattern])
                    ->orWhereRaw("author LIKE ? ESCAPE '!'", [$pattern]);
            });
        }

        $status = trim((string) $request->query('status', ''));
        if ($status !== '' && in_array($status, Book::STATUSES, true)) {
            $query->where('status', $status);
        }

        $perPage = (int) $request->query('per_page', 10);
        $perPage = max(1, min(50, $perPage));

        $books = $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return $this->paginatedResponse($books, BookResource::class, 'Books retrieved successfully.');
    }

    public function store(BookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        $book->load('readingLogs:id,book_id,started_page,ended_page');
        $book->loadCount(['readingLogs', 'vocabularies']);

        return $this->successResponse(
            new BookResource($book),
            'Book created successfully.',
            201
        );
    }

    public function show(Book $book): JsonResponse
    {
        $book->load('readingLogs:id,book_id,started_page,ended_page');
        $book->loadCount(['readingLogs', 'vocabularies']);

        return $this->successResponse(
            new BookResource($book),
            'Book retrieved successfully.'
        );
    }

    public function update(BookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());
        $book->load('readingLogs:id,book_id,started_page,ended_page');
        $book->loadCount(['readingLogs', 'vocabularies']);

        return $this->successResponse(
            new BookResource($book),
            'Book updated successfully.'
        );
    }

    public function destroy(Book $book): JsonResponse
    {
        $book->delete();

        return $this->successResponse(null, 'Book deleted successfully.');
    }
}
