<?php

namespace App\Models\FlightBookingModels;

use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $fillable = ['iata_code', 'name', 'iata_code_name','is_main_airport','continent','city'];
}
