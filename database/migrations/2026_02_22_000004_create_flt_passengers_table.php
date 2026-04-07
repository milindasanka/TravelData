<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('flt_passengers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pnr_id')->constrained('flt_pnr_records')->cascadeOnDelete();
            $table->enum('type', ['ADT', 'CHD', 'INF'])->default('ADT');
            $table->string('title', 10)->nullable();
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->date('date_of_birth')->nullable();
            $table->string('nationality', 3)->nullable();
            $table->string('passport_number', 50)->nullable();
            $table->date('passport_expiry')->nullable();
            $table->string('passport_country', 3)->nullable();
            $table->string('email', 200)->nullable();
            $table->string('phone', 30)->nullable();
            $table->string('gender', 1)->nullable();
            $table->string('frequent_flyer_number', 50)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('flt_passengers');
    }
};
