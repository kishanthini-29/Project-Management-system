<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Folder extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'board_id',
        'parent_id',
        'description',
        'color',
        'created_by',
    ];

    // Relationship: Folder belongs to a board
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // Relationship: Folder may have a parent folder
    public function parent()
    {
        return $this->belongsTo(Folder::class, 'parent_id');
    }

    // Relationship: Folder may have tasks
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }

    // Relationship: Folder creator (user)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
