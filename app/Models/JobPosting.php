<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class JobPosting extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'department',
        'position_type',
        'salary_min',
        'salary_max',
        'currency',
        'posted_date',
        'closing_date',
        'status',
        'vacancy_count',
        'created_by'
    ];

    protected $casts = [
        'posted_date' => 'date',
        'closing_date' => 'date',
        'salary_min' => 'decimal:2',
        'salary_max' => 'decimal:2',
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'job_applications');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getActiveApplicationsCount()
    {
        return $this->applications()
            ->whereNotIn('status', ['rejected', 'hired'])
            ->count();
    }
}
