<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\VocabularyReviewRequest;
use App\Http\Resources\VocabularyResource;
use App\Http\Resources\VocabularyReviewResource;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReviewController extends Controller
{
    public function random(Request $request): JsonResponse
    {
        $totalVocabularies = Vocabulary::count();
        $stats = $this->getReviewStats($totalVocabularies);

        if ($totalVocabularies === 0) {
            return $this->successResponse([
                'vocabulary' => null,
                'stats' => $stats,
            ], 'No vocabulary entries available for review.');
        }

        $query = Vocabulary::query()->with(['book:id,title,author', 'latestReview']);
        $query->whereDoesntHave('latestReview', fn ($review) => $review->where('result', VocabularyReview::RESULT_KNOWN));

        $excludeId = $request->query('exclude_id');
        if ($excludeId !== null && ctype_digit((string) $excludeId) && (clone $query)->count() > 1) {
            $query->where('id', '!=', (int) $excludeId);
        }

        $vocabulary = $query->inRandomOrder()->first();

        return $this->successResponse([
            'vocabulary' => $vocabulary ? new VocabularyResource($vocabulary) : null,
            'stats' => $stats,
        ], 'Random vocabulary entry retrieved successfully.');
    }

    public function reset(): JsonResponse
    {
        DB::table('vocabulary_reviews')->delete();

        return $this->successResponse([
            'stats' => $this->getReviewStats(Vocabulary::count()),
        ], 'Memory trial reset. Your vocabulary entries are still saved.');
    }

    public function storeResult(VocabularyReviewRequest $request, Vocabulary $vocabulary): JsonResponse
    {
        $review = $vocabulary->reviews()->create([
            'result' => $request->validated('result'),
            'reviewed_at' => now(),
        ]);

        $stats = $this->getReviewStats(Vocabulary::count());

        return $this->successResponse([
            'review' => new VocabularyReviewResource($review),
            'stats' => $stats,
        ], 'Review result recorded successfully.', 201);
    }

    /**
     * @return array<string, int>
     */
    private function getReviewStats(int $totalVocabularies): array
    {
        $counts = VocabularyReview::query()
            ->selectRaw('result, COUNT(*) as aggregate')
            ->groupBy('result')
            ->pluck('aggregate', 'result');

        $known = (int) ($counts[VocabularyReview::RESULT_KNOWN] ?? 0);
        $needPractice = (int) ($counts[VocabularyReview::RESULT_NEED_PRACTICE] ?? 0);

        return [
            'total_vocabularies' => $totalVocabularies,
            'total_reviews' => $known + $needPractice,
            'known_count' => $known,
            'need_practice_count' => $needPractice,
        ];
    }
}
