<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Benefit;
use App\Models\Deduction;
use App\Models\EmployeeBenefit;
use App\Models\EmployeeDeduction;
use App\Exceptions\Custom\PayrollException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class PayrollService
{
    /**
     * Generate payroll for a single employee
     */
    public function generatePayroll(Employee $employee, Carbon $periodStart, Carbon $periodEnd): Payroll
    {
        try {
            DB::beginTransaction();

            // Check if payroll already exists
            $existing = Payroll::where('employee_id', $employee->id)
                ->where('pay_period_start', $periodStart)
                ->where('pay_period_end', $periodEnd)
                ->first();

            if ($existing) {
                throw new PayrollException("Payroll already exists for this period");
            }

            // Calculate components
            $basicSalary = $this->calculateBasicSalary($employee, $periodStart, $periodEnd);
            $benefits = $this->calculateBenefits($employee, $periodStart, $periodEnd);
            $deductions = $this->calculateDeductions($employee, $basicSalary, $periodStart, $periodEnd);

            // Calculate totals
            $grossSalary = $basicSalary + $benefits['total'];
            $totalDeductions = $deductions['total'];
            $netSalary = $grossSalary - $totalDeductions;

            // Create payroll record
            $payroll = Payroll::create([
                'employee_id' => $employee->id,
                'pay_period_start' => $periodStart,
                'pay_period_end' => $periodEnd,
                'basic_salary' => $basicSalary,
                'overtime_amount' => 0, // Will be added separately
                'bonus_amount' => 0,    // Will be added separately
                'allowances' => $benefits['total'],
                'gross_salary' => $grossSalary,
                'tax_deduction' => $deductions['tax'],
                'social_security_deduction' => $deductions['social_security'],
                'other_deductions' => $deductions['other'],
                'total_deductions' => $totalDeductions,
                'net_salary' => $netSalary,
                'status' => 'draft',
                'calculation_notes' => $this->generateCalculationNotes($benefits, $deductions),
                'processed_by' => auth()->id(),
            ]);

            DB::commit();

            Log::info('Payroll generated', [
                'employee_id' => $employee->id,
                'payroll_id' => $payroll->id,
                'net_salary' => $netSalary,
            ]);

            return $payroll;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payroll generation failed', [
                'employee_id' => $employee->id,
                'error' => $e->getMessage(),
            ]);
            throw new PayrollException("Failed to generate payroll: " . $e->getMessage());
        }
    }

    /**
     * Calculate basic salary for period
     */
    private function calculateBasicSalary(Employee $employee, Carbon $periodStart, Carbon $periodEnd): float
    {
        if (!$employee->salary_amount) {
            return 0;
        }

        // Assuming monthly salary
        $daysInMonth = $periodStart->daysInMonth;
        $workingDays = $periodStart->diffInDays($periodEnd) + 1;

        // Prorate if partial month
        if ($workingDays < $daysInMonth) {
            return ($employee->salary_amount / $daysInMonth) * $workingDays;
        }

        return $employee->salary_amount;
    }

    /**
     * Calculate all benefits for employee
     */
    private function calculateBenefits(Employee $employee, Carbon $periodStart, Carbon $periodEnd): array
    {
        $total = 0;
        $breakdown = [];

        // Get active employee benefits
        $employeeBenefits = EmployeeBenefit::where('employee_id', $employee->id)
            ->where('status', 'active')
            ->where('effective_from', '<=', $periodEnd)
            ->where(function ($q) use ($periodStart) {
                $q->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', $periodStart);
            })
            ->with('benefit')
            ->get();

        foreach ($employeeBenefits as $empBenefit) {
            $benefit = $empBenefit->benefit;

            if (!$benefit || !$benefit->isActive()) {
                continue;
            }

            $amount = 0;

            // Calculate based on type
            switch ($benefit->type) {
                case 'fixed':
                    $amount = $empBenefit->amount ?? $benefit->amount;
                    break;

                case 'percentage':
                    $baseAmount = $employee->salary_amount ?? 0;
                    $percentage = $empBenefit->amount ?? $benefit->amount;
                    $amount = ($baseAmount * $percentage) / 100;
                    break;

                case 'variable':
                    $amount = $empBenefit->amount ?? 0;
                    break;
            }

            if ($amount > 0) {
                $total += $amount;
                $breakdown[$benefit->name] = $amount;
            }
        }

        return [
            'total' => $total,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Calculate all deductions for employee
     */
    private function calculateDeductions(Employee $employee, float $grossSalary, Carbon $periodStart, Carbon $periodEnd): array
    {
        $tax = 0;
        $socialSecurity = 0;
        $other = 0;
        $breakdown = [];

        // Get active employee deductions
        $employeeDeductions = EmployeeDeduction::where('employee_id', $employee->id)
            ->where('status', 'active')
            ->where('effective_from', '<=', $periodEnd)
            ->where(function ($q) use ($periodStart) {
                $q->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', $periodStart);
            })
            ->with('deduction')
            ->get();

        foreach ($employeeDeductions as $empDeduction) {
            $deduction = $empDeduction->deduction;

            if (!$deduction || !$deduction->isActive()) {
                continue;
            }

            $amount = 0;

            // Calculate based on type
            switch ($deduction->type) {
                case 'fixed':
                    $amount = $empDeduction->amount ?? $deduction->amount;
                    break;

                case 'percentage':
                    $percentage = $empDeduction->amount ?? $deduction->amount;
                    $amount = ($grossSalary * $percentage) / 100;
                    break;

                case 'progressive_tax':
                    $amount = $this->calculateProgressiveTax($grossSalary);
                    break;

                case 'social_security':
                    $amount = $this->calculateSocialSecurity($grossSalary);
                    break;
            }

            if ($amount > 0) {
                $breakdown[$deduction->name] = $amount;

                // Categorize
                if (str_contains(strtolower($deduction->name), 'tax')) {
                    $tax += $amount;
                } elseif (str_contains(strtolower($deduction->name), 'social') ||
                          str_contains(strtolower($deduction->name), 'security')) {
                    $socialSecurity += $amount;
                } else {
                    $other += $amount;
                }
            }
        }

        return [
            'tax' => $tax,
            'social_security' => $socialSecurity,
            'other' => $other,
            'total' => $tax + $socialSecurity + $other,
            'breakdown' => $breakdown,
        ];
    }

    /**
     * Calculate progressive tax (Lao PDR example)
     */
    private function calculateProgressiveTax(float $grossSalary): float
    {
        // Lao PDR tax brackets (example - adjust as needed)
        $brackets = [
            ['min' => 0, 'max' => 1300000, 'rate' => 0],
            ['min' => 1300001, 'max' => 5000000, 'rate' => 5],
            ['min' => 5000001, 'max' => 15000000, 'rate' => 10],
            ['min' => 15000001, 'max' => 25000000, 'rate' => 15],
            ['min' => 25000001, 'max' => 50000000, 'rate' => 20],
            ['min' => 50000001, 'max' => PHP_INT_MAX, 'rate' => 25],
        ];

        $tax = 0;
        $remainingSalary = $grossSalary;

        foreach ($brackets as $bracket) {
            if ($remainingSalary <= 0) {
                break;
            }

            $bracketMin = $bracket['min'];
            $bracketMax = $bracket['max'];
            $rate = $bracket['rate'];

            if ($grossSalary > $bracketMin) {
                $taxableInBracket = min($remainingSalary, $bracketMax - $bracketMin + 1);
                $tax += ($taxableInBracket * $rate) / 100;
                $remainingSalary -= $taxableInBracket;
            }
        }

        return round($tax, 2);
    }

    /**
     * Calculate social security contribution
     */
    private function calculateSocialSecurity(float $grossSalary): float
    {
        // Lao PDR social security: 5.5% of gross salary
        // Maximum base: 3,000,000 LAK
        $maxBase = 3000000;
        $rate = 5.5;

        $base = min($grossSalary, $maxBase);
        return round(($base * $rate) / 100, 2);
    }

    /**
     * Generate calculation notes
     */
    private function generateCalculationNotes(array $benefits, array $deductions): string
    {
        $notes = "BENEFITS:\n";
        foreach ($benefits['breakdown'] as $name => $amount) {
            $notes .= "- {$name}: " . number_format($amount, 2) . " LAK\n";
        }

        $notes .= "\nDEDUCTIONS:\n";
        foreach ($deductions['breakdown'] as $name => $amount) {
            $notes .= "- {$name}: " . number_format($amount, 2) . " LAK\n";
        }

        return $notes;
    }

    /**
     * Bulk generate payroll for all active employees
     */
    public function bulkGeneratePayroll(Carbon $periodStart, Carbon $periodEnd): array
    {
        $results = [
            'success' => [],
            'failed' => [],
        ];

        $employees = Employee::where('status', 'active')->get();

        foreach ($employees as $employee) {
            try {
                $payroll = $this->generatePayroll($employee, $periodStart, $periodEnd);
                $results['success'][] = [
                    'employee' => $employee->full_name,
                    'payroll_id' => $payroll->id,
                    'net_salary' => $payroll->net_salary,
                ];
            } catch (\Exception $e) {
                $results['failed'][] = [
                    'employee' => $employee->full_name,
                    'error' => $e->getMessage(),
                ];
            }
        }

        return $results;
    }

    /**
     * Approve payroll
     */
    public function approvePayroll(Payroll $payroll): void
    {
        if ($payroll->status !== 'draft') {
            throw new PayrollException("Only draft payroll can be approved");
        }

        $payroll->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        AuditService::logApproval('Payroll', $payroll->id, 'approved', 'Payroll approved');

        Log::info('Payroll approved', ['payroll_id' => $payroll->id]);
    }

    /**
     * Mark payroll as paid
     */
    public function markAsPaid(Payroll $payroll, ?Carbon $paymentDate = null): void
    {
        if ($payroll->status !== 'approved') {
            throw new PayrollException("Only approved payroll can be marked as paid");
        }

        $payroll->update([
            'status' => 'paid',
            'payment_date' => $paymentDate ?? now(),
        ]);

        Log::info('Payroll marked as paid', ['payroll_id' => $payroll->id]);
    }

    /**
     * Cancel payroll
     */
    public function cancelPayroll(Payroll $payroll): void
    {
        if ($payroll->status === 'paid') {
            throw new PayrollException("Cannot cancel paid payroll");
        }

        $payroll->update(['status' => 'cancelled']);

        Log::info('Payroll cancelled', ['payroll_id' => $payroll->id]);
    }

    /**
     * Get payroll summary for period
     */
    public function getPayrollSummary(Carbon $periodStart, Carbon $periodEnd): array
    {
        $payrolls = Payroll::whereBetween('pay_period_start', [$periodStart, $periodEnd])
            ->with('employee')
            ->get();

        return [
            'total_employees' => $payrolls->count(),
            'total_gross' => $payrolls->sum('gross_salary'),
            'total_deductions' => $payrolls->sum('total_deductions'),
            'total_net' => $payrolls->sum('net_salary'),
            'by_status' => [
                'draft' => $payrolls->where('status', 'draft')->count(),
                'approved' => $payrolls->where('status', 'approved')->count(),
                'paid' => $payrolls->where('status', 'paid')->count(),
                'cancelled' => $payrolls->where('status', 'cancelled')->count(),
            ],
        ];
    }
}
