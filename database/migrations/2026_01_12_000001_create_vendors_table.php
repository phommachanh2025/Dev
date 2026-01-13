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
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('vendor_code')->unique()->comment('VEN-2026-0001');
            $table->string('name');
            $table->string('name_en')->nullable();
            $table->string('name_lo')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('website')->nullable();
            $table->string('company_registration')->nullable();

            // Rating and evaluation
            $table->decimal('rating', 3, 2)->default(0)->comment('0-5 scale');
            $table->integer('total_orders')->default(0);
            $table->decimal('total_spent', 15, 2)->default(0);
            $table->enum('performance_rating', ['excellent', 'good', 'average', 'poor'])->nullable();

            // Categories of products/services
            $table->json('product_categories')->nullable()->comment('Array of categories');
            $table->enum('vendor_type', ['goods', 'services', 'both'])->default('goods');

            // Payment terms
            $table->string('payment_terms')->nullable()->comment('e.g., Net 30, Net 60');
            $table->string('currency', 3)->default('LAK');

            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();

            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['is_active', 'is_verified']);
            $table->index('vendor_code');
            $table->index('rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};
