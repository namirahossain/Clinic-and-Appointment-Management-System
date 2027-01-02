<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('invoice_id')
                  ->constrained('invoices')
                  ->restrictOnDelete();

            $table->string('payment_number', 50)->unique();

            $table->decimal('amount', 10, 2);

            $table->string('payment_method', 30);

            $table->string('transaction_reference', 100)->nullable();

            $table->date('payment_date');

            $table->string('status', 30)->default('Completed');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['invoice_id', 'payment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};