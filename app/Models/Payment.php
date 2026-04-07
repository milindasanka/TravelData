<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'business_id',
        'user_id',
        'agent_code',
        'amount',
        'type',
        'payment_date',
        'payment_time',
        'slip_path',
        'remarks',
        'status',
        'admin_note',
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
