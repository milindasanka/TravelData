<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flt_pnr_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('offer_id')->nullable()->constrained('flt_flight_offers')->nullOnDelete();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('pnr_locator', 10)->nullable()->index();
            $table->string('amadeus_session_id', 255)->nullable();
            $table->enum('status', ['draft', 'confirmed', 'ticketed', 'cancelled'])->default('draft');
            $table->decimal('total_price', 12, 2)->nullable();
            $table->string('currency', 3)->default('LKR');
            $table->string('fare_basis', 100)->nullable();
            $table->dateTime('ticket_time_limit')->nullable();
            $table->longText('raw_pnr_response')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flt_pnr_records');
    }
};
