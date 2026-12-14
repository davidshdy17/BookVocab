<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Vocabulary extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'word',
        'normalized_word',
        'meaning',
        'definition',
        'example_sentence',
        'part_of_speech',
    ];

    protected static function booted(): void
    {
        static::saving(function (Vocabulary $vocabulary): void {
            $vocabulary->word = trim((string) $vocabulary->word);
            $vocabulary->normalized_word = self::normalizeWord($vocabulary->word);
            $vocabulary->meaning = trim((string) $vocabulary->meaning);
            $vocabulary->definition = trim((string) $vocabulary->definition);

            if ($vocabulary->example_sentence !== null) {
                $trimmed = trim($vocabulary->example_sentence);
                $vocabulary->example_sentence = $trimmed === '' ? null : $trimmed;
            }

            if ($vocabulary->part_of_speech !== null) {
                $trimmed = trim($vocabulary->part_of_speech);
                $vocabulary->part_of_speech = $trimmed === '' ? null : $trimmed;
            }
        });
    }

    public static function normalizeWord(string $word): string
    {
        return mb_strtolower((string) preg_replace('/\s+/', ' ', trim($word)));
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(VocabularyReview::class);
    }

    public function latestReview(): HasOne
    {
        return $this->hasOne(VocabularyReview::class)->latestOfMany('reviewed_at');
    }
}
