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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_code')->unique()->comment('PRJ-001');
            $table->string('name');
            $table->text('description')->nullable();

            // Organizational links
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('project_manager_id')->nullable()->comment('Employee who manages the project');
            $table->foreign('project_manager_id')->references('id')->on('employees')->nullOnDelete();

            // Client information
            $table->string('client_name')->nullable();
            $table->string('client_contact')->nullable();
            $table->string('client_email')->nullable();

            // Timeline
            $table->date('start_date');
            $table->date('end_date');
            $table->date('actual_start_date')->nullable();
            $table->date('actual_end_date')->nullable();

            // Status and priority
            $table->enum('status', ['draft', 'active', 'on_hold', 'completed', 'cancelled'])->default('draft');
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->default('medium');

            // Budget
            $table->decimal('budget', 15, 2)->default(0)->comment('Total project budget');
            $table->decimal('actual_cost', 15, 2)->default(0)->comment('Actual costs incurred');

            // Progress
            $table->integer('progress_percentage')->default(0)->comment('0-100');

            // Additional info
            $table->text('notes')->nullable();
            $table->string('project_location')->nullable();

            // Audit fields
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index('status');
            $table->index('priority');
            $table->index(['start_date', 'end_date']);
            $table->index('department_id');
            $table->index('project_manager_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
