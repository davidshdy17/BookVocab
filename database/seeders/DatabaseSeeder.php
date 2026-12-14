<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\ReadingLog;
use App\Models\Vocabulary;
use App\Models\VocabularyReview;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $pragmatic = Book::create([
            'title' => 'The Pragmatic Programmer',
            'author' => 'David Thomas & Andrew Hunt',
            'description' => 'Classic software craftsmanship guide covering practical engineering habits.',
            'total_pages' => 352,
            'status' => Book::STATUS_READING,
        ]);

        ReadingLog::create([
            'book_id' => $pragmatic->id,
            'started_page' => 1,
            'ended_page' => 45,
            'reading_date' => now()->subDays(3)->toDateString(),
            'notes' => 'Introduction and orthogonality principles.',
        ]);

        ReadingLog::create([
            'book_id' => $pragmatic->id,
            'started_page' => 46,
            'ended_page' => 92,
            'reading_date' => now()->subDay()->toDateString(),
            'notes' => 'Reversibility and tracer bullets.',
        ]);

        $vocab1 = Vocabulary::create([
            'book_id' => $pragmatic->id,
            'word' => 'Orthogonality',
            'meaning' => 'Keterpisahan / tidak saling bergantung',
            'definition' => 'A property of a system where changing one component does not affect unrelated components.',
            'example_sentence' => 'Eliminate effects between unrelated things to preserve orthogonality.',
            'part_of_speech' => 'noun',
        ]);

        $vocab2 = Vocabulary::create([
            'book_id' => $pragmatic->id,
            'word' => 'Ubiquitous',
            'meaning' => 'Ada di mana-mana',
            'definition' => 'Present, appearing, or found everywhere.',
            'example_sentence' => 'Plain text has become a ubiquitous format for configuration.',
            'part_of_speech' => 'adjective',
        ]);

        VocabularyReview::create([
            'vocabulary_id' => $vocab1->id,
            'result' => VocabularyReview::RESULT_KNOWN,
            'reviewed_at' => now()->subDay(),
        ]);

        VocabularyReview::create([
            'vocabulary_id' => $vocab2->id,
            'result' => VocabularyReview::RESULT_NEED_PRACTICE,
            'reviewed_at' => now()->subHours(6),
        ]);

        $atomic = Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'description' => 'An easy and proven way to build good habits and break bad ones.',
            'total_pages' => 320,
            'status' => Book::STATUS_COMPLETED,
        ]);

        ReadingLog::create([
            'book_id' => $atomic->id,
            'started_page' => 1,
            'ended_page' => 320,
            'reading_date' => now()->subDays(5)->toDateString(),
            'notes' => 'Finished the whole book.',
        ]);

        Vocabulary::create([
            'book_id' => $atomic->id,
            'word' => 'Trajectory',
            'meaning' => 'Lintasan / arah perkembangan',
            'definition' => 'The path followed by a projectile or a line of development over time.',
            'example_sentence' => 'Your outcomes are a lagging measure of your habits and trajectory.',
            'part_of_speech' => 'noun',
        ]);

        Book::create([
            'title' => 'Designing Data-Intensive Applications',
            'author' => 'Martin Kleppmann',
            'description' => 'The big ideas behind reliable, scalable, and maintainable systems.',
            'total_pages' => 616,
            'status' => Book::STATUS_WANT_TO_READ,
        ]);
    }
}
