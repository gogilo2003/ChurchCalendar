<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_dates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('calendar_day_id')->constrained('calendar_days')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('church_year_id')->constrained('church_years')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('cycle_id')->constrained('liturgical_cycles')->onDelete('restrict')->onUpdate('cascade');
            $table->date('date');
            $table->timestamps();

            $table->unique(['date', 'church_year_id']);
            $table->index('calendar_day_id');
            $table->index('cycle_id');
            $table->index('date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_dates');
    }
};
