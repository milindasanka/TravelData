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
        Schema::create('frequent_flyers', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('passenger_id')->constrained()->cascadeOnDelete();
            // $table->foreignId('airline_id')->constrained();

            $table->integer('passenger_id');
            $table->integer('airline_id');

            $table->string('flyer_number');
            $table->unique(['passenger_id', 'airline_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('frequent_flyers');
    }
};
