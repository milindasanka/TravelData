<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    protected $fillable=[
        'balance',
        'currency_id',
        'business_id'
    ];

    public function currency(){
       return $this->belongsTo(Currency::class);
    }

    public function business()
    {
        $this->belongsTo(Business::class);
    }
}
