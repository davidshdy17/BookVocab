<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $highestPage = $this->highestPageReached();
        $totalPagesRead = $this->totalPagesRead();
        $completionProgress = $this->completionProgress();

        return [
            'id' => $this->id,
            'title' => $this->title,
            'author' => $this->author,
            'description' => $this->description,
            'total_pages' => $this->total_pages,
            'cover_url' => $this->cover_url,
            'status' => $this->status,
            'highest_page_reached' => $highestPage,
            'total_pages_read' => $totalPagesRead,
            'completion_progress' => $completionProgress,
            'reading_logs_count' => $this->whenCounted('readingLogs'),
            'vocabularies_count' => $this->whenCounted('vocabularies'),
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
