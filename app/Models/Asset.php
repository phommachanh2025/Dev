<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'asset_number',
        'category_id',
        'name',
        'description',
        'brand',
        'model',
        'serial_number',
        'purchase_date',
        'purchase_price',
        'current_value',
        'currency',
        'supplier_id',
        'warranty_expiry',
        'location_id',
        'status',
        'condition',
        'qr_code',
        'photo',
        'notes',
        'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'warranty_expiry' => 'date',
        'purchase_price' => 'decimal:2',
        'current_value' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    public function location()
    {
        return $this->belongsTo(AssetLocation::class, 'location_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeByCategory($query, $categoryId)
    {
        return $query->where('category_id', $categoryId);
    }

    public function scopeByLocation($query, $locationId)
    {
        return $query->where('location_id', $locationId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'available');
    }

    public function getIsUnderWarrantyAttribute()
    {
        return $this->warranty_expiry && $this->warranty_expiry->isFuture();
    }

    public function getWarrantyExpiringSoonAttribute()
    {
        return $this->warranty_expiry &&
               $this->warranty_expiry->isBetween(now(), now()->addDays(30));
    }

    public function getDepreciatedValueAttribute()
    {
        if (!$this->purchase_price || !$this->purchase_date || !$this->category) {
            return $this->current_value ?? $this->purchase_price;
        }

        $depreciationRate = $this->category->depreciation_rate ?? 0;
        if ($depreciationRate == 0) {
            return $this->purchase_price;
        }

        $yearsSincePurchase = Carbon::parse($this->purchase_date)->diffInYears(now());
        $depreciationAmount = ($this->purchase_price * $depreciationRate / 100) * $yearsSincePurchase;
        $depreciated = $this->purchase_price - $depreciationAmount;

        return max(0, $depreciated);
    }

    public static function generateAssetNumber()
    {
        $year = date('Y');
        $lastAsset = self::where('asset_number', 'like', "AST-{$year}-%")
                         ->orderBy('asset_number', 'desc')
                         ->first();

        if ($lastAsset) {
            $lastNumber = intval(substr($lastAsset->asset_number, -4));
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }

        return "AST-{$year}-{$newNumber}";
    }
}
