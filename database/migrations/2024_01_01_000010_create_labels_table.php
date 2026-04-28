<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Labels — reusable color-coded tags scoped per project.
     * Tasks can have multiple labels (many-to-many via label_task pivot).
     *
     * Example labels: "Bug", "Feature", "Design", "Backend", "Urgent"
     */
    public function up(): void
    {
        // Label definitions (scoped to a project)
        Schema::create('labels', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->string('name', 60);
            $table->string('color', 7)->default('#6B7280'); // hex color e.g. #3B82F6

            $table->timestamps();

            $table->unique(['project_id', 'name']);
            $table->index('project_id');
        });

        // Pivot: tasks ↔ labels
        Schema::create('label_task', function (Blueprint $table) {
            $table->foreignId('label_id')
                  ->constrained('labels')
                  ->cascadeOnDelete();

            $table->foreignId('task_id')
                  ->constrained('tasks')
                  ->cascadeOnDelete();

            $table->primary(['label_id', 'task_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('label_task');
        Schema::dropIfExists('labels');
    }
};
