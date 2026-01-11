<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('reviewer_id');
            $table->date('review_period_start');
            $table->date('review_period_end');
            $table->enum('overall_rating', ['excellent', 'good', 'satisfactory', 'needs_improvement', 'unsatisfactory'])->nullable();
            $table->decimal('goals_achievement', 3, 1)->nullable();
            $table->decimal('technical_skills', 3, 1)->nullable();
            $table->decimal('communication_skills', 3, 1)->nullable();
            $table->decimal('teamwork', 3, 1)->nullable();
            $table->decimal('leadership', 3, 1)->nullable();
            $table->decimal('initiative', 3, 1)->nullable();
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('goals_next_period')->nullable();
            $table->text('employee_comments')->nullable();
            $table->enum('status', ['draft', 'pending_employee', 'pending_manager', 'completed'])->default('draft');
            $table->timestamps();

            $table->index('employee_id');
            $table->index('reviewer_id');
            $table->index('status');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('reviewer_id')->references('id')->on('employees')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_reviews');
    }
};