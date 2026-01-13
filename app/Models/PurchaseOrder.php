<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'po_number',
        'purchase_requisition_id',
        'vendor_id',
        'title',
        'description',
        'order_date',
        'expected_delivery_date',
        'actual_delivery_date',
        'subtotal',
        'tax_amount',
        'discount_amount',
        'shipping_cost',
        'total_amount',
        'currency',
        'payment_terms',
        'payment_status',
        'amount_paid',
        'status',
        'delivery_address',
        'delivery_contact',
        'delivery_phone',
        'vendor_reference',
        'internal_reference',
        'created_by',
        'approved_by',
        'approved_at',
        'notes',
        'attachments',
    ];

    protected $casts = [
        'order_date' => 'date',
        'expected_delivery_date' => 'date',
        'actual_delivery_date' => 'date',
        'approved_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'amount_paid' => 'decimal:2',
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
        return $this->hasMany(PurchaseOrderItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Scopes
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function scopeSent($query)
    {
        return $query->where('status', 'sent');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('status', 'confirmed');
    }

    public function scopeReceived($query)
    {
        return $query->where('status', 'received');
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['sent', 'confirmed', 'partial']);
    }

    public function scopeOverdue($query)
    {
        return $query->where('expected_delivery_date', '<', now())
            ->whereNotIn('status', ['received', 'completed', 'cancelled']);
    }

    // Helper methods
    public static function generatePONumber(): string
    {
        $year = date('Y');
        $lastPO = self::where('po_number', 'like', "PO-{$year}-%")
            ->orderBy('po_number', 'desc')
            ->first();

        if ($lastPO) {
            $lastNumber = intval(substr($lastPO->po_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "PO-{$year}-{$newNumber}";
    }

    public function calculateTotals(): void
    {
        $this->subtotal = $this->items()->sum('line_total');
        $this->total_amount = $this->subtotal + $this->tax_amount - $this->discount_amount + $this->shipping_cost;
        $this->save();
    }

    public function updatePaymentStatus(): void
    {
        if ($this->amount_paid >= $this->total_amount) {
            $this->payment_status = 'paid';
        } elseif ($this->amount_paid > 0) {
            $this->payment_status = 'partially_paid';
        } else {
            $this->payment_status = 'unpaid';
        }
        $this->save();
    }

    public function updateReceivingStatus(): void
    {
        $totalOrdered = $this->items()->sum('quantity_ordered');
        $totalReceived = $this->items()->sum('quantity_received');

        if ($totalReceived >= $totalOrdered) {
            $this->status = 'received';
        } elseif ($totalReceived > 0) {
            $this->status = 'partial';
        }
        $this->save();
    }

    public function canBeEdited(): bool
    {
        return $this->status === 'draft';
    }

    public function canBeSent(): bool
    {
        return $this->status === 'draft' && $this->items()->count() > 0;
    }

    public function canBeConfirmed(): bool
    {
        return $this->status === 'sent';
    }

    public function canReceiveItems(): bool
    {
        return in_array($this->status, ['confirmed', 'partial']);
    }

    public function canBeCancelled(): bool
    {
        return !in_array($this->status, ['received', 'completed', 'cancelled']);
    }

    // Status change methods
    public function send(): bool
    {
        if (!$this->canBeSent()) {
            return false;
        }

        $this->status = 'sent';
        return $this->save();
    }

    public function confirm(): bool
    {
        if (!$this->canBeConfirmed()) {
            return false;
        }

        $this->status = 'confirmed';
        return $this->save();
    }

    public function complete(): bool
    {
        if ($this->status !== 'received') {
            return false;
        }

        $this->status = 'completed';
        return $this->save();
    }

    public function cancel(): bool
    {
        if (!$this->canBeCancelled()) {
            return false;
        }

        $this->status = 'cancelled';
        return $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($po) {
            if (empty($po->po_number)) {
                $po->po_number = static::generatePONumber();
            }
            if (empty($po->created_by)) {
                $po->created_by = auth()->id();
            }
            if (empty($po->order_date)) {
                $po->order_date = now();
            }
        });
    }
}
