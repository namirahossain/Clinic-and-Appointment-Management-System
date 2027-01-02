<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedback', function (Blueprint $table) {
            $table->id();

            $table->foreignId('patient_id')
                  ->constrained('patients')
                  ->restrictOnDelete();

            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->restrictOnDelete();

            $table->foreignId('appointment_id')
                  ->unique()
                  ->constrained('appointments')
                  ->restrictOnDelete();

            $table->unsignedTinyInteger('rating');

            $table->text('comments')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'rating']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedback');
    }
};