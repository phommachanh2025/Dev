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
        Schema::create('performance_appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('appraiser_id')->constrained('users')->onDelete('cascade');
            $table->string('period');
            $table->decimal('rating', 3, 2)->nullable();
            $table->text('comments')->nullable();
            $table->enum('status', ['draft', 'pending', 'completed', 'rejected'])->default('draft');
            $table->dateTime('appraisal_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_appraisals');
    }
};
