<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\User;
use Carbon\Carbon;

class PayrollSeeder extends Seeder
{
    public function run()
    {
        $employees = Employee::with('department')->get();
        $users = User::all();

        if ($employees->isEmpty()) {
            $this->command->warn('Please seed employees first.');
            return;
        }

        // Define salary scales and benefits based on job roles
        $jobBenefits = [
            'HR Manager' => [
                'overtime_multiplier' => 1.5,
                'bonus_probability' => 0.8,
                'bonus_range' => [2000000, 5000000],
                'allowances' => [
                    'transportation' => 500000,
                    'meal' => 300000,
                    'communication' => 200000,
                    'management' => 800000,
                ],
                'tax_rate' => 0.08, // 8% tax for management
                'social_security_rate' => 0.045,
            ],
            'Senior Developer' => [
                'overtime_multiplier' => 1.7,
                'bonus_probability' => 0.7,
                'bonus_range' => [1500000, 4000000],
                'allowances' => [
                    'transportation' => 400000,
                    'meal' => 250000,
                    'technical' => 600000,
                ],
                'tax_rate' => 0.07,
                'social_security_rate' => 0.045,
            ],
            'UI/UX Designer' => [
                'overtime_multiplier' => 1.4,
                'bonus_probability' => 0.6,
                'bonus_range' => [800000, 2500000],
                'allowances' => [
                    'transportation' => 350000,
                    'meal' => 200000,
                    'creative' => 400000,
                ],
                'tax_rate' => 0.06,
                'social_security_rate' => 0.045,
            ],
            'System Administrator' => [
                'overtime_multiplier' => 1.6,
                'bonus_probability' => 0.65,
                'bonus_range' => [1000000, 3000000],
                'allowances' => [
                    'transportation' => 400000,
                    'meal' => 250000,
                    'technical' => 500000,
                ],
                'tax_rate' => 0.06,
                'social_security_rate' => 0.045,
            ],
            'HR Specialist' => [
                'overtime_multiplier' => 1.3,
                'bonus_probability' => 0.5,
                'bonus_range' => [600000, 2000000],
                'allowances' => [
                    'transportation' => 300000,
                    'meal' => 200000,
                ],
                'tax_rate' => 0.05,
                'social_security_rate' => 0.045,
            ],
            'Recruitment Officer' => [
                'overtime_multiplier' => 1.3,
                'bonus_probability' => 0.55,
                'bonus_range' => [500000, 1800000],
                'allowances' => [
                    'transportation' => 300000,
                    'meal' => 180000,
                    'recruitment' => 200000,
                ],
                'tax_rate' => 0.05,
                'social_security_rate' => 0.045,
            ],
            'Financial Analyst' => [
                'overtime_multiplier' => 1.4,
                'bonus_probability' => 0.7,
                'bonus_range' => [1000000, 3500000],
                'allowances' => [
                    'transportation' => 350000,
                    'meal' => 220000,
                    'professional' => 400000,
                ],
                'tax_rate' => 0.06,
                'social_security_rate' => 0.045,
            ],
            'Accounts Payable' => [
                'overtime_multiplier' => 1.2,
                'bonus_probability' => 0.4,
                'bonus_range' => [400000, 1500000],
                'allowances' => [
                    'transportation' => 250000,
                    'meal' => 150000,
                ],
                'tax_rate' => 0.04,
                'social_security_rate' => 0.045,
            ],
            'Office Manager' => [
                'overtime_multiplier' => 1.3,
                'bonus_probability' => 0.6,
                'bonus_range' => [800000, 2800000],
                'allowances' => [
                    'transportation' => 400000,
                    'meal' => 250000,
                    'management' => 300000,
                ],
                'tax_rate' => 0.06,
                'social_security_rate' => 0.045,
            ],
            'Marketing Coordinator' => [
                'overtime_multiplier' => 1.3,
                'bonus_probability' => 0.55,
                'bonus_range' => [600000, 2200000],
                'allowances' => [
                    'transportation' => 300000,
                    'meal' => 200000,
                    'marketing' => 300000,
                ],
                'tax_rate' => 0.05,
                'social_security_rate' => 0.045,
            ],
            'IT Specialist' => [
                'overtime_multiplier' => 1.5,
                'bonus_probability' => 0.6,
                'bonus_range' => [800000, 2500000],
                'allowances' => [
                    'transportation' => 350000,
                    'meal' => 200000,
                    'technical' => 400000,
                ],
                'tax_rate' => 0.06,
                'social_security_rate' => 0.045,
            ],
            'Accountant' => [
                'overtime_multiplier' => 1.3,
                'bonus_probability' => 0.5,
                'bonus_range' => [600000, 2000000],
                'allowances' => [
                    'transportation' => 300000,
                    'meal' => 180000,
                ],
                'tax_rate' => 0.05,
                'social_security_rate' => 0.045,
            ],
        ];

        // Generate payroll for current month and previous month
        $currentMonth = Carbon::now();
        $previousMonth = Carbon::now()->subMonth();
        
        $periods = [
            [
                'start' => $previousMonth->copy()->startOfMonth(),
                'end' => $previousMonth->copy()->endOfMonth(),
                'status_distribution' => ['paid' => 0.8, 'approved' => 0.15, 'draft' => 0.05]
            ],
            [
                'start' => $currentMonth->copy()->startOfMonth(),
                'end' => $currentMonth->copy()->endOfMonth(),
                'status_distribution' => ['approved' => 0.4, 'draft' => 0.6, 'paid' => 0.0]
            ]
        ];

        $payrollRecords = [];
        $recordCount = 0;

        foreach ($periods as $period) {
            foreach ($employees as $employee) {
                $jobTitle = $employee->job_title;
                $benefits = $jobBenefits[$jobTitle] ?? $jobBenefits['Accountant'];
                
                // Base salary from employee record
                $basicSalary = $employee->salary_amount ?? 8000000;
                
                // Calculate overtime (based on attendance data simulation)
                $overtimeHours = $this->calculateOvertimeHours($employee, $benefits);
                $overtimeAmount = $overtimeHours * ($basicSalary / 173.33) * $benefits['overtime_multiplier']; // 173.33 hours per month
                
                // Calculate bonus
                $bonusAmount = 0;
                if (mt_rand(1, 100) <= ($benefits['bonus_probability'] * 100)) {
                    $bonusAmount = mt_rand($benefits['bonus_range'][0], $benefits['bonus_range'][1]);
                }
                
                // Calculate allowances
                $totalAllowances = array_sum($benefits['allowances']);
                
                // Gross salary
                $grossSalary = $basicSalary + $overtimeAmount + $bonusAmount + $totalAllowances;
                
                // Calculate deductions
                $taxDeduction = $grossSalary * $benefits['tax_rate'];
                $socialSecurityDeduction = $basicSalary * $benefits['social_security_rate'];
                $otherDeductions = $this->calculateOtherDeductions($employee);
                
                $totalDeductions = $taxDeduction + $socialSecurityDeduction + $otherDeductions;
                $netSalary = $grossSalary - $totalDeductions;
                
                // Determine status
                $status = $this->determineStatus($period['status_distribution']);
                
                // Select processors and approvers
                $processor = $users->where('role', 'hr_manager')->first() ?? $users->first();
                $approver = null;
                $paymentDate = null;
                
                if ($status === 'approved' || $status === 'paid') {
                    $approver = $users->where('role', 'hr_manager')->first() ?? $users->first();
                }
                
                if ($status === 'paid') {
                    $paymentDate = $period['end']->copy()->addDays(mt_rand(1, 5));
                }

                $payrollRecords[] = [
                    'employee_id' => $employee->id,
                    'pay_period_start' => $period['start']->format('Y-m-d'),
                    'pay_period_end' => $period['end']->format('Y-m-d'),
                    'basic_salary' => $basicSalary,
                    'overtime_amount' => round($overtimeAmount, 2),
                    'bonus_amount' => $bonusAmount,
                    'allowances' => $totalAllowances,
                    'gross_salary' => round($grossSalary, 2),
                    'tax_deduction' => round($taxDeduction, 2),
                    'social_security_deduction' => round($socialSecurityDeduction, 2),
                    'other_deductions' => round($otherDeductions, 2),
                    'total_deductions' => round($totalDeductions, 2),
                    'net_salary' => round($netSalary, 2),
                    'payment_date' => $paymentDate?->format('Y-m-d'),
                    'payment_method' => $this->selectPaymentMethod($employee),
                    'status' => $status,
                    'notes' => $this->generateNotes($employee, $period, $status),
                    'processed_by' => $processor->id,
                    'approved_by' => $approver?->id,
                    'created_at' => $period['start']->copy()->subDays(mt_rand(1, 5))->format('Y-m-d H:i:s'),
                    'updated_at' => now()->format('Y-m-d H:i:s'),
                ];
                
                $recordCount++;
                if ($recordCount >= 15) break 2; // Limit to 15 records as requested
            }
        }

        // Insert records in chunks
        foreach (array_chunk($payrollRecords, 10) as $chunk) {
            Payroll::insert($chunk);
        }

        $this->command->info("Created {$recordCount} payroll records with job-specific calculations.");
    }

