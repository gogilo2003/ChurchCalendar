<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->text('description')->nullable();
            $table->date('event_date');
            $table->foreignId('calendar_date_id')->nullable()->constrained('calendar_dates')->onDelete('set null')->onUpdate('cascade');
            $table->string('location', 150)->nullable();
            $table->boolean('is_all_day')->default(true);
            $table->timestamps();

            $table->index('event_date');
            $table->index('calendar_date_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};
