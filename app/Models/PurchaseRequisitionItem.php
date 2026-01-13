<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseRequisitionItem extends Model
{
    protected $fillable = [
        'purchase_requisition_id',
        'item_name',
        'item_name_lo',
        'description',
        'item_code',
        'category',
        'quantity',
        'unit_of_measure',
        'estimated_unit_price',
        'estimated_total_price',
        'currency',
        'preferred_vendor_id',
        'vendor_notes',
        'specifications',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'estimated_unit_price' => 'decimal:2',
        'estimated_total_price' => 'decimal:2',
    ];

    // Relationships
    public function purchaseRequisition(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequisition::class);
    }

    public function preferredVendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class, 'preferred_vendor_id');
    }

    // Calculate total price
    public function calculateTotalPrice(): void
    {
        $this->estimated_total_price = $this->quantity * $this->estimated_unit_price;
        $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            // Auto-calculate total price
            $item->estimated_total_price = $item->quantity * $item->estimated_unit_price;
        });

        static::saved(function ($item) {
            // Update parent PR total
            if ($item->purchaseRequisition) {
                $item->purchaseRequisition->calculateTotal();
            }
        });

        static::deleted(function ($item) {
            // Update parent PR total after deletion
            if ($item->purchaseRequisition) {
                $item->purchaseRequisition->calculateTotal();
            }
        });
    }
}
