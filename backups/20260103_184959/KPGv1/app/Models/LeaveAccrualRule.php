<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveAccrualRule extends Model
{
    use HasFactory;

    protected $fillable = [
        'leave_type_id',
        'name',
        'description',
        'accrual_method',
        'days_per_year',
        'days_per_period',
        'min_service_months',
        'employment_type',
        'prorated_first_year',
        'allow_carry_forward',
        'max_carry_forward_days',
        'carry_forward_expiry_months',
        'use_carried_first',
        'max_balance',
        'max_consecutive_days',
        'allow_negative',
        'max_negative_balance',
        'waiting_period_days',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    protected $casts = [
        'days_per_year' => 'decimal:2',
        'days_per_period' => 'decimal:2',
        'min_service_months' => 'integer',
        'prorated_first_year' => 'boolean',
        'allow_carry_forward' => 'boolean',
        'max_carry_forward_days' => 'decimal:2',
        'carry_forward_expiry_months' => 'integer',
        'use_carried_first' => 'boolean',
        'max_balance' => 'decimal:2',
        'max_consecutive_days' => 'decimal:2',
        'allow_negative' => 'boolean',
        'max_negative_balance' => 'decimal:2',
        'waiting_period_days' => 'integer',
        'effective_from' => 'date',
        'effective_to' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeEffective($query, $date = null)
    {
        $date = $date ?? now();

        return $query->where('effective_from', '<=', $date)
            ->where(function ($q) use ($date) {
                $q->whereNull('effective_to')
                    ->orWhere('effective_to', '>=', $date);
            });
    }

    public function scopeForEmploymentType($query, $employmentType)
    {
        return $query->where(function ($q) use ($employmentType) {
            $q->where('employment_type', 'all')
                ->orWhere('employment_type', $employmentType);
        });
    }

    /**
     * Calculate accrued days for a given period
     */
    public function calculateAccruedDays($monthsWorked, $isFirstYear = false): float
    {
        if ($this->accrual_method === 'annual') {
            if ($isFirstYear && $this->prorated_first_year) {
                return ($this->days_per_year / 12) * min($monthsWorked, 12);
            }
            return $this->days_per_year;
        }

        if ($this->accrual_method === 'monthly') {
            return $this->days_per_period * min($monthsWorked, 12);
        }

        if ($this->accrual_method === 'bi_monthly') {
            $periods = floor($monthsWorked / 2);
            return $this->days_per_period * $periods;
        }

        if ($this->accrual_method === 'quarterly') {
            $quarters = floor($monthsWorked / 3);
            return $this->days_per_period * $quarters;
        }

        return 0;
    }

    /**
     * Check if employee is eligible
     */
    public function isEligible(Employee $employee): bool
    {
        // Check employment type
        if ($this->employment_type !== 'all' && $employee->employment_type !== $this->employment_type) {
            return false;
        }

        // Check minimum service
        $monthsWorked = $employee->getMonthsWorkedAttribute();
        if ($monthsWorked < $this->min_service_months) {
            return false;
        }

        return true;
    }

    /**
     * Calculate next accrual date
     */
    public function getNextAccrualDate($currentDate = null): ?\Carbon\Carbon
    {
        $currentDate = $currentDate ? \Carbon\Carbon::parse($currentDate) : now();

        switch ($this->accrual_method) {
            case 'monthly':
                return $currentDate->copy()->addMonth()->startOfMonth();

            case 'bi_monthly':
                return $currentDate->copy()->addMonths(2)->startOfMonth();

            case 'quarterly':
                return $currentDate->copy()->addQuarter()->startOfQuarter();

            case 'annual':
                return $currentDate->copy()->addYear()->startOfYear();

            default:
                return null;
        }
    }
}
