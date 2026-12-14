<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\ReadingLog;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_review_random_handles_empty_and_populated_states(): void
    {
        $emptyRes = $this->getJson('/api/v1/review/random');
        $emptyRes->assertStatus(200)
            ->assertJsonPath('data.vocabulary', null)
            ->assertJsonPath('data.stats.total_vocabularies', 0);

        $book = Book::factory()->create();
        $vocab = Vocabulary::factory()->create(['book_id' => $book->id, 'word' => 'Lucid']);

        $oneRes = $this->getJson('/api/v1/review/random');
        $oneRes->assertStatus(200)
            ->assertJsonPath('data.vocabulary.id', $vocab->id)
            ->assertJsonPath('data.stats.total_vocabularies', 1);
    }

    public function test_store_review_result_validates_and_persists(): void
    {
        $vocab = Vocabulary::factory()->create();

        // Invalid outcome
        $this->postJson("/api/v1/review/{$vocab->id}/result", [
            'result' => 'maybe',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['result']);

        // Valid outcome
        $res = $this->postJson("/api/v1/review/{$vocab->id}/result", [
            'result' => VocabularyReview::RESULT_KNOWN,
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.review.vocabulary_id', $vocab->id)
            ->assertJsonPath('data.review.result', VocabularyReview::RESULT_KNOWN)
            ->assertJsonPath('data.stats.known_count', 1);

        $this->assertDatabaseHas('vocabulary_reviews', [
            'vocabulary_id' => $vocab->id,
            'result' => VocabularyReview::RESULT_KNOWN,
        ]);
    }

    public function test_dashboard_returns_accurate_counts_and_weekly_summary(): void
    {
        $readingBook = Book::factory()->create(['status' => Book::STATUS_READING, 'total_pages' => 100]);
        $wantBook = Book::factory()->create(['status' => Book::STATUS_WANT_TO_READ, 'total_pages' => 100]);

        ReadingLog::create([
            'book_id' => $readingBook->id,
            'started_page' => 1,
            'ended_page' => 10,
            'reading_date' => now()->toDateString(),
        ]);

        $vocab = Vocabulary::factory()->create(['book_id' => $wantBook->id]);
        VocabularyReview::factory()->create([
            'vocabulary_id' => $vocab->id,
            'result' => VocabularyReview::RESULT_NEED_PRACTICE,
        ]);

        $res = $this->getJson('/api/v1/dashboard');

        $res->assertStatus(200)
            ->assertJsonPath('data.books.total', 2)
            ->assertJsonPath('data.books.by_status.reading', 1)
            ->assertJsonPath('data.books.by_status.want_to_read', 1)
            ->assertJsonPath('data.vocabularies.total', 1)
            ->assertJsonPath('data.reviews.total', 1)
            ->assertJsonPath('data.reviews.need_practice', 1)
            ->assertJsonPath('data.weekly_reading_summary.sessions_count', 1)
            ->assertJsonPath('data.weekly_reading_summary.total_pages_read', 10);
    }

    public function test_blade_pages_render_successfully(): void
    {
        $book = Book::factory()->create();

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('href="' . url('/books') . '"', false)
            ->assertSee('href="' . url('/vocabularies') . '"', false)
            ->assertDontSee('/api/v1/books"', false)
            ->assertDontSee('/api/v1/vocabularies"', false);

        $this->get('/books')->assertStatus(200);
        $this->get("/books/{$book->id}")->assertStatus(200);
        $this->get('/vocabularies')->assertStatus(200);
        $this->get('/review')->assertStatus(200);
    }
}
