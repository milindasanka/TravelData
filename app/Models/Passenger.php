<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Passenger extends Model
{
    protected $fillable = [
        'business_id',
        'booking_id',
        'nationality',
        'title',
        'first_name',
        'last_name',
        'date_of_birth',
        'gender',
        'passport_number',
        'passport_expiry',
        'email',
        'phone',
        'country_code',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'passport_expiry' => 'date',
    ];

    public function frequentFlyers()
    {
        return $this->hasMany(FrequentFlyer::class);
    }

    public function bookings()
    {
        return $this->belongsToMany(Booking::class, 'booking_passengers')
            ->withPivot(['passenger_type', 'seat_number'])
            ->withTimestamps();
    }
}
