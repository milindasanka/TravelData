<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flt_flight_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('search_id')->constrained('flt_flight_searches')->cascadeOnDelete();
            $table->string('recommendation_id', 50)->nullable();
            $table->string('airline_code', 10)->nullable();
            $table->string('airline_name', 100)->nullable();
            $table->string('flight_number', 20)->nullable();
            $table->string('departure_airport', 3)->nullable();
            $table->string('arrival_airport', 3)->nullable();
            $table->dateTime('departure_time')->nullable();
            $table->dateTime('arrival_time')->nullable();
            $table->string('duration', 20)->nullable();
            $table->unsignedTinyInteger('stops')->default(0);
            $table->string('cabin_class', 20)->nullable();
            $table->string('fare_basis', 50)->nullable();
            $table->decimal('total_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('LKR');
            $table->decimal('tax_amount', 12, 2)->nullable();
            $table->text('baggage_info')->nullable();
            $table->string('booking_class', 10)->nullable();
            $table->json('raw_segment_data')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flt_flight_offers');
    }
};
