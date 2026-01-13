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
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->string('movement_number')->unique(); // SM-20260112-0001
            $table->enum('movement_type', [
                'purchase_receipt',    // From PO
                'sales_shipment',      // To Customer
                'transfer',            // Between warehouses
                'adjustment',          // Stock adjustment
                'return_supplier',     // Return to supplier
                'return_customer',     // Return from customer
                'production',          // Production output
                'consumption',         // Production consumption
                'disposal',            // Disposal/wastage
                'cycle_count'          // Physical count adjustment
            ]);
            $table->foreignId('from_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('from_location_id')->nullable()->constrained('warehouse_locations')->nullOnDelete();
            $table->foreignId('to_warehouse_id')->nullable()->constrained('warehouses')->nullOnDelete();
            $table->foreignId('to_location_id')->nullable()->constrained('warehouse_locations')->nullOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->string('batch_number')->nullable();
            $table->string('serial_number')->nullable();
            $table->decimal('quantity', 15, 2);
            $table->string('unit')->default('pcs');
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('total_value', 15, 2)->nullable();
            $table->foreignId('purchase_order_id')->nullable()->constrained('purchase_orders')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['draft', 'pending', 'approved', 'in_transit', 'completed', 'cancelled'])->default('draft');
            $table->text('reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('movement_date');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('reference_number')->nullable();
            $table->string('reference_type')->nullable(); // purchase_order, sales_order, etc
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['movement_type', 'status']);
            $table->index(['from_warehouse_id', 'movement_date']);
            $table->index(['to_warehouse_id', 'movement_date']);
            $table->index('asset_id');
            $table->index('purchase_order_id');
            $table->index('movement_number');
            $table->index('batch_number');
            $table->index('serial_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
