<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TrainingEnrollment extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'training_program_id',
        'enrollment_date',
        'completion_date',
        'status',
        'grade',
        'feedback',
        'certificate_issued',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
        'completion_date' => 'date',
        'certificate_issued' => 'boolean',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function trainingProgram()
    {
        return $this->belongsTo(TrainingProgram::class);
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    public function getIsInProgressAttribute()
    {
        return $this->status === 'in_progress';
    }

    public function getIsEnrolledAttribute()
    {
        return $this->status === 'enrolled';
    }

    public function getHasCertificateAttribute()
    {
        return $this->certificate_issued;
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByTraining($query, $trainingId)
    {
        return $query->where('training_program_id', $trainingId);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeEnrolled($query)
    {
        return $query->where('status', 'enrolled');
    }

    public function scopeWithCertificate($query)
    {
        return $query->where('certificate_issued', true);
    }
}