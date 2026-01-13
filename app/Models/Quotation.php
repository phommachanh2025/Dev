<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Quotation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'quotation_number',
        'purchase_requisition_id',
        'vendor_id',
        'vendor_quotation_ref',
        'quotation_date',
        'valid_until',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'shipping_cost',
        'total_amount',
        'currency',
        'payment_terms',
        'delivery_terms',
        'delivery_days',
        'status',
        'is_selected',
        'selection_reason',
        'selected_by',
        'selected_at',
        'price_score',
        'delivery_score',
        'overall_score',
        'notes',
        'attachments',
        'created_by',
    ];

    protected $casts = [
        'quotation_date' => 'date',
        'valid_until' => 'date',
        'selected_at' => 'datetime',
        'is_selected' => 'boolean',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'price_score' => 'decimal:2',
        'delivery_score' => 'decimal:2',
        'overall_score' => 'decimal:2',
        'delivery_days' => 'integer',
        'attachments' => 'array',
    ];

    // Relationships
    public function purchaseRequisition(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequisition::class);
    }

    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function selector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'selected_by');
    }

    // Scopes
    public function scopeForRequisition($query, $requisitionId)
    {
        return $query->where('purchase_requisition_id', $requisitionId);
    }

    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeSelected($query)
    {
        return $query->where('is_selected', true);
    }

    public function scopeValid($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('valid_until')
                ->orWhere('valid_until', '>=', now());
        })->whereNotIn('status', ['expired', 'rejected']);
    }

    // Helper methods
    public static function generateQuotationNumber(): string
    {
        $year = date('Y');
        $lastQuotation = self::where('quotation_number', 'like', "QT-{$year}-%")
            ->orderBy('quotation_number', 'desc')
            ->first();

        if ($lastQuotation) {
            $lastNumber = intval(substr($lastQuotation->quotation_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "QT-{$year}-{$newNumber}";
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('line_total');
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount + $this->shipping_cost;
        $this->save();
    }

    public function calculateScores(): void
    {
        // Get all quotations for the same requisition
        $allQuotations = self::forRequisition($this->purchase_requisition_id)
            ->whereIn('status', ['received', 'under_review'])
            ->get();

        if ($allQuotations->count() <= 1) {
            $this->price_score = 100;
            $this->delivery_score = 100;
            $this->overall_score = 100;
            $this->save();
            return;
        }

        // Price score (lower is better - inverse scale)
        $minPrice = $allQuotations->min('total_amount');
        $maxPrice = $allQuotations->max('total_amount');
        if ($maxPrice > $minPrice) {
            $this->price_score = 100 - (($this->total_amount - $minPrice) / ($maxPrice - $minPrice) * 100);
        } else {
            $this->price_score = 100;
        }

        // Delivery score (shorter delivery time is better - inverse scale)
        $minDays = $allQuotations->min('delivery_days') ?: 1;
        $maxDays = $allQuotations->max('delivery_days') ?: 1;
        if ($maxDays > $minDays && $this->delivery_days) {
            $this->delivery_score = 100 - (($this->delivery_days - $minDays) / ($maxDays - $minDays) * 100);
        } else {
            $this->delivery_score = 100;
        }

        // Overall score (weighted average: 60% price, 40% delivery)
        $this->overall_score = ($this->price_score * 0.6) + ($this->delivery_score * 0.4);

        $this->save();
    }

    public function select(User $user, ?string $reason = null): bool
    {
        if ($this->status !== 'under_review') {
            return false;
        }

        // Deselect other quotations for the same requisition
        self::forRequisition($this->purchase_requisition_id)
            ->where('id', '!=', $this->id)
            ->update([
                'is_selected' => false,
                'selected_by' => null,
                'selected_at' => null,
                'selection_reason' => null,
            ]);

        $this->is_selected = true;
        $this->selected_by = $user->id;
        $this->selected_at = now();
        $this->selection_reason = $reason;
        $this->status = 'accepted';

        return $this->save();
    }

    public function reject(): bool
    {
        if (!in_array($this->status, ['received', 'under_review'])) {
            return false;
        }

        $this->status = 'rejected';
        $this->is_selected = false;
        return $this->save();
    }

    public function checkExpiry(): void
    {
        if ($this->valid_until && $this->valid_until < now() && !in_array($this->status, ['accepted', 'rejected', 'expired'])) {
            $this->status = 'expired';
            $this->save();
        }
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($quotation) {
            if (empty($quotation->quotation_number)) {
                $quotation->quotation_number = static::generateQuotationNumber();
            }
            if (empty($quotation->created_by)) {
                $quotation->created_by = auth()->id();
            }
            if (empty($quotation->quotation_date)) {
                $quotation->quotation_date = now();
            }
        });
    }
}
