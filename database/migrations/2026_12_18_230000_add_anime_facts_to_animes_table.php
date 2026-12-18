<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('animes', function (Blueprint $table) {
            $table->string('air_season', 40)->nullable()->after('release_year');
            $table->string('source', 80)->nullable()->after('studio');
            $table->string('country', 80)->nullable()->after('source');
            $table->unsignedInteger('total_episodes')->nullable()->after('duration');
        });
    }

    public function down(): void
    {
        Schema::table('animes', function (Blueprint $table) {
            $table->dropColumn(['air_season', 'source', 'country', 'total_episodes']);
        });
    }
};
