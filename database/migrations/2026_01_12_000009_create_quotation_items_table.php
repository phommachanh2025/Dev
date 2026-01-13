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
        Schema::create('quotation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quotation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('purchase_requisition_item_id')->constrained()->cascadeOnDelete();

            // Item details from vendor
            $table->string('item_name');
            $table->string('item_name_lo')->nullable();
            $table->text('description')->nullable();
            $table->string('vendor_item_code')->nullable();
            $table->string('brand')->nullable();
            $table->string('model')->nullable();

            // Quantity and pricing
            $table->decimal('quantity', 10, 2);
            $table->string('unit_of_measure')->default('ຫົວໜ່ວຍ');
            $table->decimal('unit_price', 15, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('discount_rate', 5, 2)->default(0);
            $table->decimal('line_total', 15, 2);
            $table->string('currency', 3)->default('LAK');

            // Delivery
            $table->integer('delivery_days')->nullable();
            $table->string('availability')->nullable()->comment('e.g., In Stock, 2 weeks, etc.');

            // Specifications and compliance
            $table->text('specifications')->nullable();
            $table->boolean('meets_requirements')->default(true);
            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index('quotation_id');
            $table->index('purchase_requisition_item_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotation_items');
    }
};
