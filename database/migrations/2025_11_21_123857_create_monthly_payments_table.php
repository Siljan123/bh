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
        Schema::create('monthly_payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->year('payment_year');
            $table->tinyInteger('payment_month'); // 1-12
            $table->date('paid_date')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['Pending', 'Paid', 'Overdue', 'Cancelled'])->default('Pending');
            $table->string('payment_method')->nullable(); // Cash, GCash, Bank Transfer, etc.
            $table->string('reference_number')->nullable();
            $table->text('notes')->nullable();

            // Unique constraint to prevent duplicate monthly payments
            $table->unique(['booking_id', 'payment_year', 'payment_month']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('monthly_payments');
    }
};
