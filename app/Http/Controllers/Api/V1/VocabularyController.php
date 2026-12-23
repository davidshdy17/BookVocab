<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\VocabularyRequest;
use App\Http\Resources\VocabularyResource;
use App\Models\Vocabulary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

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

    public function storeMany(Request $request): JsonResponse
    {
        $validated = Validator::make($request->all(), [
            'book_id' => ['required', 'integer', 'exists:books,id'],
            'words' => ['required', 'array', 'min:1', 'max:100'],
            'words.*' => ['required', 'string', 'max:255'],
            'meaning' => ['required', 'string', 'max:255'],
            'definition' => ['required', 'string'],
            'part_of_speech' => ['nullable', 'string', 'max:64'],
            'example_sentence' => ['nullable', 'string'],
        ])->validate();

        $words = collect($validated['words'])
            ->map(fn (string $word): string => trim($word))
            ->filter()
            ->unique(fn (string $word): string => Vocabulary::normalizeWord($word))
            ->values();

        if ($words->isEmpty()) {
            return $this->errorResponse('Enter at least one word.', 422);
        }

        $existing = Vocabulary::query()
            ->where('book_id', $validated['book_id'])
            ->whereIn('normalized_word', $words->map(fn (string $word): string => Vocabulary::normalizeWord($word)))
            ->pluck('word');
        $duplicates = $words->filter(fn (string $word): bool => $existing->contains(fn (string $saved): bool => Vocabulary::normalizeWord($saved) === Vocabulary::normalizeWord($word)));

        if ($duplicates->isNotEmpty()) {
            return $this->errorResponse('Already inscribed for this tome: '.$duplicates->implode(', '), 422);
        }

        $created = DB::transaction(function () use ($validated, $words) {
            return $words->map(fn (string $word): Vocabulary => Vocabulary::create([
                'book_id' => $validated['book_id'],
                'word' => $word,
                'meaning' => $validated['meaning'],
                'definition' => $validated['definition'],
                'part_of_speech' => $validated['part_of_speech'] ?? null,
                'example_sentence' => $validated['example_sentence'] ?? null,
            ]));
        });

        return $this->successResponse(['created_count' => $created->count()], 'Words inscribed successfully.', 201);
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
