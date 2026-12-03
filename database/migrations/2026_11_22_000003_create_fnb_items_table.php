<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fnb_items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 40)->default('Makanan')->index(); // Makanan, Minuman, Snack, Paket
            $table->unsignedInteger('price')->default(10000);
            $table->unsignedInteger('stock')->default(0);
            $table->boolean('is_available')->default(true);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fnb_items');
    }
};
