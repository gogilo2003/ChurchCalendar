<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reading_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_day_id')->constrained('calendar_days')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('cycle_id')->constrained('liturgical_cycles')->onDelete('cascade')->onUpdate('cascade');
            $table->string('name', 50);
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index('calendar_day_id');
            $table->index('cycle_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reading_sets');
    }
};
