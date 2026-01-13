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
        Schema::create('warehouse_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warehouse_id')->constrained('warehouses')->onDelete('cascade');
            $table->string('code')->unique(); // WH0001-A-01-05-03
            $table->string('name'); // A-01-05-03
            $table->string('zone')->nullable(); // A, B, C
            $table->string('aisle')->nullable(); // 01, 02, 03
            $table->string('rack')->nullable(); // 01, 02, 03
            $table->string('level')->nullable(); // 01, 02, 03
            $table->text('description')->nullable();
            $table->decimal('capacity', 10, 2)->nullable()->comment('Weight in KG or Volume in M3');
            $table->string('capacity_unit')->default('kg'); // kg, m3, pallet
            $table->decimal('current_stock', 10, 2)->default(0);
            $table->enum('status', ['active', 'inactive', 'maintenance', 'full'])->default('active');
            $table->boolean('is_pickable')->default(true);
            $table->boolean('is_receivable')->default(true);
            $table->string('barcode')->nullable()->unique();
            $table->json('dimensions')->nullable()->comment('length, width, height');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['warehouse_id', 'status']);
            $table->index('zone');
            $table->index('code');
            $table->index('barcode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('warehouse_locations');
    }
};
