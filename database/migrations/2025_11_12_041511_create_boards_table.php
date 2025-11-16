<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('boards', function (Blueprint $table) {
            $table->id();

            // Board name
            $table->string('name');

            // Workspace relationship
            $table->foreignId('workspace_id')
                ->constrained('workspaces')
                ->cascadeOnDelete();

            // Board type for UI
            $table->enum('view_type', ['table', 'kanban', 'calendar'])
                  ->default('table');

            // Optional description
            $table->text('description')->nullable();

            // Board color or icon (UI)
            $table->string('color')->nullable();

            // Allow board to be shared publicly
            $table->boolean('is_public')->default(false);

            // Store board extra settings (JSON)
            // Example: default filters, sorting, role-based access, view preferences
            $table->json('settings')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('boards');
    }
};
