<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctors', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                  ->unique()
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('department_id')
                  ->constrained('departments')
                  ->restrictOnDelete();

            $table->string('license_number', 100)->unique();

            $table->string('specialization', 150);

            $table->string('qualification', 255)->nullable();

            $table->unsignedInteger('experience_years')->nullable();

            $table->decimal('consultation_fee', 10, 2)->default(0);

            $table->text('bio')->nullable();

            $table->boolean('is_available')->default(true);

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};