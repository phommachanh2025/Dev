<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inventory extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'warehouse_id',
        'warehouse_location_id',
        'asset_id',
        'sku',
        'batch_number',
        'serial_number',
        'quantity',
        'reserved_quantity',
        'available_quantity',
        'unit',
        'unit_cost',
        'total_value',
        'manufacturing_date',
        'expiry_date',
        'reorder_level',
        'max_level',
        'status',
        'notes',
        'custom_fields',
        'last_counted_at',
    ];

    protected $casts = [
        'custom_fields' => 'array',
        'quantity' => 'decimal:2',
        'reserved_quantity' => 'decimal:2',
        'available_quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
        'total_value' => 'decimal:2',
        'reorder_level' => 'decimal:2',
        'max_level' => 'decimal:2',
        'manufacturing_date' => 'date',
        'expiry_date' => 'date',
        'last_counted_at' => 'datetime',
    ];

    // Relationships
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function warehouseLocation(): BelongsTo
    {
        return $this->belongsTo(WarehouseLocation::class);
    }

    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class);
    }

    // Helper methods
    public function needsReorder(): bool
    {
        return $this->available_quantity <= $this->reorder_level;
    }

    public function isExpiringSoon(int $days = 30): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->diffInDays(now()) <= $days;
    }

    public function isExpired(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }
        return $this->expiry_date->isPast();
    }

    public function updateAvailableQuantity(): void
    {
        $this->available_quantity = $this->quantity - $this->reserved_quantity;
        $this->save();
    }

    public function updateTotalValue(): void
    {
        $this->total_value = $this->quantity * $this->unit_cost;
        $this->save();
    }
}
