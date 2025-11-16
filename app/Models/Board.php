<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Board extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'workspace_id',
        'view_type',
    ];

    /* -------------------------
       RELATIONSHIPS
    -------------------------- */

    // Each board belongs to one workspace
    public function workspace()
    {
        return $this->belongsTo(Workspace::class);
    }

    // Each board can have many folders
    public function folders()
    {
        return $this->hasMany(Folder::class);
    }


    // Each board can have many tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    /* -------------------------
       HELPER METHODS
    -------------------------- */

    // Get total number of tasks in this board
    public function taskCount()
    {
        return $this->tasks()->count();
    }

    // Check if the board is of a specific view type
    public function isViewType($type)
    {
        return $this->view_type === $type;
    }
}
