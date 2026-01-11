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
        Schema::table('leave_requests', function (Blueprint $table) {
            // Remove old single approval fields - drop foreign key first
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['approved_by', 'approved_at']);
            
            // Add new approval workflow fields
            $table->enum('approval_status', [
                'pending_manager',      // ລໍຖ້າ Manager ອະນຸມັດ
                'pending_admin',        // ລໍຖ້າ ຜູ້ບໍລິຫານສຸງສຸດ ອະນຸມັດ
                'approved',             // ອະນຸມັດແລ້ວ
                'rejected'              // ປະຕິເສດ
            ])->default('pending_manager');
            
            $table->unsignedBigInteger('manager_approved_by')->nullable();
            $table->timestamp('manager_approved_at')->nullable();
            $table->text('manager_comments')->nullable();
            
            $table->unsignedBigInteger('admin_approved_by')->nullable();
            $table->timestamp('admin_approved_at')->nullable();
            $table->text('admin_comments')->nullable();
            
            $table->unsignedBigInteger('rejected_by')->nullable();
            $table->timestamp('rejected_at')->nullable();
            
            // Foreign key constraints
            $table->foreign('manager_approved_by')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('admin_approved_by')->references('id')->on('employees')->onDelete('set null');
            $table->foreign('rejected_by')->references('id')->on('employees')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('leave_requests', function (Blueprint $table) {
            // Drop new columns
            $table->dropForeign(['manager_approved_by']);
            $table->dropForeign(['admin_approved_by']);
            $table->dropForeign(['rejected_by']);
            
            $table->dropColumn([
                'approval_status',
                'manager_approved_by',
                'manager_approved_at',
                'manager_comments',
                'admin_approved_by',
                'admin_approved_at',
                'admin_comments',
                'rejected_by',
                'rejected_at'
            ]);
            
            // Restore old columns
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreign('approved_by')->references('id')->on('employees')->onDelete('set null');
        });
    }
};