<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tasks table — main unit of work within a project.
     *
     * Supports:
     * - Hierarchical tasks (parent_id for subtasks)
     * - Assignment to multiple roles (assigned_to, pic_id)
     * - Kanban columns via `status`
     * - Estimation & time tracking via `estimated_hours`
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Parent project
            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            // Subtask support — nullable parent means it's a root task
            $table->foreignId('parent_id')
                  ->nullable()
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            // Core fields
            $table->string('title', 255);
            $table->longText('description')->nullable();

            // Kanban columns
            $table->enum('status', [
                'todo',
                'in_progress',
                'review',
                'done',
            ])->default('todo');

            $table->enum('priority', [
                'low',
                'medium',
                'high',
            ])->default('medium');

            // Assignment
            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // PIC — Person In Charge (can differ from assignee)
            $table->foreignId('pic_id')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            // Created by
            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Timeline
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('started_at')->nullable();

            // Estimation & tracking
            $table->unsignedSmallInteger('estimated_hours')->nullable();

            // Display ordering within kanban column
            $table->unsignedInteger('position')->default(0);

            // Extra metadata
            $table->json('meta')->nullable();           // e.g. custom fields, labels

            $table->timestamps();
            $table->softDeletes();

            // Indexes optimised for kanban queries
            $table->index('status');
            $table->index('priority');
            $table->index('due_date');
            $table->index(['project_id', 'status']);
            $table->index(['project_id', 'status', 'position']);
            $table->index('assigned_to');
            $table->index('pic_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
