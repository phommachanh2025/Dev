<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
        'purchase_requisition_item_id',
        'item_name',
        'item_name_lo',
        'description',
        'vendor_item_code',
        'brand',
        'model',
        'quantity',
        'unit_of_measure',
        'unit_price',
        'tax_rate',
        'discount_rate',
        'line_total',
        'currency',
        'delivery_days',
        'availability',
        'specifications',
        'meets_requirements',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'line_total' => 'decimal:2',
        'delivery_days' => 'integer',
        'meets_requirements' => 'boolean',
    ];

    // Relationships
    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function purchaseRequisitionItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequisitionItem::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            // Auto-calculate line total
            $baseAmount = $item->quantity * $item->unit_price;
            $taxAmount = $baseAmount * ($item->tax_rate / 100);
            $discountAmount = $baseAmount * ($item->discount_rate / 100);
            $item->line_total = $baseAmount + $taxAmount - $discountAmount;
        });

        static::saved(function ($item) {
            // Update parent quotation totals and scores
            if ($item->quotation) {
                $item->quotation->calculateTotals();
                $item->quotation->calculateScores();
            }
        });

        static::deleted(function ($item) {
            // Update parent quotation totals after deletion
            if ($item->quotation) {
                $item->quotation->calculateTotals();
                $item->quotation->calculateScores();
            }
        });
    }
}
