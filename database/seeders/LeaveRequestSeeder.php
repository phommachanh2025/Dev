<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\LeaveRequest;
use App\Models\Employee;
use App\Models\LeaveType;
use Carbon\Carbon;

class LeaveRequestSeeder extends Seeder
{
    public function run()
    {
        $employees = Employee::all();
        $leaveTypes = LeaveType::all();

        if ($employees->isEmpty() || $leaveTypes->isEmpty()) {
            $this->command->warn('Please seed employees and leave types first.');
            return;
        }

        $statuses = ['pending', 'approved', 'rejected'];
        $reasons = [
            'Family vacation',
            'Personal medical appointment',
            'Wedding ceremony',
            'Family emergency',
            'Annual holiday trip',
            'Medical treatment',
            'Personal matters',
            'Child care responsibilities',
            'Educational workshop',
            'Religious observance',
            'Home renovation',
            'Vehicle maintenance',
            'Government business',
            'Health checkup',
            'Family celebration'
        ];

        // Job-specific leave patterns and preferences
        $jobLeavePatterns = [
            'HR Manager' => [
                'preferred_types' => ['Annual Leave', 'Sick Leave'],
                'typical_duration' => [3, 7],
                'approval_rate' => 0.9,
                'peak_months' => [6, 7, 12]
            ],
            'Senior Developer' => [
                'preferred_types' => ['Annual Leave', 'Personal Leave'],
                'typical_duration' => [2, 5],
                'approval_rate' => 0.85,
                'peak_months' => [8, 9, 10]
            ],
            'UI/UX Designer' => [
                'preferred_types' => ['Annual Leave', 'Personal Leave'],
                'typical_duration' => [1, 4],
                'approval_rate' => 0.8,
                'peak_months' => [4, 5, 11]
            ],
            'System Administrator' => [
                'preferred_types' => ['Sick Leave', 'Emergency Leave'],
                'typical_duration' => [1, 3],
                'approval_rate' => 0.95,
                'peak_months' => [2, 3, 9]
            ],
            'HR Specialist' => [
                'preferred_types' => ['Annual Leave', 'Maternity Leave'],
                'typical_duration' => [2, 14],
                'approval_rate' => 0.9,
                'peak_months' => [1, 6, 12]
            ]
        ];

        $additionalReasons = [
            'HR Manager' => ['Company training', 'HR conference', 'Policy development'],
            'Senior Developer' => ['Tech conference', 'Code review', 'System deployment'],
            'UI/UX Designer' => ['Design workshop', 'Client presentation', 'Creative retreat'],
            'System Administrator' => ['System maintenance', 'Infrastructure upgrade', 'Emergency response'],
            'HR Specialist' => ['Employee orientation', 'Recruitment activity', 'Performance review']
        ];

        // Generate leave requests for each employee with job-specific patterns
        foreach ($employees as $employee) {
            $jobPattern = $jobLeavePatterns[$employee->job_title] ?? $jobLeavePatterns['HR Specialist'];
            $numRequests = rand(2, 4); // 2-4 requests per employee
            
            for ($i = 0; $i < $numRequests; $i++) {
                // Select leave type based on job preferences
                $preferredTypes = $jobPattern['preferred_types'];
                $availableTypes = $leaveTypes->filter(function($type) use ($preferredTypes) {
                    return in_array($type->name, $preferredTypes);
                });
                
                $leaveType = $availableTypes->isNotEmpty() ? $availableTypes->random() : $leaveTypes->random();
                
                // Determine approval status based on job pattern
                $rand = mt_rand(1, 100) / 100;
                if ($rand <= $jobPattern['approval_rate']) {
                    $status = 'approved';
                } elseif ($rand <= $jobPattern['approval_rate'] + 0.05) {
                    $status = 'rejected';
                } else {
                    $status = 'pending';
                }
                
                // Generate dates with job-specific peak months preference
                $peakMonths = $jobPattern['peak_months'];
                $preferPeakMonth = mt_rand(1, 100) <= 60; // 60% chance to prefer peak months
                
                if ($preferPeakMonth && !empty($peakMonths)) {
                    $targetMonth = $peakMonths[array_rand($peakMonths)];
                    $startDate = Carbon::now()->setMonth($targetMonth)->setDay(rand(1, 28));
                    if ($startDate->isPast() && $startDate->diffInMonths(now()) > 6) {
                        $startDate->addYear();
                    }
                } else {
                    $startDate = Carbon::now()->subMonths(6)->addDays(rand(0, 365));
                }
                
                // Duration based on job pattern and leave type
                $minDays = $jobPattern['typical_duration'][0];
                $maxDays = min($jobPattern['typical_duration'][1], $leaveType->days_per_year ?? 5);
                $duration = rand($minDays, $maxDays);
                
                $endDate = (clone $startDate)->addDays($duration - 1);
                
                // Select reason based on job or general reasons
                $jobReasons = $additionalReasons[$employee->job_title] ?? [];
                $allReasons = array_merge($reasons, $jobReasons);
                $selectedReason = $allReasons[array_rand($allReasons)];
                
                $leaveRequest = [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => $endDate->format('Y-m-d'),
                    'days_requested' => $duration,
                    'reason' => $selectedReason,
                    'status' => $status,
                    'created_at' => $startDate->copy()->subDays(rand(3, 14)),
                    'updated_at' => Carbon::now()->subDays(rand(0, 5)),
                ];

                // Add approval details for non-pending requests
                if ($status !== 'pending') {
                    $approvers = $employees->where('job_title', 'HR Manager')->first() 
                               ?? $employees->where('id', '!=', $employee->id)->random();
                    $leaveRequest['approved_by'] = $approvers->id;
                    $leaveRequest['approved_at'] = $startDate->copy()->subDays(rand(1, 7));
                    
                    if ($status === 'rejected') {
                        $rejectionReasons = [
                            'Peak business period - insufficient coverage',
                            'Annual leave quota exceeded',
                            'Insufficient advance notice provided',
                            'Conflicting team member leave requests',
                            'Critical project deadline approaching'
                        ];
                        $leaveRequest['rejection_reason'] = $rejectionReasons[array_rand($rejectionReasons)];
                    }
                }

                LeaveRequest::create($leaveRequest);
            }
        }

        // Count total records created
        $totalRecords = LeaveRequest::count();
        $this->command->info("Created {$totalRecords} leave request records with job-specific patterns.");
    }
}