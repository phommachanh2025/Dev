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
        // ກວດສອບ ແລະ ສ້າງ Table 'reports'
        if (!Schema::hasTable('reports')) {
            Schema::create('reports', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->string('name');
                $table->string('type'); // payroll, attendance, recruitment, settlement
                $table->json('filters')->nullable();
                $table->json('columns')->nullable();
                $table->string('format')->default('pdf'); // pdf, excel, csv
                $table->string('file_path')->nullable();
                $table->enum('status', ['pending', 'processing', 'completed', 'failed'])->default('pending');
                $table->text('error_message')->nullable();
                $table->timestamp('generated_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('set null');
                $table->foreign('created_by')->references('id')->on('users')->onDelete('set null');
            });
        }

        // ກວດສອບ ແລະ ສ້າງ Table 'backups'
        if (!Schema::hasTable('backups')) {
            Schema::create('backups', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable();
                $table->string('name');
                $table->string('type'); // database, files, full
                $table->string('file_path');
                $table->unsignedBigInteger('size_bytes')->default(0);
                $table->string('status')->default('completed');
                $table->boolean('is_automated')->default(true);
                $table->boolean('is_verified')->default(false);
                $table->timestamp('verified_at')->nullable();
                $table->timestamps();
                $table->softDeletes();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            });
        }

        // ກວດສອບ ແລະ ສ້າງ Table 'backup_schedules'
        if (!Schema::hasTable('backup_schedules')) {
            Schema::create('backup_schedules', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tenant_id')->nullable();
                $table->string('name');
                $table->string('frequency'); // daily, weekly, monthly
                $table->time('scheduled_time');
                $table->string('type'); // database, files, full
                $table->integer('retention_days')->default(30);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->foreign('tenant_id')->references('id')->on('tenants')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ລຶບຕາມລຳດັບ (ລຶບ Table ທີ່ມີ Foreign Key ກ່ອນ)
        Schema::dropIfExists('backup_schedules');
        Schema::dropIfExists('backups');
        Schema::dropIfExists('reports');
    }
};