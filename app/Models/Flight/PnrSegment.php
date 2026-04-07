<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PnrSegment extends Model
{
    protected $table = 'flt_pnr_segments';

    protected $fillable = [
        'pnr_id',
        'segment_number',
        'airline_code',
        'flight_number',
        'departure_airport',
        'arrival_airport',
        'departure_datetime',
        'arrival_datetime',
        'booking_class',
        'status',
        'equipment_type',
    ];

    protected $casts = [
        'departure_datetime' => 'datetime',
        'arrival_datetime' => 'datetime',
        'segment_number' => 'integer',
    ];

    public function pnrRecord(): BelongsTo
    {
        return $this->belongsTo(PnrRecord::class, 'pnr_id');
    }
}
