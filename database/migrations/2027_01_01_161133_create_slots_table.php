<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('slots', function (Blueprint $table) {

            $table->id();

            $table->foreignId('doctor_id')
                  ->constrained('doctors')
                  ->restrictOnDelete();

            $table->foreignId('schedule_id')
                  ->constrained('doctor_schedules')
                  ->restrictOnDelete();

            $table->date('slot_date');

            $table->time('start_time');

            $table->time('end_time');

            $table->string('status', 30)->default('Available');

            $table->timestamps();

            $table->unique([
                'doctor_id',
                'slot_date',
                'start_time'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('slots');
    }
};