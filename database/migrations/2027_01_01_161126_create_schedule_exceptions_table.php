<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('schedule_exceptions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->restrictOnDelete();

            $table->date('exception_date');

            $table->time('start_time')->nullable();

            $table->time('end_time')->nullable();

            $table->string('exception_type', 30);

            $table->text('reason')->nullable();

            $table->timestamps();

            $table->index(['doctor_id', 'exception_date']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('schedule_exceptions');
    }
};