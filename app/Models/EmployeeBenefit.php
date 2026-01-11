<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeBenefit extends Model
{
    protected $fillable = [
        'employee_id',
        'benefit_id',
        'effective_from',
        'effective_to',
        'status',
        'amount',
        'notes',
    ];

    protected $casts = [
        'effective_from' => 'date',
        'effective_to' => 'date',
        'amount' => 'decimal:2',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function benefit(): BelongsTo
    {
        return $this->belongsTo(Benefit::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active' && 
               $this->effective_from <= now()->date() && 
               ($this->effective_to === null || $this->effective_to >= now()->date());
    }
}
