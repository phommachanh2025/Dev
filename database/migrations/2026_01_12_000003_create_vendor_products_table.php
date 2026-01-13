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
        Schema::create('vendor_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vendor_id')->constrained()->cascadeOnDelete();
            $table->string('product_code')->nullable();
            $table->string('product_name');
            $table->string('product_name_lo')->nullable();
            $table->text('description')->nullable();
            $table->string('unit_of_measure')->default('ຫົວໜ່ວຍ');
            $table->decimal('unit_price', 15, 2);
            $table->string('currency', 3)->default('LAK');
            $table->string('category')->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();

            $table->index(['vendor_id', 'is_available']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_products');
    }
};
