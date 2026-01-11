<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Deduction extends Model
{
    protected $fillable = [
        'name',
        'description',
        'type',
        'amount',
        'frequency',
        'calculation_rule',
        'is_mandatory',
        'is_active',
        'effective_from',
        'effective_to',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'is_mandatory' => 'boolean',
        'is_active' => 'boolean',
        'effective_from' => 'date',
        'effective_to' => 'date',
    ];

    public function employeeDeductions(): HasMany
    {
        return $this->hasMany(EmployeeDeduction::class);
    }

    public function isActive(): bool
    {
        return $this->is_active && 
               $this->effective_from <= now()->date() && 
               ($this->effective_to === null || $this->effective_to >= now()->date());
    }
}
