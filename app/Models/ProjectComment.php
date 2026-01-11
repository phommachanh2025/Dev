<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProjectComment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'project_id',
        'task_id',
        'user_id',
        'comment',
        'parent_comment_id',
        'mentioned_users',
        'attachments',
        'is_edited',
        'edited_at',
    ];

    protected $casts = [
        'mentioned_users' => 'array',
        'attachments' => 'array',
        'is_edited' => 'boolean',
        'edited_at' => 'datetime',
    ];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function task()
    {
        return $this->belongsTo(ProjectTask::class, 'task_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parentComment()
    {
        return $this->belongsTo(ProjectComment::class, 'parent_comment_id');
    }

    public function replies()
    {
        return $this->hasMany(ProjectComment::class, 'parent_comment_id');
    }

    public function scopeParentComments($query)
    {
        return $query->whereNull('parent_comment_id');
    }

    public function scopeReplies($query)
    {
        return $query->whereNotNull('parent_comment_id');
    }

    public function markAsEdited()
    {
        $this->is_edited = true;
        $this->edited_at = now();
        $this->save();
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($comment) {
            if (is_null($comment->user_id)) {
                $comment->user_id = auth()->id();
            }
        });
    }
}
