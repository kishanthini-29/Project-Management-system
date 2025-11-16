<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attachment extends Model
{
    protected $fillable = ['task_id', 'file_path', 'type'];

    // Each attachment belongs to a task
    public function task()
    {
        return $this->belongsTo(Task::class);
    }
}
