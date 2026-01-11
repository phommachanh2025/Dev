<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobApplication extends Model
{
    protected $fillable = [
        'job_posting_id',
        'candidate_id',
        'status',
        'application_notes',
        'applied_date',
        'interview_date',
        'interview_feedback',
        'interview_rating',
        'offered_salary',
        'offer_date',
        'offer_expiry',
        'offer_status',
        'reviewed_by',
        'reviewed_date'
    ];

    protected $casts = [
        'applied_date' => 'date',
        'interview_date' => 'date',
        'offer_date' => 'date',
        'offer_expiry' => 'date',
        'reviewed_date' => 'date',
        'offered_salary' => 'decimal:2',
    ];

    public function jobPosting(): BelongsTo
    {
        return $this->belongsTo(JobPosting::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(Candidate::class);
    }

    public function interviewFeedbacks(): HasMany
    {
        return $this->hasMany(InterviewFeedback::class);
    }

    public function reviewedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
