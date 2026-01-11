<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExitInterview extends Model
{
    protected $fillable = [
        'resignation_id',
        'interview_date',
        'interviewed_by',
        'feedback',
        'suggestions',
        'would_rehire',
        'overall_experience',
    ];

    protected $casts = [
        'interview_date' => 'date',
    ];

    public function resignation(): BelongsTo
    {
        return $this->belongsTo(Resignation::class);
    }

    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewed_by');
    }
}
