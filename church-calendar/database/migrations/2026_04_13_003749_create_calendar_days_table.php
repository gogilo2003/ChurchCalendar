<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_days', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('season_id')->constrained('seasons')->onDelete('restrict')->onUpdate('cascade');
            $table->foreignId('cycle_id')->nullable()->constrained('liturgical_cycles')->onDelete('set null')->onUpdate('cascade');
            $table->integer('week_number')->nullable();
            $table->tinyInteger('weekday')->nullable();
            $table->string('relative_to', 50)->nullable();
            $table->integer('offset_days')->nullable();
            $table->boolean('is_fixed_date')->default(false);
            $table->tinyInteger('fixed_month')->nullable();
            $table->tinyInteger('fixed_day')->nullable();
            $table->integer('precedence_rank')->default(0);
            $table->boolean('is_major_feast')->default(false);
            $table->boolean('is_observable')->default(true);
            $table->timestamps();

            $table->index('season_id');
            $table->index('cycle_id');
            $table->index('is_fixed_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_days');
    }
};
