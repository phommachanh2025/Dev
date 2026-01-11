<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProjectMilestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'name',
        'description',
        'deliverables',
        'due_date',
        'completed_at',
        'status',
        'completion_percentage',
        'sort_order',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'due_date' => 'date',
        'completed_at' => 'datetime',
        'sort_order' => 'integer',
        'completion_percentage' => 'integer',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'completed' && $this->due_date < now();
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function markAsCompleted()
    {
        $this->status = 'completed';
        $this->completion_percentage = 100;
        $this->completed_at = now();
        $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($milestone) {
            $milestone->created_by = auth()->id();
        });

        static::updating(function ($milestone) {
            $milestone->updated_by = auth()->id();
        });
    }
}
