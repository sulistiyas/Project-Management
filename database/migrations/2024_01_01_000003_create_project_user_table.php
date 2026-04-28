<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Project-User pivot table — implements Project-Level RBAC.
     *
     * This table stores the many-to-many relationship between users and projects,
     * with an additional `project_role` column for per-project roles:
     *   - project_manager : Full control of the project
     *   - project_lead    : Manage tasks & assign users
     *   - pic             : Person In Charge — update task progress
     *   - member          : Update only their assigned tasks
     *   - client          : Read-only access
     *
     * These roles stack ON TOP of Spatie global roles.
     */
    public function up(): void
    {
        Schema::create('project_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Project-level role (custom — separate from Spatie global roles)
            $table->enum('project_role', [
                'project_manager',
                'project_lead',
                'pic',
                'member',
                'client',
            ])->default('member');

            // Invite metadata
            $table->foreignId('invited_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->enum('invitation_status', [
                'pending',
                'accepted',
                'declined',
            ])->default('accepted');

            $table->timestamp('joined_at')->nullable();
            $table->timestamps();

            // Composite unique — one user, one role per project
            $table->unique(['project_id', 'user_id']);

            // Indexes
            $table->index('project_role');
            $table->index(['project_id', 'project_role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_user');
    }
};
