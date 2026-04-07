<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AirLine extends Model
{

    protected $fillable = [
        'name',
        'logo',
        'code',
        'status',
        'commission'
    ];

    public function businessAirlines()
    {
        return $this->hasMany(BusinessAirline::class);
    }

    public function businesses()
    {
        return $this->belongsToMany(Business::class, 'business_airlines')
            ->withPivot('status')
            ->withTimestamps();
    }

    public function calculatePriceAfterDeduction($originalPrice)
    {
        $price = floatval($originalPrice);

        if ($this->type === 'commission') {
            // Apply percentage commission
            $commissionPercent = floatval($this->value);
            $deduction = ($price * $commissionPercent) / 100;
            $finalPrice = $price - $deduction;

            return [
                'original_price' => $price,
                'final_price' => $finalPrice,
                'deduction_type' => 'commission',
                'deduction_value' => $commissionPercent,
                'deduction_amount' => $deduction
            ];
        } elseif ($this->type === 'amount') {
            // Apply fixed amount deduction
            $deductionAmount = floatval($this->value);
            $finalPrice = $price - $deductionAmount;

            // Ensure price doesn't go below 0
            if ($finalPrice < 0) {
                $finalPrice = 0;
                $deductionAmount = $price;
            }

            return [
                'original_price' => $price,
                'final_price' => $finalPrice,
                'deduction_type' => 'amount',
                'deduction_value' => $deductionAmount,
                'deduction_amount' => $deductionAmount
            ];
        }

        // No deduction if type is not set
        return [
            'original_price' => $price,
            'final_price' => $price,
            'deduction_type' => 'none',
            'deduction_value' => 0,
            'deduction_amount' => 0
        ];
    }

}
