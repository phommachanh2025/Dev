<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinalSettlement extends Model
{
    protected $fillable = [
        'resignation_id',
        'settlement_date',
        'basic_salary',
        'allowances',
        'outstanding_leave_payout',
        'gratuity',
        'deductions',
        'total_payout',
        'amount_paid',
        'payment_status',
        'payment_date',
        'payment_method',
        'notes',
    ];

    protected $casts = [
        'settlement_date' => 'date',
        'payment_date' => 'date',
        'basic_salary' => 'decimal:2',
        'allowances' => 'decimal:2',
        'outstanding_leave_payout' => 'decimal:2',
        'gratuity' => 'decimal:2',
        'deductions' => 'decimal:2',
        'total_payout' => 'decimal:2',
        'amount_paid' => 'decimal:2',
    ];

    public function resignation(): BelongsTo
    {
        return $this->belongsTo(Resignation::class);
    }

    public function calculateTotalPayout(): float
    {
        $total = ($this->basic_salary ?? 0) +
                 ($this->allowances ?? 0) +
                 ($this->outstanding_leave_payout ?? 0) +
                 ($this->gratuity ?? 0) -
                 ($this->deductions ?? 0);
        
        return round($total, 2);
    }

    public function markAsPaid(): void
    {
        $this->update([
            'payment_status' => 'paid',
            'payment_date' => now(),
            'amount_paid' => $this->total_payout,
        ]);
    }
}
