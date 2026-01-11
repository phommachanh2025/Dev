<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\EmployeeLeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\LeaveAccrualRule;
use App\Exceptions\Custom\LeaveRequestException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class LeaveService
{
    /**
     * Initialize leave balance for an employee
     */
    public function initializeBalance(Employee $employee, LeaveType $leaveType, int $year): EmployeeLeaveBalance
    {
        try {
            // Get active accrual rule for this leave type
            $rule = LeaveAccrualRule::where('leave_type_id', $leaveType->id)
                ->active()
                ->effective()
                ->forEmploymentType($employee->employment_type)
                ->first();

            if (!$rule) {
                throw new LeaveRequestException("No accrual rule found for leave type: {$leaveType->name}");
            }

            // Check eligibility
            if (!$rule->isEligible($employee)) {
                throw new LeaveRequestException("Employee is not eligible for {$leaveType->name}");
            }

            // Calculate initial balance
            $monthsWorked = $employee->getMonthsWorkedAttribute();
            $isFirstYear = Carbon::parse($employee->hire_date)->year === $year;

            $totalDays = $rule->calculateAccruedDays($monthsWorked, $isFirstYear);

            // Get carried forward from previous year
            $carriedForward = $this->calculateCarryForward($employee, $leaveType, $year - 1, $rule);

            // Create or update balance
            $balance = EmployeeLeaveBalance::updateOrCreate(
                [
                    'employee_id' => $employee->id,
                    'leave_type_id' => $leaveType->id,
                    'year' => $year,
                ],
                [
                    'total_days' => $totalDays,
                    'used_days' => 0,
                    'pending_days' => 0,
                    'available_days' => $totalDays + $carriedForward,
                    'carried_forward' => $carriedForward,
                    'carry_forward_used' => 0,
                    'carry_forward_expiry' => $carriedForward,
                    'carry_forward_expiry_date' => $this->getCarryForwardExpiryDate($rule, $year),
                    'accrued_days' => $totalDays,
                    'last_accrual_date' => now(),
                    'next_accrual_date' => $rule->getNextAccrualDate(),
                    'is_active' => true,
                ]
            );

            Log::info('Leave balance initialized', [
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'year' => $year,
                'total_days' => $totalDays,
                'carried_forward' => $carriedForward,
            ]);

            return $balance;

        } catch (\Exception $e) {
            Log::error('Failed to initialize leave balance', [
                'employee_id' => $employee->id,
                'leave_type_id' => $leaveType->id,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Calculate carry forward from previous year
     */
    private function calculateCarryForward(Employee $employee, LeaveType $leaveType, int $previousYear, LeaveAccrualRule $rule): float
    {
        if (!$rule->allow_carry_forward) {
            return 0;
        }

        $previousBalance = EmployeeLeaveBalance::forEmployee($employee->id)
            ->forLeaveType($leaveType->id)
            ->forYear($previousYear)
            ->first();

        if (!$previousBalance) {
            return 0;
        }

        $availableToCarry = $previousBalance->available_days;

        if ($rule->max_carry_forward_days) {
            $availableToCarry = min($availableToCarry, $rule->max_carry_forward_days);
        }

        return max(0, $availableToCarry);
    }

    /**
     * Get carry forward expiry date
     */
    private function getCarryForwardExpiryDate(LeaveAccrualRule $rule, int $year): ?Carbon
    {
        if (!$rule->carry_forward_expiry_months) {
            return null;
        }

        return Carbon::createFromDate($year, 1, 1)->addMonths($rule->carry_forward_expiry_months);
    }

    /**
     * Check if leave request conflicts with existing requests
     */
    public function hasConflict(Employee $employee, Carbon $startDate, Carbon $endDate, ?int $excludeRequestId = null): bool
    {
        $query = LeaveRequest::where('employee_id', $employee->id)
            ->whereIn('status', ['pending', 'approved'])
            ->where(function ($q) use ($startDate, $endDate) {
                $q->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate])
                    ->orWhere(function ($q2) use ($startDate, $endDate) {
                        $q2->where('start_date', '<=', $startDate)
                            ->where('end_date', '>=', $endDate);
                    });
            });

        if ($excludeRequestId) {
            $query->where('id', '!=', $excludeRequestId);
        }

        return $query->exists();
    }

    /**
     * Validate leave request
     */
    public function validateLeaveRequest(Employee $employee, int $leaveTypeId, Carbon $startDate, Carbon $endDate, float $daysRequested, ?int $excludeRequestId = null): array
    {
        $errors = [];
        $year = $startDate->year;

        // Get leave type
        $leaveType = LeaveType::find($leaveTypeId);
        if (!$leaveType) {
            return ['leave_type_id' => 'Invalid leave type'];
        }

        // Get balance
        $balance = EmployeeLeaveBalance::forEmployee($employee->id)
            ->forLeaveType($leaveTypeId)
            ->forYear($year)
            ->first();

        if (!$balance) {
            // Try to initialize
            try {
                $balance = $this->initializeBalance($employee, $leaveType, $year);
            } catch (\Exception $e) {
                return ['balance' => $e->getMessage()];
            }
        }

        // Check sufficient balance
        if (!$balance->hasEnoughBalance($daysRequested)) {
            $errors['balance'] = "Insufficient leave balance. Available: {$balance->available_days} days, Requested: {$daysRequested} days";
        }

        // Check for conflicts
        if ($this->hasConflict($employee, $startDate, $endDate, $excludeRequestId)) {
            $errors['conflict'] = 'Leave request conflicts with existing leave request for these dates';
        }

        // Check max consecutive days
        $rule = $balance->leaveType->accrualRules()->active()->effective()->first();
        if ($rule && $rule->max_consecutive_days && $daysRequested > $rule->max_consecutive_days) {
            $errors['max_days'] = "Cannot request more than {$rule->max_consecutive_days} consecutive days for {$leaveType->name}";
        }

        // Check waiting period
        if ($rule && $rule->waiting_period_days > 0) {
            $daysSinceHire = Carbon::parse($employee->hire_date)->diffInDays(now());
            if ($daysSinceHire < $rule->waiting_period_days) {
                $remainingDays = $rule->waiting_period_days - $daysSinceHire;
                $errors['waiting_period'] = "You must wait {$remainingDays} more days before requesting {$leaveType->name}";
            }
        }

        // Check start date not in past
        if ($startDate->isPast() && !$startDate->isToday()) {
            $errors['start_date'] = 'Cannot request leave for past dates';
        }

        // Check end date after start date
        if ($endDate->isBefore($startDate)) {
            $errors['end_date'] = 'End date must be after start date';
        }

        return $errors;
    }

    /**
     * Process leave approval
     */
    public function approveLeave(LeaveRequest $leaveRequest): void
    {
        DB::transaction(function () use ($leaveRequest) {
            // Get balance
            $balance = EmployeeLeaveBalance::forEmployee($leaveRequest->employee_id)
                ->forLeaveType($leaveRequest->leave_type_id)
                ->forYear(Carbon::parse($leaveRequest->start_date)->year)
                ->firstOrFail();

            // Move from pending to used
            $balance->removePendingDays($leaveRequest->days_requested);
            $balance->addUsedDays($leaveRequest->days_requested);

            // Update leave request status
            $leaveRequest->update([
                'status' => 'approved',
                'approval_status' => 'approved',
            ]);

            Log::info('Leave approved', [
                'leave_request_id' => $leaveRequest->id,
                'employee_id' => $leaveRequest->employee_id,
                'days' => $leaveRequest->days_requested,
            ]);
        });
    }

    /**
     * Process leave rejection
     */
    public function rejectLeave(LeaveRequest $leaveRequest): void
    {
        DB::transaction(function () use ($leaveRequest) {
            // Get balance
            $balance = EmployeeLeaveBalance::forEmployee($leaveRequest->employee_id)
                ->forLeaveType($leaveRequest->leave_type_id)
                ->forYear(Carbon::parse($leaveRequest->start_date)->year)
                ->firstOrFail();

            // Remove from pending (make available again)
            $balance->removePendingDays($leaveRequest->days_requested);

            // Update leave request status
            $leaveRequest->update([
                'status' => 'rejected',
                'approval_status' => 'rejected',
            ]);

            Log::info('Leave rejected', [
                'leave_request_id' => $leaveRequest->id,
                'employee_id' => $leaveRequest->employee_id,
                'days' => $leaveRequest->days_requested,
            ]);
        });
    }

    /**
     * Process leave cancellation
     */
    public function cancelLeave(LeaveRequest $leaveRequest): void
    {
        DB::transaction(function () use ($leaveRequest) {
            $balance = EmployeeLeaveBalance::forEmployee($leaveRequest->employee_id)
                ->forLeaveType($leaveRequest->leave_type_id)
                ->forYear(Carbon::parse($leaveRequest->start_date)->year)
                ->firstOrFail();

            if ($leaveRequest->status === 'pending') {
                // Remove from pending
                $balance->removePendingDays($leaveRequest->days_requested);
            } elseif ($leaveRequest->status === 'approved') {
                // Return used days
                $balance->used_days = max(0, $balance->used_days - $leaveRequest->days_requested);
                $balance->updateAvailableDays();
            }

            $leaveRequest->update(['status' => 'cancelled']);

            Log::info('Leave cancelled', [
                'leave_request_id' => $leaveRequest->id,
                'employee_id' => $leaveRequest->employee_id,
            ]);
        });
    }

    /**
     * Reserve leave days (mark as pending)
     */
    public function reserveLeave(Employee $employee, int $leaveTypeId, float $days, int $year): void
    {
        $balance = EmployeeLeaveBalance::forEmployee($employee->id)
            ->forLeaveType($leaveTypeId)
            ->forYear($year)
            ->firstOrFail();

        $balance->addPendingDays($days);
    }

    /**
     * Run monthly accrual for all employees
     */
    public function processMonthlyAccrual(): array
    {
        $processed = [];
        $errors = [];

        $employees = Employee::where('status', 'active')->get();

        foreach ($employees as $employee) {
            try {
                $leaveTypes = LeaveType::active()->get();

                foreach ($leaveTypes as $leaveType) {
                    $rule = LeaveAccrualRule::where('leave_type_id', $leaveType->id)
                        ->active()
                        ->effective()
                        ->forEmploymentType($employee->employment_type)
                        ->first();

                    if (!$rule || $rule->accrual_method !== 'monthly') {
                        continue;
                    }

                    $this->accrue($employee, $leaveType, $rule);
                    $processed[] = "{$employee->full_name} - {$leaveType->name}";
                }
            } catch (\Exception $e) {
                $errors[] = "{$employee->full_name}: {$e->getMessage()}";
                Log::error('Accrual failed', [
                    'employee_id' => $employee->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return compact('processed', 'errors');
    }

    /**
     * Accrue leave for employee
     */
    private function accrue(Employee $employee, LeaveType $leaveType, LeaveAccrualRule $rule): void
    {
        $year = now()->year;

        $balance = EmployeeLeaveBalance::forEmployee($employee->id)
            ->forLeaveType($leaveType->id)
            ->forYear($year)
            ->first();

        if (!$balance) {
            $this->initializeBalance($employee, $leaveType, $year);
            return;
        }

        // Add accrued days
        $balance->accrued_days += $rule->days_per_period;
        $balance->total_days += $rule->days_per_period;
        $balance->last_accrual_date = now();
        $balance->next_accrual_date = $rule->getNextAccrualDate();
        $balance->updateAvailableDays();
    }

    /**
     * Get employee leave summary
     */
    public function getLeaveSummary(Employee $employee, int $year): array
    {
        $balances = EmployeeLeaveBalance::forEmployee($employee->id)
            ->forYear($year)
            ->with('leaveType')
            ->get();

        return $balances->map(function ($balance) {
            return [
                'leave_type' => $balance->leaveType->name,
                'total_days' => $balance->total_days,
                'used_days' => $balance->used_days,
                'pending_days' => $balance->pending_days,
                'available_days' => $balance->available_days,
                'carried_forward' => $balance->carried_forward,
                'remaining_carried' => $balance->remaining_carried_days,
            ];
        })->toArray();
    }
}
