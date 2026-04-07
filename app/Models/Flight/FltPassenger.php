<?php

namespace App\Models\Flight;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FltPassenger extends Model
{
    protected $table = 'flt_passengers';

    protected $fillable = [
        'pnr_id',
        'type',
        'title',
        'first_name',
        'last_name',
        'date_of_birth',
        'nationality',
        'passport_number',
        'passport_expiry',
        'passport_country',
        'email',
        'phone',
        'gender',
        'frequent_flyer_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'passport_expiry' => 'date',
    ];

    public function pnrRecord(): BelongsTo
    {
        return $this->belongsTo(PnrRecord::class, 'pnr_id');
    }

    public function tickets(): HasMany
    {
        return $this->hasMany(FlightTicket::class, 'passenger_id');
    }
}
