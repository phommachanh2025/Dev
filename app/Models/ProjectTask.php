<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectTask extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'parent_task_id',
        'task_code',
        'title',
        'description',
        'assigned_to',
        'status',
        'priority',
        'estimated_hours',
        'actual_hours',
        'start_date',
        'due_date',
        'completed_at',
        'progress_percentage',
        'notes',
        'blocked_reason',
        'dependencies',
        'labels',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'start_date' => 'date',
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'estimated_hours' => 'decimal:2',
        'actual_hours' => 'decimal:2',
        'progress_percentage' => 'integer',
        'dependencies' => 'array',
        'labels' => 'array',
    ];

    // Relationships

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function assignedEmployee()
    {
        return $this->belongsTo(Employee::class, 'assigned_to');
    }

    public function parentTask()
    {
        return $this->belongsTo(ProjectTask::class, 'parent_task_id');
    }

    public function subTasks()
    {
        return $this->hasMany(ProjectTask::class, 'parent_task_id');
    }

    public function timeLogs()
    {
        return $this->hasMany(ProjectTimeLog::class, 'task_id');
    }

    public function comments()
    {
        return $this->hasMany(ProjectComment::class, 'task_id');
    }

    public function documents()
    {
        return $this->hasMany(ProjectDocument::class, 'task_id');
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

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeAssignedTo($query, $employeeId)
    {
        return $query->where('assigned_to', $employeeId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'completed')
            ->where('due_date', '<', now())
            ->whereNull('completed_at');
    }

    public function scopeParentTasks($query)
    {
        return $query->whereNull('parent_task_id');
    }

    public function scopeSubTasks($query)
    {
        return $query->whereNotNull('parent_task_id');
    }

    // Attributes

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'completed' && $this->due_date && $this->due_date < now();
    }

    public function getTimeRemainingAttribute()
    {
        if ($this->estimated_hours && $this->actual_hours) {
            return max(0, $this->estimated_hours - $this->actual_hours);
        }
        return 0;
    }

    public function getIsOverEstimateAttribute()
    {
        return $this->actual_hours > $this->estimated_hours;
    }

    public function getSubTasksCompletionRateAttribute()
    {
        $total = $this->subTasks()->count();
        if ($total == 0) {
            return 100;
        }
        $completed = $this->subTasks()->where('status', 'completed')->count();
        return round(($completed / $total) * 100, 2);
    }

    // Methods

    public function markAsCompleted()
    {
        $this->status = 'completed';
        $this->progress_percentage = 100;
        $this->completed_at = now();
        $this->save();

        // Update project progress
        $this->project->updateProgress();
    }

    public function updateActualHours()
    {
        $totalHours = $this->timeLogs()->sum('hours_worked');
        $this->actual_hours = $totalHours;
        $this->save();
    }

    public function assignTo($employeeId)
    {
        $this->assigned_to = $employeeId;
        $this->save();
    }

    /**
     * Generate unique task code
     */
    public static function generateTaskCode($projectId)
    {
        $lastTask = static::where('project_id', $projectId)->latest('id')->first();
        $number = $lastTask ? (int)substr($lastTask->task_code, 5) + 1 : 1;
        return 'TASK-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($task) {
            if (empty($task->task_code)) {
                $task->task_code = static::generateTaskCode($task->project_id);
            }
            $task->created_by = auth()->id();
        });

        static::updating(function ($task) {
            $task->updated_by = auth()->id();
        });

        static::updated(function ($task) {
            // Auto-update project progress when task is updated
            if ($task->isDirty('status') || $task->isDirty('progress_percentage')) {
                $task->project->updateProgress();
            }
        });
    }
}
