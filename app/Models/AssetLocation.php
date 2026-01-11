<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'building',
        'floor',
        'room',
        'department_id',
        'responsible_person_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function responsiblePerson()
    {
        return $this->belongsTo(Employee::class, 'responsible_person_id');
    }

    public function assets()
    {
        return $this->hasMany(Asset::class, 'location_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function getFullLocationAttribute()
    {
        $parts = array_filter([$this->building, $this->floor, $this->room, $this->name]);
        return implode(' - ', $parts);
    }
}
