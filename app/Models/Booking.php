<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    /**
     * Match sa actual columns ng `bookings` table.
     */
    protected $fillable = [
        'user_id',
        'driver_id',

        'pickup_address',
        'pickup_lat',
        'pickup_lng',

        'destination_address',
        'destination_lat',
        'destination_lng',

        'distance',
        'fare',

        'status',
        'notes',
    ];

    protected $casts = [
        'pickup_lat'      => 'float',
        'pickup_lng'      => 'float',
        'destination_lat' => 'float',
        'destination_lng' => 'float',
        'distance'        => 'float',
        'fare'            => 'float',
    ];

    public function passenger()
    {
        // passenger = user_id sa table
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }
}
