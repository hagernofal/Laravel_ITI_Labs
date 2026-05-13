<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\SoftDeletes;
class Task extends Model
{
    use HasFactory;
    protected $fillable = [
        "title",
        "description",
        "due_date",
        "user_id",
        "priority",
        "status",
        "assignee_id"
    ];
    protected $casts = [
        'priority' => 'string',
        'status' => 'string',
        'due_date' => 'date',
    ];
    public function assignee()
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, "user_id");
    }

    public function comments()
    {
        return $this->morphMany(Comment::class, "commentable");
    }
    public function images()
    {
        return $this->hasMany(TaskImage::class , "task_id");
    }
use Sluggable;

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

// public function getRouteKeyName()
// {
//     return 'slug';
// }
}
