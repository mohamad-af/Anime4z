<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('watch_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('episode_id')->constrained()->cascadeOnDelete();
            $table->date('watched_on');
            $table->timestamps();

            $table->index('watched_on');
            $table->index(['anime_id', 'watched_on']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('watch_events');
    }
};
