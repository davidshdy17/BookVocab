<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\VocabularyRequest;
use App\Http\Resources\VocabularyResource;
use App\Models\Vocabulary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VocabularyController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Vocabulary::query()
            ->with(['book:id,title,author', 'latestReview']);

        $search = trim((string) $request->query('search', ''));
        if ($search !== '') {
            $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $search);
            $normalized = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], Vocabulary::normalizeWord($search));
            $query->where(function ($q) use ($escaped, $normalized): void {
                $q->whereRaw("word LIKE ? ESCAPE '!'", ["%{$escaped}%"])
                    ->orWhereRaw("normalized_word LIKE ? ESCAPE '!'", ["%{$normalized}%"]);
            });
        }

        $bookId = $request->query('book_id');
        if ($bookId !== null && $bookId !== '' && ctype_digit((string) $bookId)) {
            $query->where('book_id', (int) $bookId);
        }

        $perPage = (int) $request->query('per_page', 15);
        $perPage = max(1, min(50, $perPage));

        $vocabularies = $query->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->paginate($perPage);

        return $this->paginatedResponse($vocabularies, VocabularyResource::class, 'Vocabulary entries retrieved successfully.');
    }

    public function store(VocabularyRequest $request): JsonResponse
    {
        $vocabulary = Vocabulary::create($request->validated());
        $vocabulary->load(['book:id,title,author', 'latestReview']);

        return $this->successResponse(
            new VocabularyResource($vocabulary),
            'Vocabulary entry created successfully.',
            201
        );
    }

    public function show(Vocabulary $vocabulary): JsonResponse
    {
        $vocabulary->load(['book:id,title,author', 'latestReview']);

        return $this->successResponse(
            new VocabularyResource($vocabulary),
            'Vocabulary entry retrieved successfully.'
        );
    }

    public function update(VocabularyRequest $request, Vocabulary $vocabulary): JsonResponse
    {
        $vocabulary->update($request->validated());
        $vocabulary->load(['book:id,title,author', 'latestReview']);

        return $this->successResponse(
            new VocabularyResource($vocabulary),
            'Vocabulary entry updated successfully.'
        );
    }

    public function destroy(Vocabulary $vocabulary): JsonResponse
    {
        $vocabulary->delete();

        return $this->successResponse(null, 'Vocabulary entry deleted successfully.');
    }
}
