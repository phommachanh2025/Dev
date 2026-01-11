<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_code',
        'name',
        'description',
        'department_id',
        'project_manager_id',
        'client_name',
        'client_contact',
        'client_email',
        'start_date',
        'end_date',
        'actual_start_date',
        'actual_end_date',
        'status',
        'priority',
        'budget',
        'actual_cost',
        'progress_percentage',
        'notes',
        'project_location',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'actual_start_date' => 'date',
        'actual_end_date' => 'date',
        'budget' => 'decimal:2',
        'actual_cost' => 'decimal:2',
        'progress_percentage' => 'integer',
    ];

    // Relationships

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function projectManager()
    {
        return $this->belongsTo(Employee::class, 'project_manager_id');
    }

    public function teamMembers()
    {
        return $this->belongsToMany(Employee::class, 'project_team_members')
            ->withPivot('role', 'allocation_percentage', 'hourly_rate', 'start_date', 'end_date', 'is_active')
            ->withTimestamps();
    }

    public function activeTeamMembers()
    {
        return $this->teamMembers()->wherePivot('is_active', true);
    }

    public function tasks()
    {
        return $this->hasMany(ProjectTask::class);
    }

    public function parentTasks()
    {
        return $this->tasks()->whereNull('parent_task_id');
    }

    public function milestones()
    {
        return $this->hasMany(ProjectMilestone::class);
    }

    public function expenses()
    {
        return $this->hasMany(ProjectExpense::class);
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class);
    }

    public function timeLogs()
    {
        return $this->hasMany(ProjectTimeLog::class);
    }

    public function comments()
    {
        return $this->hasMany(ProjectComment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Scopes

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByDepartment($query, $departmentId)
    {
        return $query->where('department_id', $departmentId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'completed')
            ->where('end_date', '<', now())
            ->whereNull('actual_end_date');
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    // Attributes

    public function getBudgetUtilizationAttribute()
    {
        if ($this->budget == 0) {
            return 0;
        }
        return round(($this->actual_cost / $this->budget) * 100, 2);
    }

    public function getIsOverBudgetAttribute()
    {
        return $this->actual_cost > $this->budget;
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status === 'completed') {
            return 0;
        }
        return now()->diffInDays($this->end_date, false);
    }

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'completed' && $this->end_date < now();
    }

    public function getDurationDaysAttribute()
    {
        return $this->start_date->diffInDays($this->end_date);
    }

    public function getCompletedTasksCountAttribute()
    {
        return $this->tasks()->where('status', 'completed')->count();
    }

    public function getTotalTasksCountAttribute()
    {
        return $this->tasks()->count();
    }

    public function getTaskCompletionRateAttribute()
    {
        $total = $this->total_tasks_count;
        if ($total == 0) {
            return 0;
        }
        return round(($this->completed_tasks_count / $total) * 100, 2);
    }

    // Methods

    public function updateProgress()
    {
        $this->progress_percentage = $this->task_completion_rate;
        $this->save();
    }

    public function addTeamMember($employeeId, $role = 'team_member', $allocationPercentage = 100, $hourlyRate = null)
    {
        return $this->teamMembers()->attach($employeeId, [
            'role' => $role,
            'allocation_percentage' => $allocationPercentage,
            'hourly_rate' => $hourlyRate,
            'is_active' => true,
            'assigned_by' => auth()->id(),
        ]);
    }

    public function removeTeamMember($employeeId)
    {
        return $this->teamMembers()->updateExistingPivot($employeeId, [
            'is_active' => false,
            'end_date' => now(),
        ]);
    }

    /**
     * Generate unique project code
     */
    public static function generateProjectCode()
    {
        $lastProject = static::latest('id')->first();
        $number = $lastProject ? (int)substr($lastProject->project_code, 4) + 1 : 1;
        return 'PRJ-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Boot method to auto-generate project code
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($project) {
            if (empty($project->project_code)) {
                $project->project_code = static::generateProjectCode();
            }
            $project->created_by = auth()->id();
        });

        static::updating(function ($project) {
            $project->updated_by = auth()->id();
        });
    }
}
