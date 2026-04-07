<?php

namespace App\Http\Requests\Flight;

use Illuminate\Foundation\Http\FormRequest;

class FlightSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'origin' => 'required|string|size:3',
            'destination' => 'required|string|size:3',
            'departure_date' => 'required|date|after_or_equal:today',
            'return_date' => 'nullable|date|after_or_equal:departure_date',
            'adults' => 'required|integer|min:1|max:9',
            'children' => 'nullable|integer|min:0|max:8',
            'infants' => 'nullable|integer|min:0|max:4',
            'cabin_class' => 'nullable|string|in:Y,W,C,F,M',
            'trip_type' => 'required|string|in:one_way,round_trip,multi_city',
            'segments' => 'nullable|array',
            'segments.*.origin' => 'required_with:segments|string|size:3',
            'segments.*.destination' => 'required_with:segments|string|size:3',
            'segments.*.departure_date' => 'required_with:segments|date',
        ];
    }
}
