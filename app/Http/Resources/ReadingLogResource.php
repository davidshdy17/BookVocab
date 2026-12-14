<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReadingLogResource extends JsonResource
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
            'started_page' => $this->started_page,
            'ended_page' => $this->ended_page,
            'pages_read' => $this->pages_read,
            'reading_date' => $this->reading_date?->format('Y-m-d'),
            'notes' => $this->notes,
            'book' => $this->whenLoaded('book', fn () => [
                'id' => $this->book->id,
                'title' => $this->book->title,
                'author' => $this->book->author,
                'total_pages' => $this->book->total_pages,
            ]),
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
