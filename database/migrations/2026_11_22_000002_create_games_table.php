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
            $table->string('title', 150);
            $table->string('slug', 160)->unique();
            $table->string('platform', 20)->default('PS5')->index(); // PS3, PS4, PS5, PS4/PS5
            $table->string('genre', 80);
            $table->string('publisher', 100)->nullable();
            $table->unsignedSmallInteger('release_year')->nullable();
            $table->unsignedSmallInteger('stock_total')->default(1);
            $table->unsignedSmallInteger('stock_available')->default(1);
            $table->boolean('is_featured')->default(false);
            $table->string('cover_url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
