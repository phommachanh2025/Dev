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
        Schema::create('project_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('parent_task_id')->nullable()->comment('For sub-tasks');
            $table->foreign('parent_task_id')->references('id')->on('project_tasks')->onDelete('cascade');

            // Task identification
            $table->string('task_code')->nullable()->comment('TASK-001');
            $table->string('title');
            $table->text('description')->nullable();

            // Assignment
            $table->foreignId('assigned_to')->nullable()->comment('Employee ID');
            $table->foreign('assigned_to')->references('id')->on('employees')->nullOnDelete();

            // Status and priority
            $table->enum('status', ['todo', 'in_progress', 'review', 'testing', 'completed', 'blocked', 'cancelled'])->default('todo');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');

            // Time estimation
            $table->decimal('estimated_hours', 8, 2)->nullable()->comment('Estimated time in hours');
            $table->decimal('actual_hours', 8, 2)->default(0)->comment('Actual time spent');

            // Timeline
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->datetime('completed_at')->nullable();

            // Progress
            $table->integer('progress_percentage')->default(0)->comment('0-100');

            // Additional info
            $table->text('notes')->nullable();
            $table->string('blocked_reason')->nullable()->comment('Reason if status is blocked');

            // Dependencies
            $table->json('dependencies')->nullable()->comment('Array of task IDs this task depends on');

            // Labels/Tags
            $table->json('labels')->nullable()->comment('Array of labels like ["frontend", "urgent"]');

            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('project_id');
            $table->index('assigned_to');
            $table->index('status');
            $table->index('priority');
            $table->index('due_date');
            $table->index('parent_task_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_tasks');
    }
};
