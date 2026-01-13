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
        Schema::create('quotations', function (Blueprint $table) {
            $table->id();
            $table->string('quotation_number')->unique()->comment('QT-2026-0001');
            $table->foreignId('purchase_requisition_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();

            // Quotation details
            $table->string('vendor_quotation_ref')->nullable()->comment('Vendor\'s quotation reference');
            $table->date('quotation_date');
            $table->date('valid_until')->nullable();

            // Pricing
            $table->decimal('subtotal', 15, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('shipping_cost', 15, 2)->default(0);
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->string('currency', 3)->default('LAK');

            // Terms
            $table->string('payment_terms')->nullable();
            $table->string('delivery_terms')->nullable();
            $table->integer('delivery_days')->nullable()->comment('Estimated delivery in days');

            // Status
            $table->enum('status', [
                'draft',        // Being prepared
                'submitted',    // Submitted to vendor
                'received',     // Received from vendor
                'under_review', // Being reviewed
                'accepted',     // Accepted and ready for PO
                'rejected',     // Rejected
                'expired'       // Validity expired
            ])->default('draft');

            // Selection
            $table->boolean('is_selected')->default(false);
            $table->text('selection_reason')->nullable();
            $table->foreignId('selected_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('selected_at')->nullable();

            // Rating and evaluation
            $table->decimal('price_score', 5, 2)->nullable()->comment('Score based on price');
            $table->decimal('delivery_score', 5, 2)->nullable()->comment('Score based on delivery time');
            $table->decimal('overall_score', 5, 2)->nullable()->comment('Overall evaluation score');

            $table->text('notes')->nullable();
            $table->json('attachments')->nullable()->comment('Quotation documents from vendor');

            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['purchase_requisition_id', 'is_selected']);
            $table->index('quotation_number');
            $table->index('vendor_id');
            $table->index(['status', 'valid_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotations');
    }
};
