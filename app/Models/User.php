<?php
// app/Models/User.php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'vehicle_type',
        'plate_number',
        'current_lat',
        'current_lng',
        'is_available',
        'is_online',      // <<< para sa online / offline status
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_available'      => 'boolean',
        'is_online'         => 'boolean',   // <<< cast as boolean
    ];

    public function passengerRides()
    {
        return $this->hasMany(Ride::class, 'passenger_id');
    }

    public function driverRides()
    {
        return $this->hasMany(Ride::class, 'driver_id');
    }

    public function isDriver()
    {
        return $this->role === 'driver';
    }

    public function isPassenger()
    {
        return $this->role === 'passenger';
    }

    public function availabilitySchedules()
    {
        return $this->hasMany(AvailabilitySchedule::class);
    }
}
