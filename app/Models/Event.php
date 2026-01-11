<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Event extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'status',
        'priority',
        'attendees',
        'created_by',
        'is_recurring',
        'recurring_pattern'
    ];

    protected $casts = [
        'event_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'attendees' => 'array',
        'is_recurring' => 'boolean'
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', today())
                    ->where('status', '!=', 'cancelled')
                    ->orderBy('event_date')
                    ->orderBy('start_time');
    }

    public function scopeToday($query)
    {
        return $query->where('event_date', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('event_date', [
            now()->startOfWeek(),
            now()->endOfWeek()
        ]);
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'scheduled' => 'blue',
            'ongoing' => 'green',
            'completed' => 'gray',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'green',
            'medium' => 'yellow',
            'high' => 'orange',
            'urgent' => 'red',
            default => 'gray'
        };
    }

    public function getTypeIconAttribute()
    {
        return match($this->type) {
            'meeting' => 'bi-people',
            'training' => 'bi-book',
            'holiday' => 'bi-calendar-heart',
            'maintenance' => 'bi-tools',
            'announcement' => 'bi-megaphone',
            'deadline' => 'bi-clock',
            default => 'bi-calendar-event'
        };
    }

    public function getFormattedDateAttribute()
    {
        return $this->event_date->format('M d, Y');
    }

    public function getTimeRangeAttribute()
    {
        if (!$this->start_time) return null;
        
        $start = $this->start_time->format('H:i');
        $end = $this->end_time ? $this->end_time->format('H:i') : null;
        
        return $end ? "$start - $end" : $start;
    }

    public function isToday()
    {
        return $this->event_date->isToday();
    }

    public function isOverdue()
    {
        return $this->event_date->isPast() && $this->status === 'scheduled';
    }
}
