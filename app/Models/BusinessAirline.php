<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessAirline extends Model
{
    protected $fillable = ['business_id', 'air_line_id', 'status'];

    public function airline()
    {
        return $this->belongsTo(AirLine::class);
    }
}
