<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();

            // Ownership
            $table->foreignId('business_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Airline relationship
            $table->foreignId('airline_id')->nullable()->constrained('air_lines')->nullOnDelete();

            // Identifiers
            $table->string('pnr')->unique();
            $table->string('module')->default('Flight');

            // Flight info
            $table->string('flight_code')->nullable();
            $table->string('flight_number')->nullable();
            $table->string('airline_code')->nullable();

            // Route
            $table->string('departure_airport')->nullable();
            $table->string('arrival_airport')->nullable();
            $table->string('departure_city')->nullable();
            $table->string('arrival_city')->nullable();
            $table->timestamp('departure_at')->nullable();
            $table->timestamp('arrival_at')->nullable();

            // Primary contact (for booking reference - actual passengers stored in passengers table)
            $table->string('primary_passenger_name')->nullable();
            $table->string('primary_email')->nullable();
            $table->string('primary_phone')->nullable();

            // Status
            $table->string('booking_status')->default('pending');
            $table->string('payment_status')->default('unpaid');

            // Money
            $table->decimal('cost', 12, 2)->default(0);
            $table->decimal('total_amount', 12, 2)->default(0);
            $table->string('currency')->default('LKR');

            // Fare details (merged from add_new_columns_bookings_table)
            $table->string('fare_type')->nullable();
            $table->decimal('fare_price', 10, 2)->nullable();
            $table->json('fare_rules')->nullable();
            $table->json('baggage_details')->nullable();

            // Additional fields from PNR response
            $table->string('option_code')->nullable();
            $table->boolean('manually_generated')->default(false);
            $table->text('notes')->nullable();

            // Indexes for better query performance
            $table->index(['business_id', 'booking_status']);
            $table->index(['business_id', 'payment_status']);
            $table->index(['business_id', 'user_id']);
            $table->index('pnr');
            $table->index('airline_id');
            $table->index('departure_at');
            $table->index('created_at');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
