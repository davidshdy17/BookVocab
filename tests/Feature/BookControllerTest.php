<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\ReadingLog;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_paginated_books_with_search_and_status_filter(): void
    {
        Book::factory()->count(12)->create(['status' => Book::STATUS_WANT_TO_READ]);
        Book::factory()->create([
            'title' => '100% Clean_Code',
            'author' => 'Robert Martin',
            'status' => Book::STATUS_READING,
        ]);

        $response = $this->getJson('/api/v1/books?per_page=10');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Books retrieved successfully.',
            ])
            ->assertJsonCount(10, 'data.items')
            ->assertJsonPath('data.meta.total', 13);

        // Search with special characters & status filter
        $filtered = $this->getJson('/api/v1/books?search=100%25&status=reading');
        $filtered->assertStatus(200)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.title', '100% Clean_Code');
    }

    public function test_store_creates_book_with_default_status(): void
    {
        $payload = [
            'title' => 'Clean Code',
            'author' => 'Robert C. Martin',
            'description' => 'A handbook of agile software craftsmanship.',
            'total_pages' => 464,
            'cover_url' => 'https://example.com/clean-code.jpg',
        ];

        $response = $this->postJson('/api/v1/books', $payload);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Book created successfully.',
                'data' => [
                    'title' => 'Clean Code',
                    'status' => 'want_to_read',
                    'completion_progress' => 0,
                ],
            ]);

        $this->assertDatabaseHas('books', [
            'title' => 'Clean Code',
            'status' => 'want_to_read',
        ]);
    }

    public function test_store_validates_required_fields_and_bounds(): void
    {
        $response = $this->postJson('/api/v1/books', [
            'title' => '',
            'total_pages' => 0,
            'cover_url' => 'invalid-url',
            'status' => 'invalid-status',
        ]);

        $response->assertStatus(422)
            ->assertJsonPath('success', false)
            ->assertJsonPath('message', 'The given data was invalid.')
            ->assertJsonValidationErrors(['title', 'author', 'total_pages', 'cover_url', 'status']);
    }

    public function test_book_cannot_be_marked_completed_before_reaching_final_page(): void
    {
        $book = Book::factory()->create([
            'total_pages' => 200,
            'status' => Book::STATUS_READING,
        ]);

        ReadingLog::create([
            'book_id' => $book->id,
            'started_page' => 1,
            'ended_page' => 150,
            'reading_date' => '2026-12-10',
        ]);

        $failResponse = $this->putJson("/api/v1/books/{$book->id}", [
            'status' => Book::STATUS_COMPLETED,
        ]);

        $failResponse->assertStatus(422)
            ->assertJsonValidationErrors(['status']);

        // Reach final page
        ReadingLog::create([
            'book_id' => $book->id,
            'started_page' => 151,
            'ended_page' => 200,
            'reading_date' => '2026-12-11',
        ]);

        $okResponse = $this->putJson("/api/v1/books/{$book->id}", [
            'status' => Book::STATUS_COMPLETED,
        ]);

        $okResponse->assertStatus(200)
            ->assertJsonPath('data.status', Book::STATUS_COMPLETED)
            ->assertJsonPath('data.completion_progress', 100);
    }

    public function test_destroy_book_cascades_dependent_records(): void
    {
        $book = Book::factory()->create(['total_pages' => 100]);
        $log = ReadingLog::create([
            'book_id' => $book->id,
            'started_page' => 1,
            'ended_page' => 20,
            'reading_date' => '2026-12-10',
        ]);
        $vocab = Vocabulary::factory()->create(['book_id' => $book->id]);
        $review = VocabularyReview::factory()->create(['vocabulary_id' => $vocab->id]);

        $response = $this->deleteJson("/api/v1/books/{$book->id}");

        $response->assertStatus(200)
            ->assertJson(['success' => true]);

        $this->assertDatabaseMissing('books', ['id' => $book->id]);
        $this->assertDatabaseMissing('reading_logs', ['id' => $log->id]);
        $this->assertDatabaseMissing('vocabularies', ['id' => $vocab->id]);
        $this->assertDatabaseMissing('vocabulary_reviews', ['id' => $review->id]);
    }

    public function test_missing_book_returns_standard_404_json(): void
    {
        $response = $this->getJson('/api/v1/books/999999');

        $response->assertStatus(404)
            ->assertJson([
                'success' => false,
                'message' => 'Requested resource does not exist.',
            ]);
    }
}
