<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('genres', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->timestamps();
        });

        Schema::create('animes', function (Blueprint $table) {
            $table->id();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('slug')->unique();
            $table->string('type', 20);
            $table->text('synopsis');
            $table->string('poster_url', 2000)->nullable();
            $table->string('cover_url', 2000)->nullable();
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->string('status', 20)->default('ongoing');
            $table->decimal('rating', 3, 1)->default(0);
            $table->string('studio')->nullable();
            $table->string('duration', 40)->nullable();
            $table->string('age_rating', 20)->nullable();
            $table->string('trailer_url', 2000)->nullable();
            $table->text('admin_note')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedBigInteger('views')->default(0);
            $table->timestamps();

            $table->index(['type', 'is_published']);
            $table->index('is_featured');
        });

        Schema::create('anime_genre', function (Blueprint $table) {
            $table->foreignId('anime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->primary(['anime_id', 'genre_id']);
        });

        Schema::create('seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->string('title')->nullable();
            $table->timestamps();

            $table->unique(['anime_id', 'number']);
        });

        Schema::create('episodes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anime_id')->constrained()->cascadeOnDelete();
            $table->foreignId('season_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->string('title');
            $table->text('synopsis')->nullable();
            $table->string('thumbnail_url', 2000)->nullable();
            $table->string('duration', 40)->nullable();
            $table->date('released_on')->nullable();
            $table->timestamps();

            $table->unique(['season_id', 'number']);
            $table->index(['anime_id', 'number']);
        });

        Schema::create('video_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('episode_id')->constrained()->cascadeOnDelete();
            $table->string('purpose', 20);
            $table->string('player', 20)->default('embed');
            $table->string('server_name');
            $table->string('quality', 30)->nullable();
            $table->text('url');
            $table->string('size_label', 40)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['episode_id', 'purpose']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_links');
        Schema::dropIfExists('episodes');
        Schema::dropIfExists('seasons');
        Schema::dropIfExists('anime_genre');
        Schema::dropIfExists('animes');
        Schema::dropIfExists('genres');
    }
};
