<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Passenger;
use Illuminate\Support\Facades\Auth;

class PassengerController extends Controller
{
    public function search(Request $request)
    {
        $user = Auth::user();
        $businessId = $user->business_id;

        if (!$businessId) {
            return response()->json([]);
        }

        $term = $request->query('query');

        $query = Passenger::where('business_id', $businessId);

        if ($term) {
            $query->where(function ($q) use ($term) {
                $q->where('first_name', 'like', "%{$term}%")
                  ->orWhere('last_name', 'like', "%{$term}%")
                  ->orWhere('passport_number', 'like', "%{$term}%");
            });
        }

        $passengers = $query->limit(20)->get();

        return response()->json($passengers);
    }
}
