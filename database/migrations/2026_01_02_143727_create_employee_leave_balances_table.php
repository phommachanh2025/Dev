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
        Schema::create('employee_leave_balances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade');
            $table->foreignId('leave_type_id')->constrained('leave_types')->onDelete('cascade');
            $table->year('year');

            // Balance tracking
            $table->decimal('total_days', 8, 2)->default(0); // Total entitled days for the year
            $table->decimal('used_days', 8, 2)->default(0); // Days already used
            $table->decimal('pending_days', 8, 2)->default(0); // Days in pending requests
            $table->decimal('available_days', 8, 2)->default(0); // Days available = total - used - pending

            // Carry-over tracking
            $table->decimal('carried_forward', 8, 2)->default(0); // Days carried from previous year
            $table->decimal('carry_forward_used', 8, 2)->default(0); // Carried days used
            $table->decimal('carry_forward_expiry', 8, 2)->nullable(); // Expiry limit for carried days
            $table->date('carry_forward_expiry_date')->nullable(); // When carried days expire

            // Accrual tracking
            $table->decimal('accrued_days', 8, 2)->default(0); // Days accrued so far this year
            $table->date('last_accrual_date')->nullable(); // Last accrual calculation date
            $table->date('next_accrual_date')->nullable(); // Next scheduled accrual

            // Metadata
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Indexes
            $table->unique(['employee_id', 'leave_type_id', 'year'], 'emp_leave_year_unique');
            $table->index(['employee_id', 'year']);
            $table->index(['leave_type_id', 'year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_leave_balances');
    }
};
