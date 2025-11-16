<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'due_date',
        'status',
        'board_id',
        'folder_id',
        'created_by'
    ];

    // Cast due_date to Carbon instance
    protected $casts = [
        'due_date' => 'datetime',
    ];

    // Task belongs to a folder
    public function folder()
    {
        return $this->belongsTo(Folder::class);
    }

    // Task belongs to a board
    public function board()
    {
        return $this->belongsTo(Board::class);
    }

    // Task belongs to a user (creator)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Task has many attachments
    public function attachments()
    {
        return $this->hasMany(Attachment::class);
    }
}
