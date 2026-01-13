<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'code',
        'name',
        'name_lo',
        'description',
        'type',
        'address',
        'province',
        'district',
        'phone',
        'email',
        'manager_id',
        'total_capacity',
        'used_capacity',
        'status',
        'is_main',
        'operating_hours',
    ];

    protected $casts = [
        'operating_hours' => 'array',
        'total_capacity' => 'decimal:2',
        'used_capacity' => 'decimal:2',
        'is_main' => 'boolean',
    ];

    // Relationships
    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(WarehouseLocation::class);
    }

    public function inventories(): HasMany
    {
        return $this->hasMany(Inventory::class);
    }

    public function stockMovementsFrom(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'from_warehouse_id');
    }

    public function stockMovementsTo(): HasMany
    {
        return $this->hasMany(StockMovement::class, 'to_warehouse_id');
    }

    public function stockAdjustments(): HasMany
    {
        return $this->hasMany(StockAdjustment::class);
    }

    // Helper methods
    public function getAvailableCapacity(): float
    {
        return $this->total_capacity - $this->used_capacity;
    }

    public function getCapacityPercentage(): float
    {
        if ($this->total_capacity == 0) {
            return 0;
        }
        return ($this->used_capacity / $this->total_capacity) * 100;
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
