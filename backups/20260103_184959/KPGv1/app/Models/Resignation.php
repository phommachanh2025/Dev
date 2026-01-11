<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Resignation extends Model
{

    protected $fillable = [
        'employee_id',
        'notice_date',
        'last_working_day',
        'reason',
        'notes',
        'status',
        'approved_by',
        'approved_at',
    ];

    protected $casts = [
        'notice_date' => 'date',
        'last_working_day' => 'date',
        'approved_at' => 'datetime',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by')->withDefault();
    }

    public function exitInterview(): HasOne
    {
        return $this->hasOne(ExitInterview::class);
    }

    public function finalSettlement(): HasOne
    {
        return $this->hasOne(FinalSettlement::class);
    }

    public function approve(User $user): void
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);
    }

    public function reject(): void
    {
        $this->update(['status' => 'rejected']);
    }

    public function markAsCompleted(): void
    {
        $this->update(['status' => 'completed']);
    }

    public function getNoticePeriodDays(): int
    {
        return $this->last_working_day->diffInDays($this->notice_date);
    }
}
