<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();

            // Recipient of notification
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Type of notification (task, comment, assignment, system)
            $table->string('type')->default('system');

            // Optional references to related entities
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->foreignId('comment_id')->nullable()->constrained('comments')->nullOnDelete();

            // Notification message
            $table->text('message');

            // Status
            $table->timestamp('read_at')->nullable();

            // Optional priority: low, medium, high
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

            $table->timestamps();

            // Optional: soft deletes for notifications
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
