<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectTimeLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'task_id',
        'employee_id',
        'log_date',
        'start_time',
        'end_time',
        'hours_worked',
        'description',
        'is_billable',
        'billable_rate',
        'status',
        'approved_by',
        'approved_at',
        'created_by',
    ];

    protected $casts = [
        'log_date' => 'date',
        'hours_worked' => 'decimal:2',
        'billable_rate' => 'decimal:2',
        'approved_at' => 'datetime',
        'is_billable' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function task()
    {
        return $this->belongsTo(ProjectTask::class, 'task_id');
    }

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeBillable($query)
    {
        return $query->where('is_billable', true);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function getTotalBillableAmountAttribute()
    {
        if ($this->is_billable && $this->billable_rate) {
            return $this->hours_worked * $this->billable_rate;
        }
        return 0;
    }

    public function approve()
    {
        $this->status = 'approved';
        $this->approved_by = auth()->id();
        $this->approved_at = now();
        $this->save();

        // Update task actual hours
        if ($this->task) {
            $this->task->updateActualHours();
        }
    }

    public function reject($reason = null)
    {
        $this->status = 'rejected';
        $this->approved_by = auth()->id();
        $this->approved_at = now();

        // Store rejection reason in description or a separate field
        if ($reason) {
            $this->description = $this->description . "\n\n[Rejected: {$reason}]";
        }

        $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($timeLog) {
            $timeLog->created_by = auth()->id();

            // Auto-calculate hours if start_time and end_time provided
            if ($timeLog->start_time && $timeLog->end_time && !$timeLog->hours_worked) {
                $start = \Carbon\Carbon::parse($timeLog->start_time);
                $end = \Carbon\Carbon::parse($timeLog->end_time);
                $timeLog->hours_worked = $end->diffInHours($start, true);
            }
        });

        static::updated(function ($timeLog) {
            // Update task actual hours when time log changes
            if ($timeLog->task && $timeLog->isDirty('hours_worked')) {
                $timeLog->task->updateActualHours();
            }
        });
    }
}
