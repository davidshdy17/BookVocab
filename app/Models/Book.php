<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    public const STATUS_WANT_TO_READ = 'want_to_read';
    public const STATUS_READING = 'reading';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_ABANDONED = 'abandoned';

    public const STATUSES = [
        self::STATUS_WANT_TO_READ,
        self::STATUS_READING,
        self::STATUS_COMPLETED,
        self::STATUS_ABANDONED,
    ];

    protected $fillable = [
        'title',
        'author',
        'description',
        'total_pages',
        'cover_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_pages' => 'integer',
        ];
    }

    public function readingLogs(): HasMany
    {
        return $this->hasMany(ReadingLog::class);
    }

    public function vocabularies(): HasMany
    {
        return $this->hasMany(Vocabulary::class);
    }

    /**
     * Highest valid page reached across all reading sessions.
     */
    public function highestPageReached(): int
    {
        if (array_key_exists('reading_logs_max_ended_page', $this->attributes)) {
            return (int) ($this->attributes['reading_logs_max_ended_page'] ?? 0);
        }

        if ($this->relationLoaded('readingLogs')) {
            return (int) ($this->readingLogs->max('ended_page') ?? 0);
        }

        return (int) ($this->readingLogs()->max('ended_page') ?? 0);
    }

    /**
     * Total pages read across all sessions (activity metric, inclusive ranges).
     */
    public function totalPagesRead(): int
    {
        if ($this->relationLoaded('readingLogs')) {
            return (int) $this->readingLogs->sum(fn (ReadingLog $log) => $log->ended_page - $log->started_page + 1);
        }

        return (int) ($this->readingLogs()
            ->selectRaw('COALESCE(SUM(ended_page - started_page + 1), 0) as total_read')
            ->value('total_read') ?? 0);
    }

    /**
     * Completion percentage (0-100) based on furthest page reached.
     */
    public function completionProgress(): float
    {
        if ($this->total_pages <= 0) {
            return 0.0;
        }

        $highest = $this->highestPageReached();
        $percentage = ($highest / $this->total_pages) * 100;

        return round(min(100.0, max(0.0, $percentage)), 2);
    }
}
