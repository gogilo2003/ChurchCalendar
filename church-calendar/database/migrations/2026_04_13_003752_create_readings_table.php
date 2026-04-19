<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('readings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reading_set_id')->constrained('reading_sets')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('reading_type_id')->constrained('reading_types')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('passage_id')->constrained('passages')->onDelete('restrict')->onUpdate('cascade');
            $table->boolean('is_optional')->default(false);
            $table->integer('order_index')->default(0);
            $table->timestamps();

            $table->index('reading_set_id');
            $table->index('reading_type_id');
            $table->index('passage_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('readings');
    }
};
