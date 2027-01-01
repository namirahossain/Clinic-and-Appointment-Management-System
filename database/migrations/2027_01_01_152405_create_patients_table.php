<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->string('patient_number', 30)->unique();

            $table->date('date_of_birth');

            $table->string('gender', 20);

            $table->string('blood_group', 5)->nullable();

            $table->text('address')->nullable();

            $table->string('emergency_contact_name', 100)->nullable();

            $table->string('emergency_contact_phone', 20)->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};