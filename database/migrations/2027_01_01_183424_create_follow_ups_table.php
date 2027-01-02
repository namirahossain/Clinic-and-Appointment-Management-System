<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('follow_ups', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->restrictOnDelete();

            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->restrictOnDelete();

            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained('appointments')
                  ->nullOnDelete();

            $table->foreignId('visit_id')
                  ->nullable()
                  ->constrained('visits')
                  ->nullOnDelete();

            $table->date('follow_up_date');

            $table->time('follow_up_time')->nullable();

            $table->text('reason')->nullable();

            $table->text('instructions')->nullable();

            $table->string('status', 30)->default('Scheduled');

            $table->timestamps();

            $table->index(['patient_id', 'follow_up_date']);

            $table->index(['doctor_id', 'follow_up_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('follow_ups');
    }
};