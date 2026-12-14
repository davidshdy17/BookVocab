<?php

namespace Tests\Feature;

use App\Models\Book;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_dapat_mengambil_daftar_buku(): void
    {
        Book::factory()->count(15)->create();

        $response = $this->getJson('/api/books');

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Books retrieved succesfully',
                 ])
                 ->assertJsonCount(10, 'data.data');
    }

    public function test_store_berhasil_menyimpan_buku_baru(): void
    {
        $payload = [
            'title'       => 'Clean Code',
            'author'      => 'Robert C. Martin',
            'description' => 'Buku panduan menulis kode yang bersih.',
            'total_pages' => 464,
            'cover_url'   => 'https://example.com/clean-code.jpg',
            'status'      => 'progress',
        ];

        $response = $this->postJson('/api/books', $payload);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Event created successfully',
                 ]);

        $this->assertDatabaseHas('books', [
            'title'  => 'Clean Code',
            'status' => 'progress',
        ]);
    }

    public function test_store_gagal_jika_validasi_salah(): void
    {
        $response = $this->postJson('/api/books', [
            'title'       => '',
            'total_pages' => 0,
            'cover_url'   => 'invalid-url',
            'status'      => 'invalid-status',
        ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['title', 'author', 'total_pages', 'cover_url', 'status']);
    }
}
