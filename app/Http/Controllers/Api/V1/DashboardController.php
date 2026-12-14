<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\ReadingLogResource;
use App\Models\Book;
use App\Models\ReadingLog;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        $statusCounts = Book::query()
            ->selectRaw('status, COUNT(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        $byStatus = [];
        $totalBooks = 0;
        foreach (Book::STATUSES as $status) {
            $count = (int) ($statusCounts[$status] ?? 0);
            $byStatus[$status] = $count;
            $totalBooks += $count;
        }

        $totalVocabularies = Vocabulary::count();

        $reviewCounts = VocabularyReview::query()
            ->selectRaw('result, COUNT(*) as aggregate')
            ->groupBy('result')
            ->pluck('aggregate', 'result');

        $knownReviews = (int) ($reviewCounts[VocabularyReview::RESULT_KNOWN] ?? 0);
        $needPracticeReviews = (int) ($reviewCounts[VocabularyReview::RESULT_NEED_PRACTICE] ?? 0);

        $recentReadingLogs = ReadingLog::query()
            ->with('book:id,title,author,total_pages')
            ->orderByDesc('reading_date')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $weekStart = now()->subDays(6)->startOfDay();
        $weekEnd = now()->endOfDay();

        $weeklyStats = ReadingLog::query()
            ->whereDate('reading_date', '>=', $weekStart->toDateString())
            ->whereDate('reading_date', '<=', $weekEnd->toDateString())
            ->selectRaw('COUNT(*) as sessions_count, COALESCE(SUM(ended_page - started_page + 1), 0) as total_pages_read')
            ->first();

        return $this->successResponse([
            'books' => [
                'total' => $totalBooks,
                'by_status' => $byStatus,
            ],
            'vocabularies' => [
                'total' => $totalVocabularies,
            ],
            'reviews' => [
                'total' => $knownReviews + $needPracticeReviews,
                'known' => $knownReviews,
                'need_practice' => $needPracticeReviews,
            ],
            'recent_reading_activity' => ReadingLogResource::collection($recentReadingLogs),
            'weekly_reading_summary' => [
                'sessions_count' => (int) ($weeklyStats?->sessions_count ?? 0),
                'total_pages_read' => (int) ($weeklyStats?->total_pages_read ?? 0),
                'period_start' => $weekStart->toDateString(),
                'period_end' => $weekEnd->toDateString(),
            ],
        ], 'Dashboard summary retrieved successfully.');
    }
}
