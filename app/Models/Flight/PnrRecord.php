<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PnrRecord extends Model
{
    protected $table = 'flt_pnr_records';

    protected $fillable = [
        'offer_id',
        'user_id',
        'pnr_locator',
        'amadeus_session_id',
        'status',
        'total_price',
        'currency',
        'fare_basis',
        'ticket_time_limit',
        'raw_pnr_response',
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'ticket_time_limit' => 'datetime',
    ];

    public function offer(): BelongsTo
    {
        return $this->belongsTo(FlightOffer::class, 'offer_id');
    }

    public function passengers(): HasMany
    {
        return $this->hasMany(FltPassenger::class, 'pnr_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(FlightTicket::class, 'pnr_id');
    }

    public function segments(): HasMany
    {
        return $this->hasMany(PnrSegment::class, 'pnr_id');
    }
}
