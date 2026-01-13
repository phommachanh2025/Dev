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
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->string('adjustment_number')->unique(); // SA-20260112-0001
            $table->enum('adjustment_type', [
                'physical_count',      // Physical inventory count
                'damage',              // Damaged goods
                'expired',             // Expired products
                'loss',                // Lost items
                'found',               // Found items
                'quality_issue',       // Quality control issue
                'correction',          // Data entry correction
                'revaluation',         // Price adjustment
                'write_off',           // Write off
                'opening_balance'      // Initial stock
            ]);
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('warehouse_location_id')->nullable()->constrained('warehouse_locations')->nullOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->string('batch_number')->nullable();
            $table->string('serial_number')->nullable();
            $table->decimal('quantity_before', 15, 2)->default(0);
            $table->decimal('quantity_after', 15, 2);
            $table->decimal('quantity_change', 15, 2); // Can be negative
            $table->string('unit')->default('pcs');
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('total_value_impact', 15, 2)->default(0);
            $table->enum('status', ['draft', 'pending_approval', 'approved', 'rejected', 'completed'])->default('draft');
            $table->text('reason');
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('adjustment_date');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('attachments')->nullable()->comment('Evidence photos, documents');
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['warehouse_id', 'adjustment_type']);
            $table->index(['warehouse_id', 'status']);
            $table->index('asset_id');
            $table->index('adjustment_number');
            $table->index('batch_number');
            $table->index('serial_number');
            $table->index('adjustment_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
