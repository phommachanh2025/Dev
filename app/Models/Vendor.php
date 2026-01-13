<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vendor extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'vendor_code',
        'name',
        'name_en',
        'name_lo',
        'contact_person',
        'phone',
        'email',
        'address',
        'tax_id',
        'website',
        'company_registration',
        'rating',
        'total_orders',
        'total_spent',
        'performance_rating',
        'product_categories',
        'vendor_type',
        'payment_terms',
        'currency',
        'notes',
        'is_active',
        'is_verified',
        'verified_at',
        'created_by',
    ];

    protected $casts = [
        'product_categories' => 'array',
        'is_active' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
        'rating' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'total_orders' => 'integer',
    ];

    // Relationships
    public function contacts(): HasMany
    {
        return $this->hasMany(VendorContact::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(VendorProduct::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeTopRated($query, $minRating = 4.0)
    {
        return $query->where('rating', '>=', $minRating);
    }

    // Helper methods
    public static function generateVendorCode(): string
    {
        $year = date('Y');
        $lastVendor = self::where('vendor_code', 'like', "VEN-{$year}-%")
            ->orderBy('vendor_code', 'desc')
            ->first();

        if ($lastVendor) {
            $lastNumber = intval(substr($lastVendor->vendor_code, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "VEN-{$year}-{$newNumber}";
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($vendor) {
            if (empty($vendor->vendor_code)) {
                $vendor->vendor_code = static::generateVendorCode();
            }
            $vendor->created_by = auth()->id();
        });
    }
}
