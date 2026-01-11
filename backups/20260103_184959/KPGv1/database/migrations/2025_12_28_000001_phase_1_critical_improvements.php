<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Phase 1 Critical Improvements
     * - Employee Exit/Resignation Management
     * - Benefits & Deductions System
     * - Audit Logging
     */

    public function up(): void
    {
        // 1. Resignation & Exit Management
        Schema::create('resignations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedBigInteger('employee_id');
            $table->date('notice_date');
            $table->date('last_working_day');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected', 'completed'])->default('pending');
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('approved_by')->references('id')->on('users')->onDelete('set null');
            $table->index('employee_id');
            $table->index('status');
        });

        Schema::create('exit_interviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('interviewed_by')->nullable();
            // ກຳນົດ Foreign Key ພ້ອມທັງຕັ້ງຊື່ Constraint ໃໝ່ໃຫ້ເປັນເອກະລັກ
            // ໂດຍການເພີ່ມ Parameter ທີສອງໃນ function foreign()
            $table->foreign('interviewed_by', 'fk_exit_int_user_id_unique')
                ->references('id')
                ->on('users')
                ->onDelete('set null');
            $table->unsignedBigInteger('resignation_id');
            $table->date('interview_date');
            $table->text('feedback')->nullable();
            $table->text('suggestions')->nullable();
            $table->text('would_rehire')->nullable();
            $table->enum('overall_experience', ['excellent', 'good', 'average', 'poor'])->nullable();
            $table->timestamps();

            $table->foreign('resignation_id')->references('id')->on('resignations')->onDelete('cascade');
            $table->foreign('interviewed_by')->references('id')->on('users')->onDelete('set null');
        });

        Schema::create('final_settlements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('resignation_id');
            $table->date('settlement_date');
            $table->decimal('basic_salary', 12, 2)->default(0);
            $table->decimal('allowances', 12, 2)->default(0);
            $table->decimal('outstanding_leave_payout', 12, 2)->default(0);
            $table->decimal('gratuity', 12, 2)->nullable();
            $table->decimal('deductions', 12, 2)->default(0);
            $table->decimal('total_payout', 12, 2);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->enum('payment_status', ['pending', 'processed', 'paid'])->default('pending');
            $table->date('payment_date')->nullable();
            $table->string('payment_method')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('resignation_id')->references('id')->on('resignations')->onDelete('cascade');
            $table->index('payment_status');
        });

        // 2. Benefits & Deductions System
        Schema::create('benefits', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Health Insurance, Life Insurance, etc.
            $table->text('description')->nullable();
            $table->enum('type', ['fixed', 'percentage', 'variable'])->default('fixed');
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('frequency', ['monthly', 'yearly', 'one_time'])->default('monthly');
            $table->boolean('is_mandatory')->default(false);
            $table->boolean('is_active')->default(true);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestamps();

            $table->index('is_active');
            $table->index('effective_from');
        });

        Schema::create('deductions', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Tax, CPF, Insurance, etc.
            $table->text('description')->nullable();
            $table->enum('type', ['fixed', 'percentage', 'progressive'])->default('fixed');
            $table->decimal('amount', 12, 2)->default(0);
            $table->enum('frequency', ['monthly', 'yearly'])->default('monthly');
            $table->text('calculation_rule')->nullable();
            $table->boolean('is_mandatory')->default(false);
            $table->boolean('is_active')->default(true);
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->timestamps();

            $table->index('is_active');
            $table->index('type');
        });

        Schema::create('employee_benefits', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('benefit_id');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->decimal('amount', 12, 2)->nullable(); // Override default amount if needed
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('benefit_id')->references('id')->on('benefits')->onDelete('cascade');
            $table->unique(['employee_id', 'benefit_id']);
            $table->index('status');
        });

        Schema::create('employee_deductions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->unsignedBigInteger('deduction_id');
            $table->date('effective_from');
            $table->date('effective_to')->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->decimal('amount', 12, 2)->nullable(); // Override default amount if needed
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employees')->onDelete('cascade');
            $table->foreign('deduction_id')->references('id')->on('deductions')->onDelete('cascade');
            $table->unique(['employee_id', 'deduction_id']);
            $table->index('status');
        });

        // 3. Audit Logging System
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('action'); // create, update, delete, export, login, logout
            $table->string('entity_type'); // Employee, Payroll, Leave, Resignation, etc.
            $table->unsignedBigInteger('entity_id');
            $table->string('entity_name')->nullable(); // Human-readable entity name
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address')->nullable();
            $table->string('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->string('method')->nullable(); // GET, POST, PUT, DELETE
            $table->integer('status_code')->nullable(); // HTTP status
            $table->text('description')->nullable();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->index('user_id');
            $table->index(['entity_type', 'entity_id']);
            $table->index(['created_at', 'action']);
        });

        // 4. Enhance existing tables
        Schema::table('payroll', function (Blueprint $table) {
            if (!Schema::hasColumn('payroll', 'gross_salary')) {
                $table->decimal('gross_salary', 12, 2)->nullable()->after('salary_amount');
            }
            if (!Schema::hasColumn('payroll', 'net_salary')) {
                $table->decimal('net_salary', 12, 2)->nullable()->after('gross_salary');
            }
            if (!Schema::hasColumn('payroll', 'deduction_amount')) {
                $table->decimal('deduction_amount', 12, 2)->default(0)->after('net_salary');
            }
            if (!Schema::hasColumn('payroll', 'calculation_notes')) {
                $table->text('calculation_notes')->nullable()->after('deduction_amount');
            }
        });

        // 5. Salary Components for detailed breakup
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('payroll_id');
            $table->string('component_name'); // HRA, DA, Basic, Tax, etc.
            $table->enum('type', ['earning', 'deduction'])->default('earning');
            $table->decimal('amount', 12, 2);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->foreign('payroll_id')->references('id')->on('payroll')->onDelete('cascade');
            $table->index('payroll_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('salary_components');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('employee_deductions');
        Schema::dropIfExists('employee_benefits');
        Schema::dropIfExists('deductions');
        Schema::dropIfExists('benefits');
        Schema::dropIfExists('final_settlements');
        Schema::dropIfExists('exit_interviews');
        Schema::dropIfExists('resignations');


        // Revert payroll changes
        Schema::table('payroll', function (Blueprint $table) {
            if (Schema::hasColumn('payroll', 'gross_salary')) {
                $table->dropColumn('gross_salary');
            }
            if (Schema::hasColumn('payroll', 'net_salary')) {
                $table->dropColumn('net_salary');
            }
            if (Schema::hasColumn('payroll', 'deduction_amount')) {
                $table->dropColumn('deduction_amount');
            }
            if (Schema::hasColumn('payroll', 'calculation_notes')) {
                $table->dropColumn('calculation_notes');
            }
        });
    }
};
