<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VocabularyReview extends Model
{
    use HasFactory;

    public const RESULT_KNOWN = 'known';
    public const RESULT_NEED_PRACTICE = 'need_practice';

    public const RESULTS = [
        self::RESULT_KNOWN,
        self::RESULT_NEED_PRACTICE,
    ];

    protected $table = 'vocabulary_reviews';

    protected $fillable = [
        'vocabulary_id',
        'result',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
        ];
    }

    public function vocabulary(): BelongsTo
    {
        return $this->belongsTo(Vocabulary::class);
    }
}
