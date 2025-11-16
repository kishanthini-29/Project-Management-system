<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folders', function (Blueprint $table) {
            $table->id();

            // Folder title
            $table->string('name');

            // Board relationship
            $table->foreignId('board_id')
                  ->constrained('boards')
                  ->cascadeOnDelete();

            // Optional parent folder (for nesting)
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('folders')
                  ->cascadeOnDelete();

            // Optional description
            $table->text('description')->nullable();

            // Optional color label
            $table->string('color')->nullable();

            // Folder creator
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folders');
    }
};
