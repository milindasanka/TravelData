<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'avatar',
        'agent_code',
        'business_name',
        'br_no',
        'wallet_id',
        'markup_type',
        'markup_value',
        'status'
    ];

    public function users(){
        return $this->hasMany(User::class);
    }

    public function wallet()
    {
        return $this->hasOne(Wallet::class);
    }

    public function airlines()
    {
        return $this->belongsToMany(Airline::class, 'business_airlines')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function passengers()
    {
        return $this->belongsToMany(Passenger::class, 'booking_passengers')
                    ->withPivot(['passenger_type', 'seat_number'])
                    ->withTimestamps();
    }

    protected $casts = [
        'deleted_at' => 'datetime',
    ];


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($business) {
            if (empty($business->agent_code)) {
                $lastBusiness = static::orderBy('id', 'desc')->first();
                $nextNumber = $lastBusiness ? ((int) filter_var($lastBusiness->agent_code, FILTER_SANITIZE_NUMBER_INT) + 1) : 1;
                $business->agent_code = 'SUB' . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
            }
        });
    }
}
