<?php
// app/Models/ArchivedUser.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArchivedUser extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_data',
        'original_user_id',
        'user_type',
        'archived_by',
        'reason',
        'archived_at'
    ];

    protected $casts = [
        'user_data' => 'array',
        'archived_at' => 'datetime'
    ];

    public function getFormattedArchivedAtAttribute()
    {
        return $this->archived_at->format('M d, Y h:i A');
    }

    public function getUserNameAttribute()
    {
        return $this->user_data['name'] ?? 'Unknown';
    }

    public function getUserEmailAttribute()
    {
        return $this->user_data['email'] ?? 'No email';
    }
}