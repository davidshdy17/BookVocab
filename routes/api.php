<?php

use App\Http\Controllers\Api\V1\BookController;
use App\Http\Controllers\Api\V1\DashboardController;
use App\Http\Controllers\Api\V1\ReadingLogController;
use App\Http\Controllers\Api\V1\ReviewController;
use App\Http\Controllers\Api\V1\VocabularyController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->name('api.v1.')->group(function (): void {
    Route::apiResource('books', BookController::class);

    Route::get('books/{book}/reading-logs', [ReadingLogController::class, 'index']);
    Route::post('books/{book}/reading-logs', [ReadingLogController::class, 'store']);
    Route::delete('reading-logs/{readingLog}', [ReadingLogController::class, 'destroy']);

    Route::apiResource('vocabularies', VocabularyController::class);
    Route::post('vocabularies/bulk', [VocabularyController::class, 'storeMany']);

    Route::get('review/random', [ReviewController::class, 'random']);
    Route::post('review/{vocabulary}/result', [ReviewController::class, 'storeResult']);
    Route::post('review/reset', [ReviewController::class, 'reset']);

    Route::get('dashboard', [DashboardController::class, 'index']);
});
