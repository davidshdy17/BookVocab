<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\Vocabulary;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VocabularyControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_search_filter_update_and_delete_vocabulary(): void
    {
        $book1 = Book::factory()->create(['title' => 'Book One']);
        $book2 = Book::factory()->create(['title' => 'Book Two']);

        $createRes = $this->postJson('/api/v1/vocabularies', [
            'book_id' => $book1->id,
            'word' => '  Ephemeral  ',
            'meaning' => 'Sementara',
            'definition' => 'Lasting for a very short time.',
            'example_sentence' => 'Fame is ephemeral.',
            'part_of_speech' => 'adjective',
        ]);

        $createRes->assertStatus(201)
            ->assertJsonPath('data.word', 'Ephemeral')
            ->assertJsonPath('data.normalized_word', 'ephemeral')
            ->assertJsonPath('data.book.id', $book1->id);

        $vocabId = $createRes->json('data.id');

        Vocabulary::factory()->create([
            'book_id' => $book2->id,
            'word' => 'Resilient',
        ]);

        // Search + book filter
        $this->getJson("/api/v1/vocabularies?search=ephem&book_id={$book1->id}")
            ->assertStatus(200)
            ->assertJsonCount(1, 'data.items')
            ->assertJsonPath('data.items.0.id', $vocabId);

        // Update
        $this->putJson("/api/v1/vocabularies/{$vocabId}", [
            'meaning' => 'Berumur pendek',
        ])->assertStatus(200)
            ->assertJsonPath('data.meaning', 'Berumur pendek');

        // Delete
        $this->deleteJson("/api/v1/vocabularies/{$vocabId}")
            ->assertStatus(200);

        $this->assertDatabaseMissing('vocabularies', ['id' => $vocabId]);
    }

    public function test_prevents_duplicate_normalized_word_in_same_book_but_allows_different_book(): void
    {
        $book1 = Book::factory()->create();
        $book2 = Book::factory()->create();

        $this->postJson('/api/v1/vocabularies', [
            'book_id' => $book1->id,
            'word' => 'Pragmatic',
            'meaning' => 'Praktis',
            'definition' => 'Dealing with things sensibly and realistically.',
        ])->assertStatus(201);

        // Duplicate in same book (different casing/whitespace)
        $this->postJson('/api/v1/vocabularies', [
            'book_id' => $book1->id,
            'word' => '  pragmatic ',
            'meaning' => 'Praktis',
            'definition' => 'Duplicate test.',
        ])->assertStatus(422)
            ->assertJsonValidationErrors(['word']);

        // Same word in different book is allowed
        $this->postJson('/api/v1/vocabularies', [
            'book_id' => $book2->id,
            'word' => 'Pragmatic',
            'meaning' => 'Praktis',
            'definition' => 'Allowed in another book.',
        ])->assertStatus(201);
    }
}
