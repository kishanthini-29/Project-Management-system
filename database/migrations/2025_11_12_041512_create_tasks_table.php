<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Task basic info
            $table->string('title');
            $table->text('description')->nullable();

            // Status & priority
            $table->enum('status', ['pending', 'in_progress', 'done', 'archived'])->default('pending');
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

            // Dates
            $table->date('due_date')->nullable();
            $table->dateTime('completed_at')->nullable();

            // Relationships
            $table->foreignId('board_id')
                  ->constrained('boards')
                  ->cascadeOnDelete();
            $table->foreignId('folder_id')
                  ->nullable()
                  ->constrained('folders')
                  ->nullOnDelete();
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Optional labels/tags
            $table->json('tags')->nullable();

            // Recurring task support
            $table->boolean('is_recurring')->default(false);
            $table->string('recurrence_pattern')->nullable(); // daily, weekly, monthly

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
