<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('playstation_units', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name', 120);
            $table->string('console_type', 20)->index(); // PS3, PS4, PS5
            $table->string('service_mode', 20)->default('onsite'); // onsite, take_home, both
            $table->string('room_category', 30)->default('Reguler'); // Reguler, VIP, VVIP, Take Home
            $table->unsignedInteger('hourly_rate')->default(15000);
            $table->unsignedInteger('daily_rate')->default(150000);
            $table->unsignedTinyInteger('controllers_count')->default(2);
            $table->string('tv_spec', 150)->nullable();
            $table->string('status', 25)->default('available')->index(); // available, in_use, booked, maintenance
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('playstation_units');
    }
};
