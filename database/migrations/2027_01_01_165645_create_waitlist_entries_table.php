<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('waitlist_entries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->foreignId('doctor_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->date('requested_date');

            $table->time('preferred_start_time')->nullable();
            $table->time('preferred_end_time')->nullable();

            $table->text('reason')->nullable();

            $table->string('status', 30)->default('Waiting');

            $table->foreignId('promoted_appointment_id')
                  ->nullable()
                  ->unique()
                  ->constrained('appointments')
                  ->nullOnDelete();

            $table->timestamp('promoted_at')->nullable();
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'requested_date', 'status']);
            $table->index(['patient_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('waitlist_entries');
    }
};