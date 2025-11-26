<?php
// app/Models/AvailabilitySchedule.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AvailabilitySchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'available_date',
        'start_time',
        'end_time',
        'is_recurring',
        'recurring_pattern',
        'is_available',
        'notes'
    ];

    protected $casts = [
        'available_date' => 'date',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'is_recurring' => 'boolean',
        'is_available' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope for available schedules
    public function scopeAvailable($query)
    {
        return $query->where('is_available', true);
    }

    // Scope for future schedules
    public function scopeFuture($query)
    {
        return $query->where('available_date', '>=', now()->toDateString());
    }

    // Get formatted time range
    public function getTimeRangeAttribute()
    {
        return date('g:i A', strtotime($this->start_time)) . ' - ' . date('g:i A', strtotime($this->end_time));
    }

    // Check if schedule is active now
    public function getIsActiveNowAttribute()
    {
        $now = now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');
        
        return $this->available_date == $today && 
               $this->start_time <= $currentTime && 
               $this->end_time >= $currentTime &&
               $this->is_available;
    }
}