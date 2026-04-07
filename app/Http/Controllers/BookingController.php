<?php

namespace App\Http\Controllers;

use App\Models\AirLine;
use App\Models\Booking;
use App\Models\Business;
use App\Models\FlightBookingModels\Airport;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\Log;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $user = auth()->user();

        // Base query
        $query = Booking::with(['airline', 'createdBy', 'business', 'passengers']);

        if ($user->role->power_level === 1) {
            // Admin sees ALL bookings across all businesses
            // No business_id restriction
        } else {
            // Non-admin: only see bookings within their business
            $query->where('business_id', $user->business_id);

            // And only their own bookings (optional)
            if ($request->input('view_all') !== 'true') {
                $query->where('user_id', $user->id);
            }
        }

        // Apply filters (these should work for both cases)
        if ($request->has('bookingId') && $request->bookingId) {
            $query->where('pnr', 'like', '%' . $request->bookingId . '%');
        }

        if ($request->has('bookingStatus') && $request->bookingStatus) {
            $query->where('booking_status', $request->bookingStatus);
        }

        if ($request->has('paymentStatus') && $request->paymentStatus) {
            $query->where('payment_status', $request->paymentStatus);
        }

        if ($request->has('bookingDateRange') && $request->bookingDateRange) {
            $dates = explode(',', $request->bookingDateRange);
            if (count($dates) == 2) {
                $query->whereBetween('created_at', [$dates[0], $dates[1]]);
            }
        }

        $bookings = $query->latest()
            ->paginate($request->input('per_page', 20))
            ->through(function ($booking) {
                // Parse passenger details from JSON
                $passengerDetails = is_string($booking->passenger_details)
                    ? json_decode($booking->passenger_details, true)
                    : $booking->passenger_details;

                $passengerDetails = $passengerDetails ?? [];

                // Parse fares details from JSON
                $fareRules = is_string($booking->fare_rules)
                    ? json_decode($booking->fare_rules, true)
                    : $booking->fare_rules;

                $baggageDetails = is_string($booking->baggage_details)
                    ? json_decode($booking->baggage_details, true)
                    : $booking->baggage_details;

                // Get subagent name (first user of the business)
                $subAgentName = $this->getSubAgentName($booking->business_id);

                // Parse dates
                $departureAt = $booking->departure_at ? \Carbon\Carbon::parse($booking->departure_at) : null;
                $arrivalAt = $booking->arrival_at ? \Carbon\Carbon::parse($booking->arrival_at) : null;

                return [
                    // Basic Info
                    'id' => $booking->id,
                    'booking_id' => $booking->id,
                    'booking_date' => $booking->created_at->timezone('Asia/Colombo')->toIso8601String(),
                    'pnr' => $booking->pnr,
                    'module' => $booking->module,

                    // Financial Info
                    'total_amount' => number_format($booking->total_amount, 2),
                    'ticket_fare' => number_format($booking->cost, 2),
                    'gst' => '0.00',
                    'tax' => '0.00',
                    'vat' => '0.00',
                    'total_cost' => number_format($booking->total_amount, 2),
                    'currency' => $booking->currency,

                    // Passenger Info
                    'sr' => '1',
                    'name' => $booking->primary_passenger_name,
                    'date_of_birth' => $passengerDetails['dateOfBirth'] ?? null,
                    'passport_no' => $passengerDetails['passportNumber'] ?? null,
                    'passport_expiry' => $passengerDetails['passportExpiry'] ?? null,

                    // Airline Info
                    'airline' => $booking->airline?->name ?? $booking->airline_code,
                    'airline_logo' => $booking->airline?->logo,
                    'airline_code' => $booking->airline_code,
                    'flight_code' => $booking->flight_code,
                    'flight_number' => $booking->flight_number,

                    // Baggage Info (from fares data)
                    'cabin_baggage_status' => $baggageDetails ? 'Included' : 'Not Included',
                    'baggage_size' => $baggageDetails['checked'] ?? '-',
                    'carry_on_baggage' => $baggageDetails['carry'] ?? '-',

                    'flight_type' => $booking->module === 'Flight' ? 'Commercial' : 'Charter',

                    // Flight Details
                    'depart_date' => $departureAt ? $departureAt->format('Y-m-d') : null,
                    'depart_time' => $departureAt ? $departureAt->format('H:i') : null,
                    'arrival_date' => $arrivalAt ? $arrivalAt->format('Y-m-d') : null,
                    'arrival_time' => $arrivalAt ? $arrivalAt->format('H:i') : null,
                    'depart_airport_code' => $booking->departure_airport,
                    'arrival_airport_code' => $booking->arrival_airport,
                    'depart_airport_name' => $this->getAirportName($booking->departure_airport),
                    'arrival_airport_name' => $this->getAirportName($booking->arrival_airport),

                    // Fare Information
                    'fare_type' => $booking->fare_type ?? 'Economy',
                    'fare_price' => $booking->fare_price ? number_format($booking->fare_price, 2) : null,
                    'fare_rules' => [
                        'change_fee' => $fareRules['changeFee'] ?? null,
                        'cancel_fee' => $fareRules['cancelFee'] ?? null,
                        'services' => $fareRules['services'] ?? null,
                        'parsedRules' => $fareRules['parsedRules'] ?? null,
                    ],
                    'baggage' => [
                        'checked' => $baggageDetails['checked'] ?? null,
                        'carry_on' => $baggageDetails['carry'] ?? null,
                    ],

                    // Business/Agent Info
                    'subagent_name' => $subAgentName,
                    'business_id' => $booking->business_id,
                    'user_id' => $booking->user_id,
                    'created_by_name' => $booking->createdBy?->name ?? 'Unknown',

                    // Status
                    'booking_status' => $booking->booking_status,
                    'payment_status' => $booking->payment_status,
                    'price_breakdown' => is_string($booking->price_breakdown)
                        ? json_decode($booking->price_breakdown, true)
                        : $booking->price_breakdown,

                    // Raw data if needed
                    'raw' => [
                        'cost' => $booking->cost,
                        'total_amount' => $booking->total_amount,
                        'passenger_details' => $passengerDetails,
                        'fare_rules' => $fareRules,
                        'baggage_details' => $baggageDetails,
                        'price_breakdown' => is_string($booking->price_breakdown)
                            ? json_decode($booking->price_breakdown, true)
                            : $booking->price_breakdown,
                    ],
                    'passengers' => $booking->passengers->map(function ($p) {
                        return [
                            'title' => $p->title,
                            'firstName' => $p->first_name,
                            'surname' => $p->last_name,
                            'gender' => $p->gender,
                            'dob' => $p->date_of_birth,
                            'nationality' => $p->nationality,
                            'passportNumber' => $p->passport_number,
                            'passportExpiry' => $p->passport_expiry,
                            'email' => $p->email,
                            'phone' => $p->phone,
                            'countryCode' => $p->country_code,
                            'type' => $p->pivot->passenger_type ?? 'Adult',
                        ];
                    }),
                ];
            });

        // Get distinct statuses for dropdowns
        $statusQuery = Booking::query();

        if ($user->role->power_level !== 1) {
            // Non-admin: only statuses from their business
            $statusQuery->where('business_id', $user->business_id);
        }
        // Admin: statuses from all businesses (no restriction)

        $bookingStatusOptions = $statusQuery->clone()
            ->select('booking_status')
            ->distinct()
            ->pluck('booking_status')
            ->toArray();

        $paymentStatusOptions = $statusQuery->clone()
            ->select('payment_status')
            ->distinct()
            ->pluck('payment_status')
            ->toArray();

        return Inertia::render('Bookings/SubAgentBookings/SubAgentBookings', [
            'bookings' => $bookings,
            'filters' => $request->only(['bookingId', 'bookingStatus', 'paymentStatus', 'bookingDateRange']),
            'bookingStatusOptions' => $bookingStatusOptions,
            'paymentStatusOptions' => $paymentStatusOptions,
            'userRole' => $user->role->power_level,
        ]);
    }

    private function getSubAgentName($businessId)
    {
        try {
            $business = Business::findOrFail($businessId);
            $firstUser = $business->users()->orderBy('id')->first();

            return $firstUser?->name ?? 'Unknown Agent';
        } catch (\Exception $e) {
            \Log::error('Error getting subagent name: ' . $e->getMessage());

            return 'Unknown Agent';
        }
    }

    private function getAirportName($airportCode)
    {
        // Placeholder function - replace with actual airport lookup logic
        $airport = Airport::where('iata_code', $airportCode)->first()->name ?? null;

        return $airport ?? 'Unknown Airport';
    }

    public function destroy($pnr)
    {
        $user = auth()->user();

        $booking = Booking::where('pnr', $pnr)
            ->where('business_id', $user->business_id);

        // If user is not admin, they can only delete their own bookings
        if ($user->role->power_level !== 1) {
            $booking->where('user_id', $user->id);
        }

        $booking->delete();

        return back()->with('success', 'Booking deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'booking_status' => 'required|string',
            'payment_status' => 'required|string',
        ]);

        $user = auth()->user();

        $booking = Booking::where('id', $id)
            ->where('business_id', $user->business_id);

        // If user is not admin, they can only update their own bookings
        if ($user->role->power_level !== 1) {
            $booking->where('user_id', $user->id);
        }

        $booking = $booking->firstOrFail();

        $booking->update([
            'booking_status' => $request->booking_status,
            'payment_status' => $request->payment_status,
        ]);

        return back()->with('success', 'Booking status updated.');
    }

    public function show($pnr)
    {
        $user = auth()->user();

        $booking = Booking::with(['airline', 'createdBy', 'business', 'passengers'])
            ->where('pnr', $pnr)
            ->where('business_id', $user->business_id);

        // If user is not admin, they can only view their own bookings
        if ($user->role->power_level !== 1) {
            $booking->where('user_id', $user->id);
        }

        $booking = $booking->firstOrFail();

        return Inertia::render('Bookings/Show', [
            'booking' => $booking,
        ]);
    }

    public function processToPayments($id)
    {
        $data = Wallet::join('currencies', 'currencies.id', '=', 'wallets.currency_id')
            ->where('wallets.business_id', auth()->user()->business_id)
            ->select('wallets.balance', 'currencies.value')
            ->first();
        $bookingData = Booking::findOrFail($id);

        return Inertia::render('Bookings/BookingConfirmSecStage', [
            'bookingData' => $bookingData,
            'currency' => $data->value,
            'balance' => $data->balance,
        ]);
    }
}
