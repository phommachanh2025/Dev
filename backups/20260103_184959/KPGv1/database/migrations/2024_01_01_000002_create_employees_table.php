<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('employee_code')->unique();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('phone');
            $table->string('email')->nullable();
            $table->text('address');
            $table->string('province');
            $table->string('district')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->string('national_id')->unique()->nullable();
            $table->string('passport_number')->nullable();
            $table->enum('marital_status', ['single', 'married', 'divorced', 'widowed'])->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_phone')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->date('hire_date');
            $table->date('probation_end_date')->nullable();
            $table->enum('employment_type', ['permanent', 'contract', 'part_time', 'intern', 'consultant'])->default('permanent');
            $table->string('job_title');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->decimal('salary_amount', 12, 2)->nullable();
            $table->enum('salary_currency', ['LAK', 'USD', 'THB'])->default('LAK');
            $table->string('bank_account_number')->nullable();
            $table->string('bank_name')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('social_security_number')->nullable();
            $table->enum('status', ['active', 'inactive', 'terminated', 'resigned', 'on_leave'])->default('active');
            $table->date('termination_date')->nullable();
            $table->text('termination_reason')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('employee_code');
            $table->index('status');
            $table->index('department_id');
            $table->index('manager_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('department_id')->references('id')->on('departments')->onDelete('set null');
            $table->foreign('manager_id')->references('id')->on('employees')->onDelete('set null');
        });
    }

   /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // ຂັ້ນຕອນທີ 1: ປິດການກວດສອບ Foreign Key Constraints
        Schema::disableForeignKeyConstraints();

        // ຂັ້ນຕອນທີ 2: ລຶບຕາຕະລາງ
        Schema::dropIfExists('employees');

        // ຂັ້ນຕອນທີ 3: ເປີດການກວດສອບ Foreign Key Constraints ຄືນໃໝ່
        Schema::enableForeignKeyConstraints();
    }
};