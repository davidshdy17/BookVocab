<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VocabularyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'book_id' => $this->book_id,
            'word' => $this->word,
            'normalized_word' => $this->normalized_word,
            'meaning' => $this->meaning,
            'definition' => $this->definition,
            'example_sentence' => $this->example_sentence,
            'part_of_speech' => $this->part_of_speech,
            'book' => $this->whenLoaded('book', fn () => [
                'id' => $this->book->id,
                'title' => $this->book->title,
                'author' => $this->book->author,
            ]),
            'latest_review' => $this->whenLoaded('latestReview', fn () => $this->latestReview ? [
                'result' => $this->latestReview->result,
                'reviewed_at' => $this->latestReview->reviewed_at?->toISOString(),
            ] : null),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
