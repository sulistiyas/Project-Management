<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Time logs — manual & timer-based tracking per task per user.
     *
     * Two modes:
     * 1. Timer mode  : started_at is set, stopped_at is null → currently running
     * 2. Manual mode : both started_at & stopped_at set, or just duration_minutes
     *
     * `duration_minutes` is computed and stored on stop for fast aggregation queries.
     */
    public function up(): void
    {
        Schema::create('time_logs', function (Blueprint $table) {
            $table->id();

            $table->foreignId('task_id')
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Timer fields
            $table->timestamp('started_at')->nullable();
            $table->timestamp('stopped_at')->nullable();

            // Pre-computed duration in minutes (stored for performance)
            // NULL = timer still running
            $table->unsignedInteger('duration_minutes')->nullable();

            // Optional manual log without start/stop
            $table->date('log_date')->nullable();

            // User note for the log entry
            $table->string('description', 500)->nullable();

            // Source tracking
            $table->enum('log_type', ['timer', 'manual'])->default('timer');

            $table->timestamps();

            // Indexes for reporting queries
            $table->index(['task_id', 'user_id']);
            $table->index(['user_id', 'log_date']);
            $table->index('started_at');
            $table->index('log_type');

            // Partial uniqueness: only one active timer per user
            // Enforced at service layer (no native partial unique in MySQL,
            // but PostgreSQL supports: WHERE stopped_at IS NULL)
            $table->index(['user_id', 'stopped_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('time_logs');
    }
};
