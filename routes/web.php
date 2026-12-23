<?php

use App\Models\Book;
use App\Models\ReadingLog;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Support\Facades\Route;

Route::view('/', 'dashboard')->name('dashboard');
Route::view('/books', 'books.index')->name('books.index');
Route::get('/books/{book}', function (Book $book) {
    return view('books.show', ['bookId' => $book->id]);
})->name('books.show');
Route::view('/vocabularies', 'vocabularies.index')->name('vocabularies.index');
Route::view('/review', 'review.index')->name('review.index');
Route::get('/exports/words.pdf', function () {
    $vocabularies = Vocabulary::query()->with(['book', 'latestReview'])->orderBy('word')->get();
    $summary = [
        'total' => $vocabularies->count(),
        'known' => $vocabularies->filter(fn (Vocabulary $word): bool => $word->latestReview?->result === VocabularyReview::RESULT_KNOWN)->count(),
        'need_practice' => $vocabularies->filter(fn (Vocabulary $word): bool => $word->latestReview?->result === VocabularyReview::RESULT_NEED_PRACTICE)->count(),
        'new' => $vocabularies->filter(fn (Vocabulary $word): bool => $word->latestReview === null)->count(),
    ];

    return view('exports.words', compact('vocabularies', 'summary'));
})->name('exports.words.pdf');
Route::get('/backup', function () {
    $backup = [
        'format' => 'bookvocab-backup',
        'version' => 1,
        'created_at' => now()->toIso8601String(),
        'books' => Book::with('readingLogs')->get(),
        'vocabularies' => Vocabulary::with('reviews')->get(),
        'reading_logs' => ReadingLog::all(),
    ];

    return response()->streamDownload(function () use ($backup): void {
        echo json_encode($backup, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    }, 'bookvocab-backup-'.now()->format('Y-m-d_His').'.json', ['Content-Type' => 'application/json']);
})->name('backup.download');
