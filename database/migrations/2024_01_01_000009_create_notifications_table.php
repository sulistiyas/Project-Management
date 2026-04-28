<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Notifications — Laravel's built-in database notification channel.
     *
     * Run: php artisan notifications:table  (this replicates that output)
     * Extended with `project_id` and `read_at` index for fast unread queries.
     */
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');                         // Notification class name

            // Notifiable morph (usually User)
            $table->string('notifiable_type');
            $table->unsignedBigInteger('notifiable_id');

            $table->text('data');                           // JSON payload

            // Optional: tie notification to a project for filtering
            $table->foreignId('project_id')
                  ->nullable()
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['notifiable_type', 'notifiable_id']);
            $table->index('read_at');
            $table->index(['notifiable_type', 'notifiable_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
