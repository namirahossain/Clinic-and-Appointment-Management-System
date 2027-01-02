<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();

            // Patient and doctor
            $table->foreignId('patient_id')
                  ->constrained()
                  ->restrictOnDelete();

            $table->foreignId('doctor_id')
                  ->constrained()
                  ->restrictOnDelete();

            // Selected time slot (nullable for walk-in appointments)
            $table->foreignId('slot_id')
                  ->nullable()
                  ->constrained()
                  ->nullOnDelete();

            // Appointment information
            $table->string('appointment_number', 30)->unique();

            $table->date('appointment_date');
            $table->time('appointment_time');

            $table->string('booking_type', 30)->default('Online');

            $table->string('status', 30)->default('Confirmed');

            $table->text('reason')->nullable();

            // Cancellation information
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();

            // User who created the appointment
            $table->foreignId('booked_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            // Indexes for faster appointment searches
            $table->index(['doctor_id', 'appointment_date', 'status']);
            $table->index(['patient_id', 'appointment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};