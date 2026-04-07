<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FlightSearch extends Model
{
    protected $table = 'flt_flight_searches';

    protected $fillable = [
        'session_id',
        'user_id',
        'origin',
        'destination',
        'departure_date',
        'return_date',
        'adults',
        'children',
        'infants',
        'cabin_class',
        'trip_type',
        'raw_request',
        'raw_response',
    ];

    protected $casts = [
        'departure_date' => 'date',
        'return_date' => 'date',
        'adults' => 'integer',
        'children' => 'integer',
        'infants' => 'integer',
    ];

    public function offers(): HasMany
    {
        return $this->hasMany(FlightOffer::class, 'search_id');
    }
}
