<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'trainer',
        'start_date',
        'end_date',
        'max_participants',
        'status',
        'cost',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'cost' => 'decimal:2',
    ];

    public function enrollments()
    {
        return $this->hasMany(TrainingEnrollment::class);
    }

    public function getDurationAttribute()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function getAvailableSpotsAttribute()
    {
        if (!$this->max_participants) {
            return null;
        }

        $enrolledCount = $this->enrollments()->whereIn('status', ['enrolled', 'in_progress', 'completed'])->count();
        return max(0, $this->max_participants - $enrolledCount);
    }

    public function getIsFullAttribute()
    {
        return $this->max_participants && $this->available_spots === 0;
    }

    public function getIsActiveAttribute()
    {
        return $this->status === 'ongoing';
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    public function getIsFutureAttribute()
    {
        return $this->start_date->isFuture();
    }

    public function scopePlanned($query)
    {
        return $query->where('status', 'planned');
    }

    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('training_type', $type);
    }

    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('start_date', [$startDate, $endDate])
                    ->orWhereBetween('end_date', [$startDate, $endDate]);
    }
}