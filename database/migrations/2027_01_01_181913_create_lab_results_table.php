<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_results', function (Blueprint $table) {
            $table->id();

            // Related laboratory order
            $table->foreignId('lab_order_id')
                  ->unique()
                  ->constrained()
                  ->cascadeOnDelete();

            // Result information
            $table->text('result_value');
            $table->text('normal_range')->nullable();
            $table->text('remarks')->nullable();

            // Laboratory staff information
            $table->foreignId('entered_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamp('result_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_results');
    }
};