<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveType;

class LeaveTypeSeeder extends Seeder
{
    public function run()
    {
        $leaveTypes = [
            [
                'name' => 'Annual Leave',
                'description' => 'Paid annual vacation leave',
                'days_per_year' => 21,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_forward' => true,
                'is_active' => true,
            ],
            [
                'name' => 'Sick Leave',
                'description' => 'Medical leave for illness or injury',
                'days_per_year' => 10,
                'is_paid' => true,
                'requires_approval' => false,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Emergency Leave',
                'description' => 'Urgent personal or family emergency',
                'days_per_year' => 5,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Maternity Leave',
                'description' => 'Maternity leave for new mothers',
                'days_per_year' => 90,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Paternity Leave',
                'description' => 'Paternity leave for new fathers',
                'days_per_year' => 7,
                'is_paid' => true,
                'requires_approval' => true,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Personal Leave',
                'description' => 'Personal time off for various reasons',
                'days_per_year' => 3,
                'is_paid' => false,
                'requires_approval' => true,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Study Leave',
                'description' => 'Educational or training purposes',
                'days_per_year' => 5,
                'is_paid' => false,
                'requires_approval' => true,
                'carry_forward' => false,
                'is_active' => true,
            ],
            [
                'name' => 'Bereavement Leave',
                'description' => 'Leave for death in family',
                'days_per_year' => 3,
                'is_paid' => true,
                'requires_approval' => false,
                'carry_forward' => false,
                'is_active' => true,
            ]
        ];

        foreach ($leaveTypes as $leaveType) {
            LeaveType::create($leaveType);
        }
    }
}