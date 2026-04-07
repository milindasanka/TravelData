<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flt_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pnr_id')->constrained('flt_pnr_records')->cascadeOnDelete();
            $table->foreignId('passenger_id')->constrained('flt_passengers')->cascadeOnDelete();
            $table->string('ticket_number', 50)->nullable();
            $table->enum('status', ['issued', 'void', 'refunded', 'exchanged'])->default('issued');
            $table->dateTime('issued_at')->nullable();
            $table->longText('raw_response')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flt_tickets');
    }
};
