<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewFeedback extends Model
{
    protected $fillable = [
        'job_application_id',
        'interviewer_id',
        'technical_skills_feedback',
        'soft_skills_feedback',
        'cultural_fit_feedback',
        'overall_rating',
        'recommendation',
        'notes',
        'interview_at'
    ];

    protected $casts = [
        'interview_at' => 'datetime',
    ];

    public function jobApplication(): BelongsTo
    {
        return $this->belongsTo(JobApplication::class);
    }

    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }
}
