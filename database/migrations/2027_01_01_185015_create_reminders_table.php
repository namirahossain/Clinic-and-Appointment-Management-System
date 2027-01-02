<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('appointment_id')
                  ->nullable()
                  ->constrained('appointments')
                  ->nullOnDelete();

            $table->foreignId('follow_up_id')
                  ->nullable()
                  ->constrained('follow_ups')
                  ->nullOnDelete();

            $table->string('type', 50);

            $table->string('title', 150);

            $table->text('message');

            $table->timestamp('scheduled_at');

            $table->timestamp('sent_at')->nullable();

            $table->string('status', 30)->default('Pending');

            $table->timestamps();

            $table->index(['status', 'scheduled_at']);

            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
    }
};