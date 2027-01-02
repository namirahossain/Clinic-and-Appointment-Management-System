<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visits', function (Blueprint $table) {
            $table->id();

            // Related appointment
            $table->foreignId('appointment_id')
                  ->unique()
                  ->constrained()
                  ->restrictOnDelete();

            // Consultation information
            $table->text('symptoms')->nullable();
            $table->text('diagnosis')->nullable();
            $table->text('doctor_notes')->nullable();
            $table->text('treatment_plan')->nullable();

            // Visit status
            $table->string('status', 30)->default('In Progress');

            // Consultation timestamps
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visits');
    }
};