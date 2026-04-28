<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Projects table — core entity.
     * Each project has an owner (user), status, priority, and deadline.
     */
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();          // URL-friendly identifier
            $table->text('description')->nullable();
            $table->string('cover_image')->nullable();       // Project thumbnail/banner

            // Ownership
            $table->foreignId('owner_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Status & priority — stored as enum for data integrity
            $table->enum('status', [
                'planning',
                'active',
                'on_hold',
                'completed',
                'cancelled',
            ])->default('planning');

            $table->enum('priority', [
                'low',
                'medium',
                'high',
                'critical',
            ])->default('medium');

            // Timeline
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();

            // Settings (JSON — extensible without new columns)
            $table->json('settings')->nullable();           // e.g. allowed_views, notifications

            // Visibility
            $table->boolean('is_private')->default(false);

            $table->timestamps();
            $table->softDeletes();

            // Indexes for frequent queries
            $table->index('status');
            $table->index('priority');
            $table->index('owner_id');
            $table->index('due_date');
            $table->index(['status', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
