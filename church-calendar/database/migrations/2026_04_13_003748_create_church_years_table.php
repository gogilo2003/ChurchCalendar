<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('church_years', function (Blueprint $table) {
            $table->id();
            $table->string('name', 20);
            $table->date('start_date');
            $table->date('end_date');
            $table->foreignId('cycle_id')->constrained('liturgical_cycles')->onDelete('restrict')->onUpdate('cascade');
            $table->timestamps();

            $table->index('cycle_id');
            $table->index('start_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('church_years');
    }
};
