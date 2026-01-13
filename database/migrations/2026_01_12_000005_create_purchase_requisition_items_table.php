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
        Schema::create('purchase_requisition_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_requisition_id')->constrained()->cascadeOnDelete();

            // Item details
            $table->string('item_name');
            $table->string('item_name_lo')->nullable();
            $table->text('description')->nullable();
            $table->string('item_code')->nullable()->comment('SKU or product code');
            $table->string('category')->nullable();

            // Quantity and unit
            $table->decimal('quantity', 10, 2);
            $table->string('unit_of_measure')->default('ຫົວໜ່ວຍ')->comment('e.g., pieces, kg, liters');

            // Pricing
            $table->decimal('estimated_unit_price', 15, 2)->default(0);
            $table->decimal('estimated_total_price', 15, 2)->default(0);
            $table->string('currency', 3)->default('LAK');

            // Preferred vendor (optional)
            $table->foreignId('preferred_vendor_id')->nullable()->constrained('vendors')->nullOnDelete();
            $table->text('vendor_notes')->nullable()->comment('Notes about vendor preference');

            // Specifications
            $table->text('specifications')->nullable()->comment('Technical specifications');
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('purchase_requisition_id');
            $table->index('preferred_vendor_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_requisition_items');
    }
};
