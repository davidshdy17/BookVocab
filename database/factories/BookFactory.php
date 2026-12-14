<?php

namespace Database\Factories;

use App\Models\Book;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(3),
            'author' => fake()->name(),
            'description' => fake()->paragraph(),
            'total_pages' => fake()->numberBetween(80, 500),
            'cover_url' => null,
            'status' => fake()->randomElement([
                Book::STATUS_WANT_TO_READ,
                Book::STATUS_READING,
                Book::STATUS_ABANDONED,
            ]),
        ];
    }
}
