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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->foreignId('warehouse_location_id')->nullable()->constrained('warehouse_locations')->nullOnDelete();
            $table->foreignId('asset_id')->constrained('assets')->onDelete('cascade');
            $table->string('sku')->nullable(); // Product SKU
            $table->string('batch_number')->nullable();
            $table->string('serial_number')->nullable();
            $table->decimal('quantity', 15, 2)->default(0);
            $table->decimal('reserved_quantity', 15, 2)->default(0)->comment('Reserved for orders');
            $table->decimal('available_quantity', 15, 2)->default(0)->comment('Available for sale');
            $table->string('unit')->default('pcs'); // pcs, kg, box, etc
            $table->decimal('unit_cost', 15, 2)->nullable();
            $table->decimal('total_value', 15, 2)->default(0);
            $table->date('manufacturing_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->decimal('reorder_level', 15, 2)->default(0)->comment('Minimum stock level');
            $table->decimal('max_level', 15, 2)->nullable()->comment('Maximum stock level');
            $table->enum('status', ['available', 'reserved', 'damaged', 'expired', 'quarantine'])->default('available');
            $table->text('notes')->nullable();
            $table->json('custom_fields')->nullable();
            $table->timestamp('last_counted_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['warehouse_id', 'asset_id']);
            $table->index(['warehouse_id', 'status']);
            $table->index('sku');
            $table->index('batch_number');
            $table->index('serial_number');
            $table->index('expiry_date');
            $table->unique(['warehouse_id', 'warehouse_location_id', 'asset_id', 'batch_number'], 'unique_inventory');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
