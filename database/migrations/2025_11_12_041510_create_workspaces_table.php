<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void
    {
        Schema::create('workspaces', function (Blueprint $table) {
            $table->id();
            $table->string('name');

            // Owner of workspace
            $table->foreignId('owner_id')
                  ->constrained('users')
                  ->cascadeOnDelete(); // recommended shortcut

            // Optional description
            $table->text('description')->nullable();

            // Workspace settings stored as JSON
            $table->json('settings')->nullable();
            // (theme, color, permissions, etc.)

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workspaces');
    }
};
