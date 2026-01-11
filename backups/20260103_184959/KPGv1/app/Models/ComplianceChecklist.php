<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ComplianceChecklist extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'checklist_name',
        'description',
        'type',
        'items',
        'completion_percentage',
        'status',
        'due_date',
        'completed_at',
    ];

    protected $casts = [
        'items' => 'array',
        'completion_percentage' => 'decimal:2',
        'due_date' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', 'overdue');
    }

    public function getIsCompleteAttribute()
    {
        return $this->status === 'completed';
    }

    public function updateCompletion()
    {
        if ($this->items && is_array($this->items)) {
            $total = count($this->items);
            $completed = count(array_filter($this->items, fn($item) => $item['completed'] ?? false));
            $percentage = $total > 0 ? ($completed / $total) * 100 : 0;
            
            $this->update([
                'completion_percentage' => $percentage,
                'status' => $percentage === 100 ? 'completed' : 'in_progress',
            ]);
        }
    }
}
