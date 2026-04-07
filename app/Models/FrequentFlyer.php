<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FrequentFlyer extends Model
{
    protected $fillable = [
        'passenger_id',
        'airline_id',
        'flyer_number',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }
}
