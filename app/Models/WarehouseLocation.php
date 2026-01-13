<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class WarehouseLocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'warehouse_id',
        'code',
        'name',
        'zone',
        'aisle',
        'rack',
        'level',
        'description',
        'capacity',
        'capacity_unit',
        'current_stock',
        'status',
        'is_pickable',
        'is_receivable',
        'barcode',
        'dimensions',
    ];

    protected $casts = [
        'dimensions' => 'array',
        'capacity' => 'decimal:2',
        'current_stock' => 'decimal:2',
        'is_pickable' => 'boolean',
        'is_receivable' => 'boolean',
    ];

    // Relationships
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function stockMovementsFrom(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'from_location_id');
    }

    public function stockMovementsTo(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'to_location_id');
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    // Helper methods
    public function getAvailableCapacity(): float
    {
        return $this->capacity - $this->current_stock;
    }

    public function isFull(): bool
    {
        return $this->status === 'full' || $this->current_stock >= $this->capacity;
    }

    public function isAvailable(): bool
    {
        return $this->status === 'active' && !$this->isFull();
    }
}
