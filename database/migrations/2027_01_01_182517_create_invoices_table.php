<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();

            // Related patient and appointment
            $table->foreignId('patient_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // Invoice information
            $table->string('invoice_number', 50)->unique();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();

            // Amount information
            $table->decimal('subtotal', 10, 2)->default(0);
            $table->decimal('discount', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2)->default(0);
            $table->decimal('paid_amount', 10, 2)->default(0);
            $table->decimal('due_amount', 10, 2)->default(0);

            // Invoice status
            $table->string('status', 30)->default('Unpaid');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['patient_id', 'invoice_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};