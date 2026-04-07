<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class FlightOffer extends Model
{
    protected $table = 'flt_flight_offers';

    protected $fillable = [
        'search_id',
        'recommendation_id',
        'airline_code',
        'airline_name',
        'flight_number',
        'departure_airport',
        'arrival_airport',
        'departure_time',
        'arrival_time',
        'duration',
        'stops',
        'cabin_class',
        'fare_basis',
        'total_price',
        'currency',
        'tax_amount',
        'baggage_info',
        'booking_class',
        'raw_segment_data',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'total_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'stops' => 'integer',
        'raw_segment_data' => 'array',
    ];

    public function search(): BelongsTo
    {
        return $this->belongsTo(FlightSearch::class, 'search_id');
    }

    public function pnrRecord(): HasOne
    {
        return $this->hasOne(PnrRecord::class, 'offer_id');
    }
}
