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
        // Add indexes using raw SQL with IF NOT EXISTS logic
        $indexes = [
            // Employees
            "CREATE INDEX IF NOT EXISTS employees_email_index ON employees(email)",
            "CREATE INDEX IF NOT EXISTS employees_status_index ON employees(status)",
            "CREATE INDEX IF NOT EXISTS employees_hire_date_index ON employees(hire_date)",
            "CREATE INDEX IF NOT EXISTS employees_department_status_idx ON employees(department_id, status)",

            // Assets
            "CREATE INDEX IF NOT EXISTS assets_asset_number_index ON assets(asset_number)",
            "CREATE INDEX IF NOT EXISTS assets_serial_number_index ON assets(serial_number)",
            "CREATE INDEX IF NOT EXISTS assets_status_condition_idx ON assets(status, condition)",
            "CREATE INDEX IF NOT EXISTS assets_purchase_date_index ON assets(purchase_date)",

            // Attendance
            "CREATE INDEX IF NOT EXISTS attendance_date_index ON attendance(attendance_date)",
            "CREATE INDEX IF NOT EXISTS attendance_emp_date_idx ON attendance(employee_id, attendance_date)",

            // Leave Requests
            "CREATE INDEX IF NOT EXISTS leave_requests_status_index ON leave_requests(status)",
            "CREATE INDEX IF NOT EXISTS leave_emp_status_idx ON leave_requests(employee_id, status)",
            "CREATE INDEX IF NOT EXISTS leave_date_range_idx ON leave_requests(start_date, end_date)",

            // Performance Reviews
            "CREATE INDEX IF NOT EXISTS perf_reviews_status_index ON performance_reviews(status)",
            "CREATE INDEX IF NOT EXISTS perf_review_period_index ON performance_reviews(review_period_end)",
            "CREATE INDEX IF NOT EXISTS perf_emp_status_idx ON performance_reviews(employee_id, status)",
        ];

        foreach ($indexes as $sql) {
            try {
                \DB::statement($sql);
            } catch (\Exception $e) {
                // Index already exists, continue
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropIndex(['employee_code']);
            $table->dropIndex(['email']);
            $table->dropIndex(['status']);
            $table->dropIndex(['hire_date']);
            $table->dropIndex(['department_id', 'status']);
        });

        Schema::table('assets', function (Blueprint $table) {
            $table->dropIndex(['asset_number']);
            $table->dropIndex(['serial_number']);
            $table->dropIndex(['status', 'condition']);
            $table->dropIndex(['purchase_date']);
        });

        Schema::table('attendance', function (Blueprint $table) {
            $table->dropIndex(['attendance_date']);
            $table->dropIndex(['employee_id', 'attendance_date']);
        });

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['employee_id', 'status']);
            $table->dropIndex(['start_date', 'end_date']);
        });

        Schema::table('performance_reviews', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropIndex(['review_period_end']);
            $table->dropIndex(['employee_id', 'status']);
        });
    }
};
