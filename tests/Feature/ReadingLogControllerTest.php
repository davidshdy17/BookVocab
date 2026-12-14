<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\ReadingLog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReadingLogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_record_reading_session_and_compute_inclusive_pages(): void
    {
        $book = Book::factory()->create([
            'total_pages' => 100,
            'status' => Book::STATUS_WANT_TO_READ,
        ]);

        // Inclusive: 20..35 = 16 pages
        $response = $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 20,
            'ended_page' => 35,
            'reading_date' => '2026-12-12',
            'notes' => 'Chapter 2',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('data.reading_log.pages_read', 16)
            ->assertJsonPath('data.book.status', Book::STATUS_READING)
            ->assertJsonPath('data.book.highest_page_reached', 35)
            ->assertJsonPath('data.book.total_pages_read', 16)
            ->assertJsonPath('data.book.completion_progress', 35);
    }

    public function test_one_page_session_and_overlapping_sessions_progress_rules(): void
    {
        $book = Book::factory()->create(['total_pages' => 50, 'status' => Book::STATUS_READING]);

        // First page only: 1..1 => 1 page read
        $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 1,
            'ended_page' => 1,
            'reading_date' => '2026-12-10',
        ])->assertStatus(201)
            ->assertJsonPath('data.reading_log.pages_read', 1);

        // Session 1..40 => 40 pages read
        $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 1,
            'ended_page' => 40,
            'reading_date' => '2026-12-11',
        ])->assertStatus(201);

        // Overlapping re-read 10..30 => 21 pages read, highest remains 40 (80% progress, not >100%)
        $res = $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 10,
            'ended_page' => 30,
            'reading_date' => '2026-12-12',
        ]);

        $res->assertStatus(201)
            ->assertJsonPath('data.book.highest_page_reached', 40)
            ->assertJsonPath('data.book.completion_progress', 80)
            ->assertJsonPath('data.book.total_pages_read', 62);
    }

    public function test_boundary_validation_rejects_invalid_page_ranges(): void
    {
        $book = Book::factory()->create(['total_pages' => 100]);

        // started_page < 1
        $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 0,
            'ended_page' => 10,
            'reading_date' => '2026-12-12',
        ])->assertStatus(422)->assertJsonValidationErrors(['started_page']);

        // ended_page < started_page
        $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 20,
            'ended_page' => 10,
            'reading_date' => '2026-12-12',
        ])->assertStatus(422)->assertJsonValidationErrors(['ended_page']);

        // ended_page > total_pages
        $this->postJson("/api/v1/books/{$book->id}/reading-logs", [
            'started_page' => 90,
            'ended_page' => 101,
            'reading_date' => '2026-12-12',
        ])->assertStatus(422)->assertJsonValidationErrors(['ended_page']);
    }

    public function test_deleting_reading_log_updates_completed_book_status_if_below_total_pages(): void
    {
        $book = Book::factory()->create(['total_pages' => 50, 'status' => Book::STATUS_COMPLETED]);
        $log = ReadingLog::create([
            'book_id' => $book->id,
            'started_page' => 1,
            'ended_page' => 50,
            'reading_date' => '2026-12-12',
        ]);

        $this->deleteJson("/api/v1/reading-logs/{$log->id}")
            ->assertStatus(200);

        $this->assertDatabaseHas('books', [
            'id' => $book->id,
            'status' => Book::STATUS_READING,
        ]);
    }
}
