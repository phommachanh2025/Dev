<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeLeaveBalance extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'year',
        'total_days',
        'used_days',
        'pending_days',
        'available_days',
        'carried_forward',
        'carry_forward_used',
        'carry_forward_expiry',
        'carry_forward_expiry_date',
        'accrued_days',
        'last_accrual_date',
        'next_accrual_date',
        'is_active',
        'notes',
    ];

    protected $casts = [
        'year' => 'integer',
        'total_days' => 'decimal:2',
        'used_days' => 'decimal:2',
        'pending_days' => 'decimal:2',
        'available_days' => 'decimal:2',
        'carried_forward' => 'decimal:2',
        'carry_forward_used' => 'decimal:2',
        'carry_forward_expiry' => 'decimal:2',
        'carry_forward_expiry_date' => 'date',
        'accrued_days' => 'decimal:2',
        'last_accrual_date' => 'date',
        'next_accrual_date' => 'date',
        'is_active' => 'boolean',
    ];

    /**
     * Relationships
     */
    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class);
    }

    /**
     * Scopes
     */
    public function scopeForYear($query, $year)
    {
        return $query->where('year', $year);
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeForLeaveType($query, $leaveTypeId)
    {
        return $query->where('leave_type_id', $leaveTypeId);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Update available days calculation
     */
    public function updateAvailableDays(): void
    {
        $this->available_days = $this->total_days - $this->used_days - $this->pending_days;
        $this->save();
    }

    /**
     * Add used days and recalculate
     */
    public function addUsedDays(float $days): void
    {
        $this->used_days += $days;
        $this->updateAvailableDays();
    }

    /**
     * Add pending days and recalculate
     */
    public function addPendingDays(float $days): void
    {
        $this->pending_days += $days;
        $this->updateAvailableDays();
    }

    /**
     * Remove pending days and recalculate
     */
    public function removePendingDays(float $days): void
    {
        $this->pending_days = max(0, $this->pending_days - $days);
        $this->updateAvailableDays();
    }

    /**
     * Check if enough balance available
     */
    public function hasEnoughBalance(float $daysRequested): bool
    {
        return $this->available_days >= $daysRequested;
    }

    /**
     * Get remaining carried forward days
     */
    public function getRemainingCarriedDaysAttribute(): float
    {
        return max(0, $this->carried_forward - $this->carry_forward_used);
    }

    /**
     * Check if carried days are expired
     */
    public function isCarriedDaysExpired(): bool
    {
        if (!$this->carry_forward_expiry_date) {
            return false;
        }

        return now()->isAfter($this->carry_forward_expiry_date);
    }
}
