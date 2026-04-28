<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Task attachments — files uploaded to tasks or comments.
     *
     * Supports:
     * - Polymorphic via `attachable` (can be attached to Task or TaskComment)
     * - Stores original filename, stored path, MIME type, and size
     * - Disk abstraction (local, S3, etc.)
     */
    public function up(): void
    {
        Schema::create('task_attachments', function (Blueprint $table) {
            $table->id();

            // Polymorphic: attachable_type = App\Models\Task | App\Models\TaskComment
            $table->nullableMorphs('attachable');

            $table->foreignId('uploaded_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // File metadata
            $table->string('original_filename', 255);       // e.g. "design_mockup.png"
            $table->string('stored_filename', 255);         // hashed/unique stored name
            $table->string('disk', 30)->default('local');   // 'local' | 's3' | 'gcs'
            $table->string('path', 500);                    // full storage path
            $table->string('mime_type', 100);               // e.g. "image/png"
            $table->unsignedBigInteger('size_bytes');        // file size in bytes

            // Optional thumbnail (for images & PDFs)
            $table->string('thumbnail_path', 500)->nullable();

            $table->timestamps();

            // Indexes
            $table->index('attachable_type');
            $table->index('attachable_id');
            $table->index('uploaded_by');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('task_attachments');
    }
};
