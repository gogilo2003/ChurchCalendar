<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained('books')->onDelete('restrict')->onUpdate('cascade');
            $table->integer('chapter_start');
            $table->integer('verse_start');
            $table->integer('chapter_end')->nullable();
            $table->integer('verse_end')->nullable();
            $table->string('display_text', 100);
            $table->timestamps();

            $table->index('book_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('passages');
    }
};
