<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rawg_id')->nullable()->unique();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('summary', 320)->nullable();
            $table->longText('description')->nullable();
            $table->string('cover_image', 500)->nullable();
            $table->date('release_date')->nullable();
            $table->unsignedTinyInteger('metacritic')->nullable();
            $table->decimal('rating', 3, 2)->default(0);
            $table->unsignedSmallInteger('playtime')->default(0);
            $table->string('developer', 150)->nullable();
            $table->string('publisher', 150)->nullable();
            $table->string('esrb_rating', 60)->nullable();
            $table->string('website_url', 300)->nullable();
            $table->json('screenshots')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_published')->default(true);
            $table->string('source', 20)->default('local');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['is_published', 'is_featured']);
            $table->index('release_date');
        });

        Schema::create('game_genre', function (Blueprint $table) {
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('genre_id')->constrained()->cascadeOnDelete();
            $table->primary(['game_id', 'genre_id']);
        });

        Schema::create('game_platform', function (Blueprint $table) {
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('platform_id')->constrained()->cascadeOnDelete();
            $table->primary(['game_id', 'platform_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_platform');
        Schema::dropIfExists('game_genre');
        Schema::dropIfExists('games');
    }
};
