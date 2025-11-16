<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // Allow mass assignment for these fields
    protected $fillable = [
        'user_id',
        'message',
        'read_at',
    ];

    // Cast 'read_at' as datetime
    protected $casts = [
        'read_at' => 'datetime',
    ];

    // Define relationship to User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
