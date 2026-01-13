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
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('po_number')->unique()->comment('PO-2026-0001');
            $table->foreignId('purchase_requisition_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();

            // PO Details
            $table->string('title');
            $table->text('description')->nullable();
            $table->date('order_date');
            $table->date('expected_delivery_date')->nullable();
            $table->date('actual_delivery_date')->nullable();

            // Pricing
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('currency', 3)->default('LAK');

            // Payment terms
            $table->string('payment_terms')->nullable();
            $table->enum('payment_status', ['unpaid', 'partially_paid', 'paid'])->default('unpaid');
            $table->decimal('amount_paid', 15, 2)->default(0);

            // Status: draft -> sent -> confirmed -> received -> completed / cancelled
            $table->enum('status', [
                'draft',        // Being prepared
                'sent',         // Sent to vendor
                'confirmed',    // Confirmed by vendor
                'partial',      // Partially received
                'received',     // Fully received
                'completed',    // Completed and closed
                'cancelled'     // Cancelled
            ])->default('draft');

            // Delivery information
            $table->text('delivery_address')->nullable();
            $table->string('delivery_contact')->nullable();
            $table->string('delivery_phone')->nullable();

            // References
            $table->string('vendor_reference')->nullable()->comment('Vendor PO/Invoice reference');
            $table->string('internal_reference')->nullable();

            // Approval and management
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('approved_at')->nullable();

            $table->text('notes')->nullable();
            $table->json('attachments')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['status', 'order_date']);
            $table->index('po_number');
            $table->index('vendor_id');
            $table->index('purchase_requisition_id');
            $table->index('expected_delivery_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
