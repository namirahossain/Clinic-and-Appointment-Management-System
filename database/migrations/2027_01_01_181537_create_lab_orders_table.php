<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();

            // Related consultation
            $table->foreignId('visit_id')
                  ->constrained()
                  ->restrictOnDelete();

            // Laboratory test information
            $table->string('test_name', 150);
            $table->text('instructions')->nullable();

            // Order information
            $table->string('status', 30)->default('Pending');
            $table->timestamp('ordered_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_orders');
    }
};