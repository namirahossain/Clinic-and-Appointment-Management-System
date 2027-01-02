<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();

            // Related consultation
            $table->foreignId('visit_id')
                  ->constrained()
                  ->restrictOnDelete();

            // Prescription information
            $table->text('notes')->nullable();

            $table->date('prescribed_date');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
    }
};