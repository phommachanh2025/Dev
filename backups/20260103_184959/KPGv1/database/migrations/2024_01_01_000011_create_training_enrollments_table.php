<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_enrollments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('training_program_id');
            $table->date('enrollment_date');
            $table->date('completion_date')->nullable();
            $table->enum('status', ['enrolled', 'in_progress', 'completed', 'cancelled', 'failed'])->default('enrolled');
            $table->string('grade', 10)->nullable();
            $table->text('feedback')->nullable();
            $table->boolean('certificate_issued')->default(false);
            $table->timestamps();

            $table->unique(['employee_id', 'training_program_id']);
            $table->index('employee_id');
            $table->index('training_program_id');
            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('training_program_id')->references('id')->on('training_programs')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_enrollments');
    }
};