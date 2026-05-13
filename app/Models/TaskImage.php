<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TaskImage extends Model
{
    protected $fillable = ['path', 'task_id'];

    protected function imageUrl(): Attribute
    {
        return Attribute::make(
            get: fn() => $this->path ? Storage::url($this->path) : asset('images/default.png'),
        );
    }
}
