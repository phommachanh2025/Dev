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
        Schema::create('project_team_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->foreignId('employee_id')->constrained()->onDelete('cascade');

            // Role in project
            $table->string('role')->default('team_member')->comment('project_manager, team_leader, developer, designer, tester, etc.');

            // Allocation
            $table->integer('allocation_percentage')->default(100)->comment('Percentage of time allocated: 50 = half-time');
            $table->decimal('hourly_rate', 10, 2)->nullable()->comment('Rate per hour for cost calculation');

            // Period
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            // Audit
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // Unique constraint: one employee can't have duplicate active assignments
            $table->unique(['project_id', 'employee_id'], 'unique_project_employee');

            // Indexes
            $table->index('project_id');
            $table->index('employee_id');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_team_members');
    }
};
