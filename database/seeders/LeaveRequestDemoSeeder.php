<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\LeaveType;
use Carbon\Carbon;

class LeaveRequestDemoSeeder extends Seeder
{
    public function run(): void
    {
        // Create some demo leave types if they don't exist
        $leaveTypes = [
            ['name' => 'Annual Leave', 'description' => 'Yearly vacation leave', 'days_allowed' => 21, 'is_paid' => true, 'requires_approval' => true, 'status' => 'active'],
            ['name' => 'Sick Leave', 'description' => 'Medical leave', 'days_allowed' => 14, 'is_paid' => true, 'requires_approval' => true, 'status' => 'active'],
            ['name' => 'Personal Leave', 'description' => 'Personal time off', 'days_allowed' => 5, 'is_paid' => false, 'requires_approval' => true, 'status' => 'active'],
            ['name' => 'Maternity Leave', 'description' => 'Maternity leave', 'days_allowed' => 90, 'is_paid' => true, 'requires_approval' => true, 'status' => 'active'],
        ];

        foreach ($leaveTypes as $type) {
            LeaveType::firstOrCreate(['name' => $type['name']], $type);
        }

        $employees = Employee::take(10)->get();
        $leaveTypes = LeaveType::all();

        if ($employees->count() > 0 && $leaveTypes->count() > 0) {
            // Create leave requests with different statuses for testing
            $statuses = ['pending_manager', 'pending_admin', 'approved', 'rejected'];
            
            foreach ($employees as $index => $employee) {
                for ($i = 0; $i < 3; $i++) {
                    $status = $statuses[$i % count($statuses)];
                    $startDate = Carbon::now()->addDays(rand(1, 30));
                    $endDate = $startDate->copy()->addDays(rand(1, 5));
                    
                    $leaveRequest = LeaveRequest::create([
                        'employee_id' => $employee->id,
                        'leave_type_id' => $leaveTypes->random()->id,
                        'start_date' => $startDate,
                        'end_date' => $endDate,
                        'days_requested' => $startDate->diffInDays($endDate) + 1,
                        'reason' => "Demo leave request for testing approval workflow - " . ($i + 1),
                        'approval_status' => $status,
                    ]);

                    // Add some approval data for testing
                    if ($status === 'pending_admin') {
                        $leaveRequest->update([
                            'manager_approved_by' => Employee::first()->id,
                            'manager_approved_at' => now()->subDays(1),
                            'manager_comments' => 'Approved by manager for demo purposes'
                        ]);
                    } elseif ($status === 'approved') {
                        $leaveRequest->update([
                            'manager_approved_by' => Employee::first()->id,
                            'manager_approved_at' => now()->subDays(2),
                            'manager_comments' => 'Approved by manager',
                            'admin_approved_by' => Employee::first()->id,
                            'admin_approved_at' => now()->subDays(1),
                            'admin_comments' => 'Final approval granted'
                        ]);
                    } elseif ($status === 'rejected') {
                        $leaveRequest->update([
                            'rejected_by' => Employee::first()->id,
                            'rejected_at' => now()->subDays(1),
                            'rejection_reason' => 'Demo rejection for testing purposes'
                        ]);
                    }
                }
            }

            echo "Created demo leave requests with various approval statuses\n";
        } else {
            echo "No employees or leave types found to create demo data\n";
        }
    }
}