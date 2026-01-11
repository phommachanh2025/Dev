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
        Schema::create('project_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');

            // Milestone info
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('deliverables')->nullable()->comment('Expected deliverables for this milestone');

            // Timeline
            $table->date('due_date');
            $table->datetime('completed_at')->nullable();

            // Status
            $table->enum('status', ['pending', 'in_progress', 'completed', 'delayed'])->default('pending');

            // Order
            $table->integer('sort_order')->default(0)->comment('For ordering milestones');

            // Notes
            $table->text('notes')->nullable();

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // Indexes
            $table->index('project_id');
            $table->index('due_date');
            $table->index('status');
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_milestones');
    }
};
