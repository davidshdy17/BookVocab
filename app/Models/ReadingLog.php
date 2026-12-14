<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReadingLog extends Model
{
    use HasFactory;

    protected $table = 'reading_logs';

    protected $fillable = [
        'book_id',
        'started_page',
        'ended_page',
        'reading_date',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'started_page' => 'integer',
            'ended_page' => 'integer',
            'reading_date' => 'date',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Inclusive pages read in this session.
     */
    protected function pagesRead(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->ended_page - $this->started_page + 1,
        );
    }
}
