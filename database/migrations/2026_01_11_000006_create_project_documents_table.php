<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('project_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('task_id')->nullable()->constrained('project_tasks')->nullOnDelete();

            // Document info
            $table->enum('document_type', [
                'contract',
                'proposal',
                'specification',
                'design',
                'report',
                'presentation',
                'meeting_notes',
                'other'
            ])->default('other');

            $table->string('title');
            $table->text('description')->nullable();

            // File info
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type')->nullable()->comment('pdf, docx, xlsx, etc.');
            $table->bigInteger('file_size')->nullable()->comment('Size in bytes');

            // Version control
            $table->string('version')->default('1.0');
            $table->boolean('is_latest')->default(true);

            // Access control
            $table->boolean('is_public')->default(false)->comment('Visible to all team members');

            // Audit
            $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('project_id');
            $table->index('task_id');
            $table->index('document_type');
            $table->index('uploaded_by');
            $table->index('is_latest');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_documents');
    }
};
