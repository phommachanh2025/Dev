<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VendorProduct extends Model
{
    protected $fillable = [
        'vendor_id',
        'product_code',
        'product_name',
        'product_name_lo',
        'description',
        'unit_of_measure',
        'unit_price',
        'currency',
        'category',
        'is_available',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    // Relationships
    public function vendor(): BelongsTo
    {
        return $this->belongsTo(Vendor::class);
    }

    // Scopes
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }
}
