<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Task;
class Comment extends Model
{
    protected $fillable = ['task_id', 'user_id', 'content'];

    // Each comment belongs to a task
    public function task()
    {
        return $this->belongsTo(Task::class);
    }

    // Each comment belongs to a user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
