<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReadingLogRequest;
use App\Http\Resources\BookResource;
use App\Http\Resources\ReadingLogResource;
use App\Models\Book;
use App\Models\ReadingLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReadingLogController extends Controller
{
    public function index(Request $request, Book $book): JsonResponse
    {
        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(50, $perPage));

        $logs = $book->readingLogs()
            ->orderByDesc('reading_date')
            ->orderByDesc('id')
            ->paginate($perPage);

        return $this->paginatedResponse($logs, ReadingLogResource::class, 'Reading sessions retrieved successfully.');
    }

    public function store(ReadingLogRequest $request, Book $book): JsonResponse
    {
        $readingLog = DB::transaction(function () use ($request, $book): ReadingLog {
            /** @var ReadingLog $log */
            $log = $book->readingLogs()->create($request->validated());

            // Auto-transition want_to_read -> reading when a session is logged
            if ($book->status === Book::STATUS_WANT_TO_READ) {
                $book->update(['status' => Book::STATUS_READING]);
            }

            return $log;
        });

        $book->refresh()->load('readingLogs:id,book_id,started_page,ended_page');
        $book->loadCount(['readingLogs', 'vocabularies']);

        return $this->successResponse([
            'reading_log' => new ReadingLogResource($readingLog),
            'book' => new BookResource($book),
        ], 'Reading session recorded successfully.', 201);
    }

    public function destroy(ReadingLog $readingLog): JsonResponse
    {
        $book = $readingLog->book;

        DB::transaction(function () use ($readingLog, $book): void {
            $readingLog->delete();

            // Maintain BR-03 invariant if a completed book drops below total_pages after deletion
            if ($book && $book->status === Book::STATUS_COMPLETED && $book->highestPageReached() < $book->total_pages) {
                $book->update(['status' => Book::STATUS_READING]);
            }
        });

        return $this->successResponse(null, 'Reading session deleted successfully.');
    }
}
