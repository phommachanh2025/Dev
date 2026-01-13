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
        Schema::create('purchase_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('purchase_order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_requisition_item_id')->nullable()->constrained()->nullOnDelete();

            // Item details
            $table->string('item_name');
            $table->string('item_name_lo')->nullable();
            $table->text('description')->nullable();
            $table->string('item_code')->nullable();

            // Quantity
            $table->decimal('quantity_ordered', 10, 2);
            $table->decimal('quantity_received', 10, 2)->default(0);
            $table->string('unit_of_measure')->default('ຫົວໜ່ວຍ');

            // Pricing
            $table->decimal('unit_price', 15, 2);
            $table->decimal('tax_rate', 5, 2)->default(0)->comment('Tax percentage');
            $table->decimal('discount_rate', 5, 2)->default(0)->comment('Discount percentage');
            $table->decimal('line_total', 15, 2);
            $table->string('currency', 3)->default('LAK');

            // Delivery tracking
            $table->date('expected_delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();
            $table->enum('status', ['pending', 'partial', 'received', 'cancelled'])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('purchase_order_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_order_items');
    }
};
