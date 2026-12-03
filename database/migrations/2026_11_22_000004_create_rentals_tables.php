<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rentals', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name', 120);
            $table->string('customer_phone', 30)->nullable();
            $table->string('customer_nik', 32)->nullable();
            $table->string('collateral_type', 40)->default('None'); // None, KTP, SIM, Kartu Pelajar, Deposit
            $table->string('collateral_proof_path')->nullable();
            $table->foreignId('playstation_unit_id')->constrained('playstation_units')->cascadeOnDelete();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('rental_type', 35)->index(); // onsite_package, onsite_open, online_booking_onsite, take_home
            $table->dateTime('start_time')->index();
            $table->dateTime('end_time')->nullable()->index();
            $table->dateTime('actual_end_time')->nullable();
            $table->unsignedSmallInteger('duration_hours')->nullable();
            $table->unsignedSmallInteger('duration_days')->nullable();
            $table->unsignedTinyInteger('extra_controllers')->default(0);
            $table->unsignedInteger('base_amount')->default(0);
            $table->unsignedInteger('fnb_amount')->default(0);
            $table->unsignedInteger('extra_amount')->default(0);
            $table->unsignedInteger('late_fee')->default(0);
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('total_amount')->default(0);
            $table->string('payment_method', 30)->default('cash'); // cash, qris, transfer
            $table->string('payment_status', 30)->default('unpaid'); // unpaid, waiting_verification, paid, refunded
            $table->string('payment_proof_path')->nullable();
            $table->string('status', 30)->default('active')->index(); // pending_approval, booked, active, completed, overdue, cancelled
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('rental_fnb_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('fnb_item_id')->constrained('fnb_items')->cascadeOnDelete();
            $table->unsignedSmallInteger('qty')->default(1);
            $table->unsignedInteger('price')->default(0);
            $table->unsignedInteger('subtotal')->default(0);
            $table->timestamps();
        });

        Schema::create('rental_games', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('game_id')->constrained('games')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_games');
        Schema::dropIfExists('rental_fnb_items');
        Schema::dropIfExists('rentals');
    }
};
