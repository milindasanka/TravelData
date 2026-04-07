<?php

namespace App\Models\FlightBookingModels;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BookmarkedFlight extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'flight_data',
        'search_data',
    ];

    protected $casts = [
        'flight_data' => 'array',
        'search_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }
}
