<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FlightTicket extends Model
{
    protected $table = 'flt_tickets';

    protected $fillable = [
        'pnr_id',
        'passenger_id',
        'ticket_number',
        'status',
        'issued_at',
        'raw_response',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
    ];

    public function pnrRecord(): BelongsTo
    {
        return $this->belongsTo(PnrRecord::class, 'pnr_id');
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(FltPassenger::class, 'passenger_id');
    }
}