    private function calculateOvertimeHours($employee, $benefits)
    {
        // Simulate overtime based on job role
        $baseOvertime = [
            'HR Manager' => mt_rand(10, 25),
            'Senior Developer' => mt_rand(15, 30),
            'System Administrator' => mt_rand(8, 20),
            'Financial Analyst' => mt_rand(5, 15),
            'Office Manager' => mt_rand(5, 12),
        ];

        return $baseOvertime[$employee->job_title] ?? mt_rand(2, 8);
    }

    private function calculateOtherDeductions($employee)
    {
        // Random other deductions (insurance, loans, etc.)
        $deductions = [
            mt_rand(0, 200000), // Health insurance
            mt_rand(0, 150000), // Life insurance  
            mt_rand(0, 500000), // Employee loan repayment
        ];

        return array_sum($deductions);
    }

    private function determineStatus($distribution)
    {
        $random = mt_rand(1, 100) / 100;
        $cumulative = 0;

        foreach ($distribution as $status => $probability) {
            $cumulative += $probability;
            if ($random <= $cumulative) {
                return $status;
            }
        }

        return 'draft';
    }

    private function selectPaymentMethod($employee)
    {
        // Senior positions more likely to use bank transfer
        $seniorRoles = ['HR Manager', 'Senior Developer', 'Financial Analyst', 'Office Manager'];
        
        if (in_array($employee->job_title, $seniorRoles)) {
            return mt_rand(1, 100) <= 95 ? 'bank_transfer' : 'check';
        }

        $methods = ['bank_transfer', 'bank_transfer', 'bank_transfer', 'cash', 'check'];
        return $methods[array_rand($methods)];
    }

