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
            $table->unsignedBigInteger('rawg_id')->nullable()->unique();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('color', 20)->default('#007AFF');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('platforms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('rawg_id')->nullable()->unique();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->string('manufacturer', 100)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('platforms');
        Schema::dropIfExists('genres');
    }
};
