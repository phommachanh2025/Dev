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
        Schema::create('leave_accrual_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('leave_type_id')->constrained('leave_types')->onDelete('cascade');

            // Rule details
            $table->string('name');
            $table->text('description')->nullable();

            // Accrual method
            $table->enum('accrual_method', [
                'annual',           // All days granted at year start
                'monthly',          // Accrue monthly (e.g., 1.75 days/month)
                'bi_monthly',       // Accrue every 2 months
                'quarterly',        // Accrue quarterly
                'per_pay_period',   // Accrue per pay period
                'anniversary_based' // Based on hire date anniversary
            ])->default('annual');

            // Accrual amount
            $table->decimal('days_per_year', 8, 2); // Total days per year
            $table->decimal('days_per_period', 8, 2)->nullable(); // Days per accrual period (for non-annual)

            // Eligibility
            $table->integer('min_service_months')->default(0); // Minimum service required
            $table->enum('employment_type', ['all', 'permanent', 'contract', 'part_time'])->default('all');
            $table->boolean('prorated_first_year')->default(true); // Prorate in first year?

            // Carry-over policy
            $table->boolean('allow_carry_forward')->default(false);
            $table->decimal('max_carry_forward_days', 8, 2)->nullable(); // Max days to carry
            $table->integer('carry_forward_expiry_months')->nullable(); // Expiry in months
            $table->boolean('use_carried_first')->default(true); // Use carried days before current year

            // Maximum limits
            $table->decimal('max_balance', 8, 2)->nullable(); // Maximum balance cap
            $table->decimal('max_consecutive_days', 8, 2)->nullable(); // Max consecutive days per request

            // Negative balance
            $table->boolean('allow_negative')->default(false);
            $table->decimal('max_negative_balance', 8, 2)->nullable();

            // Waiting period
            $table->integer('waiting_period_days')->default(0); // Days to wait before using leave

            // Effective dates
            $table->date('effective_from');
            $table->date('effective_to')->nullable();

            // Status
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Indexes
            $table->index('leave_type_id');
            $table->index(['effective_from', 'effective_to']);
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leave_accrual_rules');
    }
};
