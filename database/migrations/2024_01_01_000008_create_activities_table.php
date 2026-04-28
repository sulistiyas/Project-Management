<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Activities (Audit Log) — polymorphic event log across the entire system.
     *
     * Design decisions:
     * - `subject`   : the entity being acted upon (Task, Project, User, …)
     * - `causer`    : the user who performed the action
     * - `event`     : short string like "created", "updated", "status_changed"
     * - `properties`: JSON snapshot of before/after values for full audit trail
     *
     * Using nullableMorphs so rows survive even if the subject is deleted.
     */
    public function up(): void
    {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();

            // Subject: the entity that was acted upon
            // e.g. subject_type = "App\Models\Task", subject_id = 42
            $table->nullableMorphs('subject');

            // Causer: who triggered the action (null = system action)
            $table->nullableMorphs('causer');

            // Short event descriptor
            // e.g. "created", "updated", "deleted", "status_changed", "member_added"
            $table->string('event', 100);

            // Human-readable description
            // e.g. "John changed task status from todo to in_progress"
            $table->string('description', 500)->nullable();

            // JSON: before/after values, or any extra context
            // Structure: { "old": {...}, "new": {...} }
            $table->json('properties')->nullable();

            // Batch UUID: group related activities from one HTTP request
            $table->uuid('batch_uuid')->nullable();

            // Which project does this activity belong to (for project-scoped logs)
            $table->foreignId('project_id')
                  ->nullable()
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->timestamp('created_at')->useCurrent();

            // -------------------------------------------------------
            // Indexes — activity logs are read-heavy (timeline queries)
            // -------------------------------------------------------
            $table->index('subject_type');
            $table->index('subject_id');
            $table->index('causer_type');
            $table->index('causer_id');
            $table->index('event');
            $table->index('project_id');
            $table->index('created_at');
            $table->index('batch_uuid');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activities');
    }
};
