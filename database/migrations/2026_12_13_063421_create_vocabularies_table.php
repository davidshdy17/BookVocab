<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vocabularies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('word')->index();
            $table->string('normalized_word')->index();
            $table->string('meaning');
            $table->text('definition');
            $table->text('example_sentence')->nullable();
            $table->string('part_of_speech', 64)->nullable();
            $table->timestamps();

            $table->unique(['book_id', 'normalized_word']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};
