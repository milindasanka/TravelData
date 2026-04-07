<?php

namespace App\Http\Requests\Flight;

use Illuminate\Foundation\Http\FormRequest;

class CreatePNRRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'offer_id' => 'required|integer|exists:flt_flight_offers,id',
            'passengers' => 'required|array|min:1',
            'passengers.*.type' => 'required|string|in:ADT,CHD,INF',
            'passengers.*.title' => 'required|string|in:MR,MRS,MS,MSTR,MISS',
            'passengers.*.first_name' => 'required|string|max:50',
            'passengers.*.last_name' => 'required|string|max:50',
            'passengers.*.date_of_birth' => 'required|date|before:today',
            'passengers.*.gender' => 'required|string|in:M,F',
            'passengers.*.nationality' => 'nullable|string|size:2',
            'passengers.*.passport_number' => 'nullable|string|max:20',
            'passengers.*.passport_expiry' => 'nullable|date|after:today',
            'passengers.*.passport_country' => 'nullable|string|size:2',
            'passengers.*.email' => 'nullable|email',
            'passengers.*.phone' => 'nullable|string|max:20',
            'email' => 'required|email',
            'phone' => 'required|string|max:20',
        ];
    }
}
