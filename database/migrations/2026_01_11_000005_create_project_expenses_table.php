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
        Schema::create('project_expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');

            // Expense details
            $table->enum('expense_category', [
                'labor',
                'equipment',
                'materials',
                'travel',
                'software',
                'training',
                'consultation',
                'other'
            ])->default('other');

            $table->string('title');
            $table->text('description')->nullable();

            // Amount
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('LAK')->comment('LAK, USD, THB, etc.');

            // Date
            $table->date('expense_date');

            // Approval
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->datetime('approved_at')->nullable();
            $table->text('approval_notes')->nullable();

            // Receipt/Documentation
            $table->string('receipt_url')->nullable()->comment('Path to receipt file');
            $table->string('invoice_number')->nullable();

            // Vendor
            $table->string('vendor_name')->nullable();

            // Billable
            $table->boolean('is_billable')->default(false)->comment('Can this be billed to client?');

            // Audit
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();

            // Indexes
            $table->index('project_id');
            $table->index('expense_category');
            $table->index('status');
            $table->index('expense_date');
            $table->index('is_billable');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('project_expenses');
    }
};
