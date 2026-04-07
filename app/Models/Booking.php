<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booking extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_id',
        'user_id',
        'airline_id',
        'pnr',
        'module',
        'flight_code',
        'flight_number',
        'airline_code',
        'departure_airport',
        'arrival_airport',
        'departure_city',
        'arrival_city',
        'departure_at',
        'arrival_at',
        // Primary contact (reference only - passengers stored in passengers table)
        'primary_passenger_name',
        'primary_email',
        'primary_phone',
        // Fare details
        'fare_type',
        'fare_price',
        'fare_rules',
        'baggage_details',
        // Status
        'booking_status',
        'payment_status',
        'cost',
        'total_amount',
        'currency',
        'price_breakdown', # New field
        'option_code',
        'manually_generated',
        'pnr_response',
        'notes',
    ];

    protected $casts = [
        'departure_at' => 'datetime',
        'arrival_at' => 'datetime',
        'cost' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'fare_price' => 'decimal:2',
        'fare_rules' => 'array',
        'baggage_details' => 'array',
        'price_breakdown' => 'array',
        'pnr_response' => 'array',
        'manually_generated' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Default values
    protected $attributes = [
        'module' => 'Flight',
        'booking_status' => 'pending',
        'payment_status' => 'unpaid',
        'currency' => 'LKR',
        'manually_generated' => false,
    ];

    // Relationships
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function airline()
    {
        return $this->belongsTo(AirLine::class, 'airline_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Scopes
    public function scopeForBusiness($query, $businessId)
    {
        return $query->where('business_id', $businessId);
    }

    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopePending($query)
    {
        return $query->where('booking_status', 'pending');
    }

    public function scopeConfirmed($query)
    {
        return $query->where('booking_status', 'confirmed');
    }

    public function scopePaid($query)
    {
        return $query->where('payment_status', 'paid');
    }

    // Accessors
    public function getFormattedCostAttribute()
    {
        return number_format($this->cost, 2);
    }

    public function getFormattedTotalAmountAttribute()
    {
        return number_format($this->total_amount, 2);
    }

    public function getFullFlightNumberAttribute()
    {
        return $this->flight_code . $this->flight_number;
    }

    public function getPassengerFirstNameAttribute()
    {
        return $this->passenger_details['firstName'] ?? null;
    }

    public function getPassengerSurnameAttribute()
    {
        return $this->passenger_details['surname'] ?? null;
    }

    public function passengers()
    {
        return $this->belongsToMany(Passenger::class, 'booking_passengers')
                    ->withPivot(['passenger_type', 'seat_number'])
                    ->withTimestamps();
    }
}
