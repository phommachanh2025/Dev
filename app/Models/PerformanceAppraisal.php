<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceAppraisal extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'appraiser_id',
        'period',
        'rating',
        'comments',
        'status',
        'appraisal_date',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
        'appraisal_date' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function appraiser()
    {
        return $this->belongsTo(User::class, 'appraiser_id');
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByPeriod($query, $period)
    {
        return $query->where('period', $period);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}
