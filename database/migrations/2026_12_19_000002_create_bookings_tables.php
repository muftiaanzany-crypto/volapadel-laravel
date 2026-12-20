<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('booking_code', 32)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('court_id')->constrained('courts')->cascadeOnDelete();
            $table->foreignId('coach_id')->nullable()->constrained('coaches')->nullOnDelete();

            $table->string('player_name', 120);
            $table->string('player_phone', 30);
            $table->string('player_email', 120);

            $table->date('booking_date');
            $table->unsignedTinyInteger('start_hour'); // 6..21
            $table->unsignedTinyInteger('duration_hours')->default(1); // 1..4
            $table->unsignedTinyInteger('end_hour'); // 7..22
            $table->boolean('is_peak_rate')->default(false);

            $table->unsignedInteger('court_subtotal');
            $table->unsignedInteger('equipment_subtotal')->default(0);
            $table->unsignedInteger('coach_subtotal')->default(0);
            $table->string('promo_code', 30)->nullable();
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('total_price');

            $table->string('payment_method', 40)->default('QRIS'); // QRIS | Transfer Bank | Bayar di Lokasi
            $table->string('status', 20)->default('pending'); // pending | confirmed | playing | completed | cancelled
            $table->timestamp('checked_in_at')->nullable();

            $table->boolean('is_open_match')->default(false);
            $table->string('match_level', 30)->nullable(); // Beginner | Intermediate | Advanced | Pro
            $table->unsignedTinyInteger('max_players')->default(4);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['court_id', 'booking_date', 'status']);
        });

        Schema::create('booking_equipments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('equipment_id')->constrained('equipments')->cascadeOnDelete();
            $table->unsignedTinyInteger('quantity');
            $table->unsignedInteger('unit_price');
            $table->unsignedInteger('subtotal');
            $table->timestamps();
        });

        Schema::create('open_match_players', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('player_name', 120);
            $table->string('player_phone', 30)->nullable();
            $table->string('skill_level', 30)->default('Intermediate');
            $table->boolean('is_host')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('open_match_players');
        Schema::dropIfExists('booking_equipments');
        Schema::dropIfExists('bookings');
    }
};
