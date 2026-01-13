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
        Schema::create('purchase_requisitions', function (Blueprint $table) {
            $table->id();
            $table->string('pr_number')->unique()->comment('PR-2026-0001');
            $table->string('title');
            $table->text('description')->nullable();

            // Requester information
            $table->foreignId('requested_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->date('required_date')->nullable()->comment('Date when items are needed');

            // Priority and urgency
            $table->enum('priority', ['low', 'normal', 'high', 'urgent'])->default('normal');
            $table->enum('requisition_type', ['goods', 'services', 'both'])->default('goods');

            // Status workflow: draft -> pending -> approved -> rejected / cancelled
            $table->enum('status', [
                'draft',        // Being prepared
                'pending',      // Submitted, awaiting approval
                'approved',     // Approved, ready for PO
                'rejected',     // Rejected by approver
                'cancelled',    // Cancelled by requester
                'completed'     // PO created
            ])->default('draft');

            // Approval workflow
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            $table->foreignId('rejected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();

            // Budget and cost
            $table->decimal('estimated_total', 15, 2)->default(0);
            $table->string('currency', 3)->default('LAK');
            $table->string('budget_code')->nullable()->comment('Budget reference');

            // Additional information
            $table->text('justification')->nullable()->comment('Business justification');
            $table->json('attachments')->nullable()->comment('Supporting documents');
            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes for performance
            $table->index(['status', 'priority']);
            $table->index('pr_number');
            $table->index('requested_by');
            $table->index('department_id');
            $table->index('required_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_requisitions');
    }
};
