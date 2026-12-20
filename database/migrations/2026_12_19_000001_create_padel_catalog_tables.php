<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name', 120);
            $table->string('court_type', 50); // Indoor Panoramic | Indoor Classic | Outdoor Roofed | Championship
            $table->string('surface', 80); // Mondo Supercourt WPT, Blue Pro Turf, etc.
            $table->unsignedInteger('base_price'); // Tarif dasar per jam (Off-Peak)
            $table->unsignedInteger('peak_surcharge')->default(50000); // Tambahan per jam (Prime 16:00-22:00 / Weekend)
            $table->string('status', 20)->default('active'); // active | maintenance
            $table->string('facilities')->nullable(); // Comma-separated facilities
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('equipments', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('category', 40); // Raket | Bola | Aksesori
            $table->unsignedInteger('rental_price');
            $table->unsignedInteger('stock')->default(10);
            $table->boolean('is_active')->default(true);
            $table->string('description')->nullable();
            $table->timestamps();
        });

        Schema::create('coaches', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('certification', 100);
            $table->string('specialty', 120);
            $table->unsignedInteger('hourly_fee');
            $table->decimal('rating', 2, 1)->default(4.9);
            $table->boolean('is_available')->default(true);
            $table->string('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('promo_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('label', 120);
            $table->string('discount_type', 20); // percent | fixed
            $table->unsignedInteger('discount_value');
            $table->unsignedInteger('min_subtotal')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promo_codes');
        Schema::dropIfExists('coaches');
        Schema::dropIfExists('equipments');
        Schema::dropIfExists('courts');
    }
};
