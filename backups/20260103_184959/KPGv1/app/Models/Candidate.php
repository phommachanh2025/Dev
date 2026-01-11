<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Candidate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'summary',
        'location',
        'current_position',
        'experience_years',
        'qualification_level',
        'skills',
        'source',
        'status',
        'notes',
        'resume_path',
        'portfolio_url'
    ];

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    public function jobPostings()
    {
        return $this->belongsToMany(JobPosting::class, 'job_applications');
    }

    public function getFullNameAttribute()
    {
        return "{$this->first_name} {$this->last_name}";
    }
}
