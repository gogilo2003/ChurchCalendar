<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('calendar_day_tags', function (Blueprint $table) {
            $table->unsignedBigInteger('calendar_day_id');
            $table->unsignedBigInteger('tag_id');

            $table->primary(['calendar_day_id', 'tag_id']);

            $table->foreign('calendar_day_id')
                ->references('id')
                ->on('calendar_days')
                ->onDelete('cascade')
                ->onUpdate('cascade');

            $table->foreign('tag_id')
                ->references('id')
                ->on('tags')
                ->onDelete('cascade')
                ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendar_day_tags');
    }
};
