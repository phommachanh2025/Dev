<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectDocument extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'task_id',
        'document_type',
        'title',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'version',
        'is_latest',
        'is_public',
        'uploaded_by',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'is_latest' => 'boolean',
        'is_public' => 'boolean',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function task()
    {
        return $this->belongsTo(ProjectTask::class, 'task_id');
    }

    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function scopeLatest Query($query)
    {
        return $query->where('is_latest', true);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function getFileSizeMbAttribute()
    {
        return round($this->file_size / (1024 * 1024), 2);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($document) {
            $document->uploaded_by = auth()->id();
        });
    }
}
