<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('airports', function (Blueprint $table) {
            $table->id();
            $table->string('iata_code', 10)->unique();
            $table->string('name');
            $table->string('iata_code_name');
            // Merged from add_is_main_to_airports_table migration
            $table->integer('is_main_airport')->nullable();
            $table->string('city')->nullable();
            $table->string('continent')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('airports');
    }
};
