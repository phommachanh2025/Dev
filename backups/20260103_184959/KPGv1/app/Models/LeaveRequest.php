<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'leave_type_id',
        'start_date',
        'end_date',
        'days_requested',
        'reason',
        'status',
        'approval_status',
        'manager_approved_by',
        'manager_approved_at',
        'manager_comments',
        'admin_approved_by',
        'admin_approved_at',
        'admin_comments',
        'rejected_by',
        'rejected_at',
        'rejection_reason',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'manager_approved_at' => 'datetime',
        'admin_approved_at' => 'datetime',
        'rejected_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    public function leaveType()
    {
        return $this->belongsTo(LeaveType::class, 'leave_type_id');
    }

    public function managerApprovedBy()
    {
        return $this->belongsTo(Employee::class, 'manager_approved_by');
    }

    public function adminApprovedBy()
    {
        return $this->belongsTo(Employee::class, 'admin_approved_by');
    }

    public function rejectedBy()
    {
        return $this->belongsTo(Employee::class, 'rejected_by');
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getIsApprovedAttribute()
    {
        return $this->status === 'approved';
    }

    public function getIsPendingAttribute()
    {
        return $this->status === 'pending';
    }

    public function getIsRejectedAttribute()
    {
        return $this->status === 'rejected';
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate]);
    }

    public function approveByManager($managerId, $comments = null)
    {
        $this->update([
            'approval_status' => 'pending_admin',
            'manager_approved_by' => $managerId,
            'manager_approved_at' => now(),
            'manager_comments' => $comments,
        ]);
    }

    public function canBeApprovedByAdmin($adminId)
    {
        return $this->approval_status === 'pending_admin';
    }

    public function approve($approverId, $comments = null)
    {
        $this->update([
            'status' => 'approved',
            'approval_status' => 'approved',
            'admin_approved_by' => $approverId,
            'admin_approved_at' => now(),
            'admin_comments' => $comments,
        ]);
    }

    public function reject($approverId, $comments = null)
    {
        $this->update([
            'status' => 'rejected',
            'approval_status' => 'rejected',
            'rejected_by' => $approverId,
            'rejected_at' => now(),
            'rejection_reason' => $comments,
        ]);
    }
}