    private function generateNotes($employee, $period, $status)
    {
        $notes = [
            'draft' => [
                'Pending HR review and approval',
                'Overtime hours verified with attendance records',
                'Awaiting final bonus calculation approval',
                'Initial payroll calculation completed',
            ],
            'approved' => [
                'Approved by HR Manager - ready for payment processing',
                'All deductions verified and confirmed',
                'Overtime and bonus amounts approved by department head',
                'Payroll approved for ' . $period['start']->format('M Y'),
            ],
            'paid' => [
                'Payment processed via ' . ucfirst(str_replace('_', ' ', $this->selectPaymentMethod($employee))),
                'Salary paid for ' . $period['start']->format('M Y') . ' period',
                'All statutory deductions processed correctly',
                'Payment confirmation sent to employee',
            ]
        ];

        $jobSpecificNotes = [
            'HR Manager' => 'Management bonus included for departmental performance',
            'Senior Developer' => 'Technical excellence bonus awarded',
            'System Administrator' => 'Infrastructure maintenance overtime included',
            'Financial Analyst' => 'Month-end closing overtime compensation',
            'UI/UX Designer' => 'Project completion bonus included',
        ];

        $baseNote = $notes[$status][array_rand($notes[$status])];
        $jobNote = $jobSpecificNotes[$employee->job_title] ?? null;

        return $jobNote ? $baseNote . '. ' . $jobNote : $baseNote;
    }
}