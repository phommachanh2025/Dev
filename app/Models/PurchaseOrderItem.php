<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrderItem extends Model
{
    protected $fillable = [
        'purchase_order_id',
        'purchase_requisition_item_id',
        'item_name',
        'item_name_lo',
        'description',
        'item_code',
        'quantity_ordered',
        'quantity_received',
        'unit_of_measure',
        'unit_price',
        'tax_rate',
        'discount_rate',
        'line_total',
        'currency',
        'expected_delivery_date',
        'actual_delivery_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'quantity_ordered' => 'decimal:2',
        'quantity_received' => 'decimal:2',
        'unit_price' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'discount_rate' => 'decimal:2',
        'line_total' => 'decimal:2',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
    ];

    // Relationships
    public function purchaseOrder(): BelongsTo
    {
        return $this->belongsTo(PurchaseOrder::class);
    }

    public function purchaseRequisitionItem(): BelongsTo
    {
        return $this->belongsTo(PurchaseRequisitionItem::class);
    }

    // Calculate line total
    public function calculateLineTotal(): void
    {
        $baseAmount = $this->quantity_ordered * $this->unit_price;
        $taxAmount = $baseAmount * ($this->tax_rate / 100);
        $discountAmount = $baseAmount * ($this->discount_rate / 100);
        $this->line_total = $baseAmount + $taxAmount - $discountAmount;
        $this->save();
    }

    // Receive items
    public function receiveQuantity(float $quantity): bool
    {
        if ($quantity <= 0 || ($this->quantity_received + $quantity) > $this->quantity_ordered) {
            return false;
        }

        $this->quantity_received += $quantity;

        // Update status
        if ($this->quantity_received >= $this->quantity_ordered) {
            $this->status = 'received';
            $this->actual_delivery_date = now();
        } elseif ($this->quantity_received > 0) {
            $this->status = 'partial';
        }

        return $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($item) {
            // Auto-calculate line total
            $baseAmount = $item->quantity_ordered * $item->unit_price;
            $taxAmount = $baseAmount * ($item->tax_rate / 100);
            $discountAmount = $baseAmount * ($item->discount_rate / 100);
            $item->line_total = $baseAmount + $taxAmount - $discountAmount;
        });

        static::saved(function ($item) {
            // Update parent PO totals
            if ($item->purchaseOrder) {
                $item->purchaseOrder->calculateTotals();
                $item->purchaseOrder->updateReceivingStatus();
            }
        });

        static::deleted(function ($item) {
            // Update parent PO totals after deletion
            if ($item->purchaseOrder) {
                $item->purchaseOrder->calculateTotals();
                $item->purchaseOrder->updateReceivingStatus();
            }
        });
    }
}
