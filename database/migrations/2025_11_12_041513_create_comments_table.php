<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();

            // Relation to task
            $table->foreignId('task_id')
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            // Author of comment
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Optional parent comment for threaded replies
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('comments')
                  ->cascadeOnDelete();

            // Comment content
            $table->text('content');

            // Optional JSON field to store mentioned users
            $table->json('mentions')->nullable(); // e.g., ["user_id_1","user_id_2"]

            // Soft deletes for comments
            $table->softDeletes();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
