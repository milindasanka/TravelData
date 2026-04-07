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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('business_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->string('agent_code');
            $table->decimal('amount', 10, 2)->unsigned();
            $table->date('payment_date');
            $table->time('payment_time');
            $table->enum('type', ['card', 'cash', 'wallet']);

            $table->string('slip_path'); // uploaded file
            $table->text('remarks')->nullable();

            $table->enum('status', ['pending', 'approved', 'declined'])->default('pending');
            $table->text('admin_note')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
