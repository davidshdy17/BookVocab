<?php

namespace Database\Factories;

use App\Models\Book;
use App\Models\ReadingLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReadingLog>
 */
class ReadingLogFactory extends Factory
{
    public function definition(): array
    {
        $start = fake()->numberBetween(1, 30);
        $end = $start + fake()->numberBetween(5, 25);

        return [
            'book_id' => Book::factory(),
            'started_page' => $start,
            'ended_page' => $end,
            'reading_date' => fake()->dateTimeBetween('-14 days', 'now')->format('Y-m-d'),
            'notes' => fake()->optional()->sentence(),
        ];
    }
}
