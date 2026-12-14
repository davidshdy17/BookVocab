<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\Vocabulary;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vocabulary>
 */
class VocabularyFactory extends Factory
{
    public function definition(): array
    {
        $word = fake()->unique()->word();

        return [
            'book_id' => Book::factory(),
            'word' => $word,
            'normalized_word' => Vocabulary::normalizeWord($word),
            'meaning' => fake()->words(2, true),
            'definition' => fake()->sentence(),
            'example_sentence' => fake()->optional()->sentence(),
            'part_of_speech' => fake()->randomElement(['noun', 'verb', 'adjective', 'adverb']),
        ];
    }
}
