<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flt_pnr_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pnr_id')->constrained('flt_pnr_records')->cascadeOnDelete();
            $table->unsignedSmallInteger('segment_number')->default(1);
            $table->string('airline_code', 10)->nullable();
            $table->string('flight_number', 20)->nullable();
            $table->string('departure_airport', 3)->nullable();
            $table->string('arrival_airport', 3)->nullable();
            $table->dateTime('departure_datetime')->nullable();
            $table->dateTime('arrival_datetime')->nullable();
            $table->string('booking_class', 10)->nullable();
            $table->string('status', 10)->default('HK');
            $table->string('equipment_type', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flt_pnr_segments');
    }
};
