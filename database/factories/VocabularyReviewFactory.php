<?php

namespace Database\Factories;

use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<VocabularyReview>
 */
class VocabularyReviewFactory extends Factory
{
    public function definition(): array
    {
        return [
            'vocabulary_id' => Vocabulary::factory(),
            'result' => fake()->randomElement(VocabularyReview::RESULTS),
            'reviewed_at' => fake()->dateTimeBetween('-7 days', 'now'),
        ];
    }
}
