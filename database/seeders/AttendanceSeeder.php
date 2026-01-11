<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run()
    {
        $employees = Employee::with('department')->get();

        if ($employees->isEmpty()) {
            $this->command->warn('Please seed employees first.');
            return;
        }

        // Define work patterns based on job roles
        $workPatterns = [
            'HR Manager' => [
                'regular_start' => '08:00',
                'regular_end' => '17:30',
                'late_probability' => 0.05, // 5% chance of being late
                'absent_probability' => 0.03, // 3% chance of absence
                'overtime_probability' => 0.8, // 80% chance of overtime
            ],
            'Senior Developer' => [
                'regular_start' => '09:00',
                'regular_end' => '18:30',
                'late_probability' => 0.15,
                'absent_probability' => 0.08,
                'overtime_probability' => 0.7,
            ],
            'UI/UX Designer' => [
                'regular_start' => '09:30',
                'regular_end' => '18:00',
                'late_probability' => 0.2,
                'absent_probability' => 0.1,
                'overtime_probability' => 0.5,
            ],
            'System Administrator' => [
                'regular_start' => '08:30',
                'regular_end' => '17:30',
                'late_probability' => 0.1,
                'absent_probability' => 0.05,
                'overtime_probability' => 0.6,
            ],
            'HR Specialist' => [
                'regular_start' => '08:30',
                'regular_end' => '17:00',
                'late_probability' => 0.12,
                'absent_probability' => 0.07,
                'overtime_probability' => 0.4,
            ],
            'Recruitment Officer' => [
                'regular_start' => '08:30',
                'regular_end' => '17:00',
                'late_probability' => 0.15,
                'absent_probability' => 0.08,
                'overtime_probability' => 0.3,
            ],
            'Financial Analyst' => [
                'regular_start' => '08:00',
                'regular_end' => '17:30',
                'late_probability' => 0.08,
                'absent_probability' => 0.05,
                'overtime_probability' => 0.6,
            ],
            'Accounts Payable' => [
                'regular_start' => '08:00',
                'regular_end' => '17:00',
                'late_probability' => 0.1,
                'absent_probability' => 0.06,
                'overtime_probability' => 0.4,
            ],
            'Office Manager' => [
                'regular_start' => '08:00',
                'regular_end' => '17:00',
                'late_probability' => 0.05,
                'absent_probability' => 0.04,
                'overtime_probability' => 0.5,
            ],
            'Marketing Coordinator' => [
                'regular_start' => '09:00',
                'regular_end' => '18:00',
                'late_probability' => 0.18,
                'absent_probability' => 0.1,
                'overtime_probability' => 0.4,
            ],
            'IT Specialist' => [
                'regular_start' => '08:30',
                'regular_end' => '17:30',
                'late_probability' => 0.12,
                'absent_probability' => 0.07,
                'overtime_probability' => 0.6,
            ],
            'Accountant' => [
                'regular_start' => '08:00',
                'regular_end' => '17:00',
                'late_probability' => 0.08,
                'absent_probability' => 0.05,
                'overtime_probability' => 0.5,
            ],
            'Default' => [
                'regular_start' => '09:00',
                'regular_end' => '18:00',
                'late_probability' => 0.15,
                'absent_probability' => 0.08,
                'overtime_probability' => 0.4,
            ]
        ];

        // Generate attendance for the last 15 days
        $startDate = Carbon::now()->subDays(14);
        $endDate = Carbon::now();

        $attendanceRecords = [];

        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            // Skip weekends for regular attendance
            if ($date->isWeekend()) {
                continue;
            }

            foreach ($employees as $employee) {
                // Get work pattern for this employee's job title
                $jobTitle = $employee->job_title ?? 'Default';
                $pattern = $workPatterns[$jobTitle] ?? $workPatterns['Default'];

                // Determine attendance status
                $status = $this->determineAttendanceStatus($pattern, $date);

                if ($status === 'absent') {
                    $attendanceRecords[] = [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date->format('Y-m-d'),
                        'check_in_time' => null,
                        'check_out_time' => null,
                        'break_start_time' => null,
                        'break_end_time' => null,
                        'total_hours' => 0,
                        'overtime_hours' => 0,
                        'status' => 'absent',
                        'notes' => $this->getAbsentReason(),
                        'location' => null,
                        'created_at' => $date->format('Y-m-d H:i:s'),
                        'updated_at' => $date->format('Y-m-d H:i:s'),
                    ];
                    continue;
                }

                // Generate check-in time
                $checkInTime = $this->generateCheckInTime($pattern, $status);
                $checkOutTime = $this->generateCheckOutTime($pattern, $checkInTime, $employee);

                // Calculate break times
                $breakTimes = $this->generateBreakTimes($checkInTime, $checkOutTime);

                // Calculate total hours
                $totalHours = $this->calculateTotalHours($checkInTime, $checkOutTime, $breakTimes);
                $overtimeHours = max(0, $totalHours - 8);

                $attendanceRecords[] = [
                    'employee_id' => $employee->id,
                    'attendance_date' => $date->format('Y-m-d'),
                    'check_in_time' => $checkInTime,
                    'check_out_time' => $checkOutTime,
                    'break_start_time' => $breakTimes['start'],
                    'break_end_time' => $breakTimes['end'],
                    'total_hours' => $totalHours,
                    'overtime_hours' => $overtimeHours,
                    'status' => $status,
                    'notes' => $this->generateNotes($status, $employee),
                    'location' => $this->generateLocation($employee),
                    'created_at' => $date->format('Y-m-d H:i:s'),
                    'updated_at' => $date->format('Y-m-d H:i:s'),
                ];
            }
        }

        // Insert in chunks to avoid memory issues
        foreach (array_chunk($attendanceRecords, 50) as $chunk) {
            Attendance::insert($chunk);
        }

        $this->command->info('Created ' . count($attendanceRecords) . ' attendance records for ' . $employees->count() . ' employees over 15 working days.');
    }

    private function determineAttendanceStatus($pattern, $date)
    {
        // Higher absence rate on Mondays and Fridays
        $absentMultiplier = ($date->isMonday() || $date->isFriday()) ? 1.5 : 1.0;
        
        if (mt_rand(1, 100) <= ($pattern['absent_probability'] * 100 * $absentMultiplier)) {
            return 'absent';
        }

        if (mt_rand(1, 100) <= ($pattern['late_probability'] * 100)) {
            return 'late';
        }

        return 'present';
    }

    private function generateCheckInTime($pattern, $status)
    {
        $baseTime = Carbon::createFromFormat('H:i', $pattern['regular_start']);
        
        if ($status === 'late') {
            // Late by 15-60 minutes
            $baseTime->addMinutes(mt_rand(15, 60));
        } else {
            // Early or on time (±15 minutes)
            $baseTime->addMinutes(mt_rand(-15, 15));
        }

        return $baseTime->format('H:i:s');
    }

    private function generateCheckOutTime($pattern, $checkInTime, $employee)
    {
        $baseEndTime = Carbon::createFromFormat('H:i', $pattern['regular_end']);
        $checkIn = Carbon::createFromFormat('H:i:s', $checkInTime);
        
        // Ensure minimum 6 hours work
        $minCheckOut = $checkIn->copy()->addHours(6);
        if ($baseEndTime->lt($minCheckOut)) {
            $baseEndTime = $minCheckOut;
        }

        // Senior roles tend to work longer
        $seniorRoles = ['HR Manager', 'Senior Developer', 'System Administrator', 'Financial Analyst', 'Office Manager'];
        if (in_array($employee->job_title, $seniorRoles)) {
            if (mt_rand(1, 100) <= ($pattern['overtime_probability'] * 100)) {
                $baseEndTime->addMinutes(mt_rand(30, 180)); // 30min to 3 hours overtime
            }
        } else {
            // Regular employees still have chance for overtime but less likely
            if (mt_rand(1, 100) <= ($pattern['overtime_probability'] * 100)) {
                $baseEndTime->addMinutes(mt_rand(15, 90)); // 15min to 1.5 hours overtime
            }
        }

        // Random variation (±30 minutes)
        $baseEndTime->addMinutes(mt_rand(-30, 30));

        return $baseEndTime->format('H:i:s');
    }

    private function generateBreakTimes($checkInTime, $checkOutTime)
    {
        $checkIn = Carbon::createFromFormat('H:i:s', $checkInTime);
        $checkOut = Carbon::createFromFormat('H:i:s', $checkOutTime);
        
        // Calculate work duration
        $workMinutes = $checkOut->diffInMinutes($checkIn);
        
        if ($workMinutes < 360) { // Less than 6 hours, no break
            return ['start' => null, 'end' => null];
        }

        // Break usually around noon (11:30 - 13:30)
        $breakStart = $checkIn->copy()->addHours(3)->addMinutes(mt_rand(-30, 60));
        
        // Ensure break is not too close to check-out
        if ($breakStart->addHour()->gte($checkOut)) {
            $breakStart = $checkOut->copy()->subHours(2);
        }

        // Break duration: 30-90 minutes
        $breakEnd = $breakStart->copy()->addMinutes(mt_rand(30, 90));

        return [
            'start' => $breakStart->format('H:i:s'),
            'end' => $breakEnd->format('H:i:s')
        ];
    }

    private function calculateTotalHours($checkInTime, $checkOutTime, $breakTimes)
    {
        $checkIn = Carbon::createFromFormat('H:i:s', $checkInTime);
        $checkOut = Carbon::createFromFormat('H:i:s', $checkOutTime);
        
        $totalMinutes = $checkOut->diffInMinutes($checkIn);
        
        // Subtract break time if exists
        if ($breakTimes['start'] && $breakTimes['end']) {
            $breakStart = Carbon::createFromFormat('H:i:s', $breakTimes['start']);
            $breakEnd = Carbon::createFromFormat('H:i:s', $breakTimes['end']);
            $breakMinutes = $breakEnd->diffInMinutes($breakStart);
            $totalMinutes -= $breakMinutes;
        }

        return round($totalMinutes / 60, 2);
    }

    private function getAbsentReason()
    {
        $reasons = [
            'Sick leave',
            'Personal emergency',
            'Medical appointment',
            'Family emergency',
            'Transportation issues',
            'Unexcused absence'
        ];

        return $reasons[array_rand($reasons)];
    }

    private function generateNotes($status, $employee)
    {
        if ($status === 'late') {
            $lateReasons = [
                'Traffic jam',
                'Public transport delay',
                'Personal appointment',
                'Family emergency',
                'Overslept',
            ];
            return 'Late arrival: ' . $lateReasons[array_rand($lateReasons)];
        }

        // Notes based on specific job titles
        $jobNotes = [
            'HR Manager' => [
                'Board meeting',
                'Policy review session',
                'Employee interviews',
                'Strategic HR planning',
                'Department head meeting',
            ],
            'Senior Developer' => [
                'Code architecture review',
                'Technical lead meeting',
                'Sprint planning',
                'Performance optimization',
                'System design session',
            ],
            'UI/UX Designer' => [
                'Design review',
                'Client mockup presentation',
                'User research analysis',
                'Design system update',
                'Creative brainstorming',
            ],
            'System Administrator' => [
                'Server maintenance',
                'Security audit',
                'System backup monitoring',
                'Network optimization',
                'Infrastructure planning',
            ],
            'HR Specialist' => [
                'Employee onboarding',
                'Training coordination',
                'HR documentation',
                'Employee relations',
                'Compliance review',
            ],
            'Recruitment Officer' => [
                'Candidate interviews',
                'Job posting updates',
                'Recruitment planning',
                'Reference checking',
                'Talent sourcing',
            ],
            'Financial Analyst' => [
                'Financial reporting',
                'Budget analysis',
                'Cost optimization',
                'Financial modeling',
                'Investment review',
            ],
            'Accounts Payable' => [
                'Invoice processing',
                'Payment verification',
                'Vendor communication',
                'Account reconciliation',
                'Financial documentation',
            ],
            'Office Manager' => [
                'Office coordination',
                'Vendor management',
                'Administrative planning',
                'Facility management',
                'Office supply coordination',
            ],
            'Marketing Coordinator' => [
                'Campaign planning',
                'Content creation',
                'Market research',
                'Social media management',
                'Brand coordination',
            ],
            'IT Specialist' => [
                'Technical support',
                'System troubleshooting',
                'Software installation',
                'IT maintenance',
                'User training',
            ],
            'Accountant' => [
                'Financial statements',
                'Tax preparation',
                'Audit support',
                'Bookkeeping review',
                'Financial analysis',
            ],
        ];

        if (isset($jobNotes[$employee->job_title])) {
            return $jobNotes[$employee->job_title][array_rand($jobNotes[$employee->job_title])];
        }

        return null; // Regular attendance, no special notes
    }

    private function generateLocation($employee)
    {
        $locations = [
            'Main Office',
            'Office Floor ' . mt_rand(1, 5),
            'Conference Room A',
            'Conference Room B',
            'Development Lab',
            'Client Site',
        ];

        // Job-specific location preferences
        $locationPreferences = [
            'HR Manager' => ['Conference Room A', 'Executive Office', 'Board Room'],
            'Senior Developer' => ['Development Lab', 'Tech Hub', 'Innovation Center'],
            'UI/UX Designer' => ['Design Studio', 'Creative Lab', 'Development Lab'],
            'System Administrator' => ['Server Room', 'IT Department', 'Technical Center'],
            'HR Specialist' => ['HR Office', 'Meeting Room', 'Training Room'],
            'Recruitment Officer' => ['HR Office', 'Interview Room', 'Meeting Room'],
            'Financial Analyst' => ['Finance Office', 'Conference Room B', 'Analysis Room'],
            'Accounts Payable' => ['Finance Office', 'Accounting Department', 'Main Office'],
            'Office Manager' => ['Main Office', 'Administrative Office', 'Conference Room A'],
            'Marketing Coordinator' => ['Marketing Office', 'Creative Lab', 'Conference Room C'],
            'IT Specialist' => ['IT Department', 'Technical Center', 'Main Office'],
            'Accountant' => ['Accounting Department', 'Finance Office', 'Main Office'],
        ];

        // 40% chance to use job-specific location
        if (isset($locationPreferences[$employee->job_title]) && mt_rand(1, 100) <= 40) {
            $jobLocations = $locationPreferences[$employee->job_title];
            return $jobLocations[array_rand($jobLocations)];
        }

        return $locations[array_rand($locations)];
    }
}