<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'business_id',
        'amount',
        'currency',
        'type',
        'status',
        'reference'
    ];
}
