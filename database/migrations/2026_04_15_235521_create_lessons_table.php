<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * File: database/migrations/2024_01_01_000002_create_lessons_table.php
     */
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
    $table->id();

    $table->foreignId('student_id')->constrained('users')->onDelete('cascade');
    $table->foreignId('tutor_id')->constrained('users')->onDelete('cascade');

    $table->string('subject');
    $table->text('description')->nullable();
    $table->dateTime('scheduled_at');
    $table->integer('duration_minutes')->default(60);
    $table->decimal('price', 10, 2)->default(0);

    $table->enum('status', ['pending', 'confirmed', 'ongoing', 'completed', 'cancelled'])
          ->default('pending');

    $table->text('notes')->nullable();
    $table->string('meeting_link')->nullable();

    $table->timestamps();

    // Indexes (now valid because columns exist)
    $table->index(['student_id', 'status']);
    $table->index(['tutor_id', 'status']);
    $table->index('scheduled_at');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};