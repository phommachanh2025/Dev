<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PerformanceReview extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_id',
        'reviewer_id',
        'review_period_start',
        'review_period_end',
        'overall_rating',
        'goals_achievement',
        'technical_skills',
        'communication_skills',
        'teamwork',
        'leadership',
        'initiative',
        'strengths',
        'areas_for_improvement',
        'goals_next_period',
        'employee_comments',
        'status',
    ];

    protected $casts = [
        'review_period_start' => 'date',
        'review_period_end' => 'date',
        'overall_rating' => 'decimal:1',
        'goals_achievement' => 'decimal:1',
        'technical_skills' => 'decimal:1',
        'communication_skills' => 'decimal:1',
        'teamwork' => 'decimal:1',
        'leadership' => 'decimal:1',
        'initiative' => 'decimal:1',
    ];

    public function employee()
    {
        return $this->belongsTo(Employee::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(Employee::class, 'reviewer_id');
    }

    public function getReviewPeriodAttribute()
    {
        return $this->review_period_start->format('M d') . ' - ' . $this->review_period_end->format('M d, Y');
    }

    public function getAverageRatingAttribute()
    {
        $ratings = [
            $this->goals_achievement,
            $this->technical_skills,
            $this->communication_skills,
            $this->teamwork,
            $this->leadership,
            $this->initiative,
        ];

        $validRatings = array_filter($ratings, function ($rating) {
            return $rating !== null;
        });

        return count($validRatings) > 0 ? round(array_sum($validRatings) / count($validRatings), 1) : 0;
    }

    public function getIsCompletedAttribute()
    {
        return $this->status === 'completed';
    }

    public function getIsDraftAttribute()
    {
        return $this->status === 'draft';
    }

    public function getIsPendingAttribute()
    {
        return in_array($this->status, ['pending_employee', 'pending_manager']);
    }

    public function scopeByEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    public function scopeByReviewer($query, $reviewerId)
    {
        return $query->where('reviewer_id', $reviewerId);
    }

    public function scopeByPeriod($query, $startDate, $endDate)
    {
        return $query->where('review_period_start', '>=', $startDate)
                    ->where('review_period_end', '<=', $endDate);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['pending_employee', 'pending_manager']);
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }
}