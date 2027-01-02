<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queue_tokens', function (Blueprint $table) {
            $table->id();

            // Related appointment and doctor
            $table->foreignId('appointment_id')
                  ->unique()
                  ->constrained()
                  ->restrictOnDelete();

            $table->foreignId('doctor_id')
                  ->constrained()
                  ->restrictOnDelete();

            // Queue information
            $table->date('queue_date');
            $table->unsignedInteger('token_number');

            $table->string('status', 30)->default('Waiting');

            // Queue timestamps
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamp('called_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();

            // Prevent duplicate token numbers for the same doctor on the same date
            $table->unique(['doctor_id', 'queue_date', 'token_number']);

            // Help retrieve a doctor's daily queue
            $table->index(['doctor_id', 'queue_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queue_tokens');
    }
};