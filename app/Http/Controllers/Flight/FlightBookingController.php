<?php

namespace App\Http\Controllers\Flight;

use App\Http\Controllers\Controller;
use App\Http\Requests\Flight\FlightSearchRequest;
use App\Http\Requests\Flight\CreatePNRRequest;
use App\Models\Flight\FlightSearch;
use App\Models\Flight\FlightOffer;
use App\Models\Flight\PnrRecord;
use App\Models\Flight\FltPassenger;
use App\Models\Flight\FlightTicket;
use App\Models\Flight\PnrSegment;
use App\Services\Amadeus\AmadeusSoapService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;

class FlightBookingController extends Controller
{
    protected AmadeusSoapService $amadeus;

    public function __construct(AmadeusSoapService $amadeus)
    {
        $this->amadeus = $amadeus;
    }

    protected function log(string $level, string $msg, array $ctx = []): void
    {
        Log::channel('flight_booking')->{$level}($msg, $ctx);
    }

    protected function jsonOk($data = null, string $message = 'Success'): \Illuminate\Http\JsonResponse
    {
        return response()->json(['success' => true, 'data' => $data, 'message' => $message, 'errors' => []]);
    }

    protected function jsonError(string $message, array $errors = [], int $code = 400): \Illuminate\Http\JsonResponse
    {
        return response()->json(['success' => false, 'data' => null, 'message' => $message, 'errors' => $errors], $code);
    }

    // ─── PAGES ──────────────────────────────────────────────────────

    public function index()
    {
        return Inertia::render('FlightBooking/views/FlightSearchView', [
            'airports' => $this->getAirportsData(),
        ]);
    }

    public function search(FlightSearchRequest $request)
    {
        try {
            $data = $request->validated();

            // Build params for Amadeus
            $passengers = [];
            if (($data['adults'] ?? 1) > 0)
                $passengers['ADT'] = $data['adults'];
            if (($data['children'] ?? 0) > 0)
                $passengers['CHD'] = $data['children'];
            if (($data['infants'] ?? 0) > 0)
                $passengers['INF'] = $data['infants'];

            $searchParams = [
                'departure' => $data['origin'],
                'arrival' => $data['destination'],
                'date' => \Carbon\Carbon::parse($data['departure_date'])->format('dmy'),
                'passengers' => $passengers,
                'class_type' => $data['cabin_class'] ?? null,
            ];

            if ($data['trip_type'] === 'round_trip' && !empty($data['return_date'])) {
                $searchParams['return_date'] = \Carbon\Carbon::parse($data['return_date'])->format('dmy');
            }

            if ($data['trip_type'] === 'multi_city' && !empty($data['segments'])) {
                $multiway = [];
                foreach ($data['segments'] as $seg) {
                    $multiway[] = [
                        'departure' => $seg['origin'],
                        'arrival' => $seg['destination'],
                        'date' => \Carbon\Carbon::parse($seg['departure_date'])->format('dmy'),
                    ];
                }
                $searchParams['ismultiway'] = $multiway;
            }

            $result = $this->amadeus->searchFlights($searchParams);

            // Store search
            $search = FlightSearch::create([
                'session_id' => session()->getId(),
                'user_id' => Auth::id(),
                'origin' => $data['origin'],
                'destination' => $data['destination'],
                'departure_date' => $data['departure_date'],
                'return_date' => $data['return_date'] ?? null,
                'adults' => $data['adults'] ?? 1,
                'children' => $data['children'] ?? 0,
                'infants' => $data['infants'] ?? 0,
                'cabin_class' => $data['cabin_class'] ?? 'Y',
                'trip_type' => $data['trip_type'],
                'raw_request' => json_encode($searchParams),
                'raw_response' => json_encode($result),
            ]);

            return Inertia::render('FlightBooking/views/FlightSearchView', [
                'airports' => $this->getAirportsData(),
                'searchResults' => $result,
                'searchId' => $search->id,
                'searchParams' => $data,
            ]);
        } catch (\Throwable $e) {
            $this->log('error', 'Search failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['search' => 'Flight search failed: ' . $e->getMessage()]);
        }
    }

    public function getPricingRules(Request $request)
    {
        try {
            $params = $request->validate([
                'segments' => 'required|array',
                'passengers' => 'required|array',
            ]);
            $result = $this->amadeus->getPricingRules($params);
            return $this->jsonOk($result);
        } catch (\Throwable $e) {
            $this->log('error', 'PricingRules failed', ['error' => $e->getMessage()]);
            return $this->jsonError('Failed to get pricing: ' . $e->getMessage());
        }
    }

    public function getMiniRules(Request $request)
    {
        try {
            $params = $request->validate([
                'segments' => 'required|array',
                'passengers' => 'required|array',
            ]);
            $result = $this->amadeus->getMiniRules($params);
            return $this->jsonOk($result);
        } catch (\Throwable $e) {
            $this->log('error', 'MiniRules failed', ['error' => $e->getMessage()]);
            return $this->jsonError('Failed to get mini rules: ' . $e->getMessage());
        }
    }

    public function passengerDetails(Request $request)
    {
        $searchId = $request->query('search_id');
        $offerDataJson = $request->query('offer_data');
        $offerData = $offerDataJson ? json_decode($offerDataJson, true) : null;
        $offerId = null;

        if ($offerData) {
            // Persist the offer to database
            $offer = FlightOffer::create([
                'search_id' => $searchId,
                'airline_code' => $offerData['airline'] ?? null,
                'flight_number' => $offerData['flightNumber'] ?? null,
                'departure_airport' => $offerData['origin'] ?? null,
                'arrival_airport' => $offerData['destination'] ?? null,
                'departure_time' => $this->formatDateForDb($offerData['departureTime'] ?? null),
                'arrival_time' => $this->formatDateForDb($offerData['arrivalTime'] ?? null),
                'duration' => $offerData['duration'] ?? null,
                'stops' => $offerData['stops'] ?? 0,
                'total_price' => $offerData['totalPrice'] ?? 0,
                'currency' => $offerData['currency'] ?? 'LKR',
                'tax_amount' => $offerData['taxAmount'] ?? 0,
                // We'll pass the raw recommendation data as well
                'raw_segment_data' => $this->mapSegmentsFromRaw($offerData['segments'] ?? []),
            ]);
            $offerId = $offer->id;
        }

        return Inertia::render('FlightBooking/views/PassengerDetailsView', [
            'searchId' => $searchId,
            'offerId' => $offerId,
            'offerData' => $offerData,
            'countries' => $this->getCountriesData(),
        ]);
    }

    protected function formatDateForDb($date)
    {
        if (!$date || strlen($date) < 6)
            return null;
        try {
            $d = substr($date, 0, 2);
            $m = substr($date, 2, 2);
            $y = '20' . substr($date, 4, 2);
            return "{$y}-{$m}-{$d} 00:00:00";
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function mapSegmentsFromRaw($segments)
    {
        return $segments;
    }

    public function createPNR(CreatePNRRequest $request)
    {
        try {
            $data = $request->validated();
            $offer = FlightOffer::findOrFail($data['offer_id']);

            // Build segments from offer raw data
            $segments = $offer->raw_segment_data ?? [];
            $pnrParams = [
                'segments' => $segments,
                'passengers' => $data['passengers'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ];

            $result = $this->amadeus->createPNR($pnrParams);

            // Extract PNR locator from response
            $pnrLocator = $this->extractPnrLocator($result);

            // Store PNR record
            $pnr = PnrRecord::create([
                'offer_id' => $offer->id,
                'user_id' => Auth::id(),
                'pnr_locator' => $pnrLocator,
                'status' => $pnrLocator ? 'confirmed' : 'draft',
                'total_price' => $offer->total_price,
                'currency' => $offer->currency,
                'fare_basis' => $offer->fare_basis,
                'raw_pnr_response' => json_encode($result),
            ]);

            // Store passengers
            foreach ($data['passengers'] as $paxData) {
                FltPassenger::create([
                    'pnr_id' => $pnr->id,
                    'type' => $paxData['type'],
                    'title' => $paxData['title'] ?? null,
                    'first_name' => $paxData['first_name'],
                    'last_name' => $paxData['last_name'],
                    'date_of_birth' => $paxData['date_of_birth'] ?? null,
                    'nationality' => $paxData['nationality'] ?? null,
                    'passport_number' => $paxData['passport_number'] ?? null,
                    'passport_expiry' => $paxData['passport_expiry'] ?? null,
                    'passport_country' => $paxData['passport_country'] ?? null,
                    'email' => $paxData['email'] ?? null,
                    'phone' => $paxData['phone'] ?? null,
                    'gender' => $paxData['gender'] ?? null,
                ]);
            }

            // Store segments
            if (is_array($segments)) {
                foreach ($segments as $idx => $seg) {
                    PnrSegment::create([
                        'pnr_id' => $pnr->id,
                        'segment_number' => $idx + 1,
                        'airline_code' => $seg['marketingCompany'] ?? null,
                        'flight_number' => $seg['flightNumber'] ?? null,
                        'departure_airport' => $seg['origin'] ?? null,
                        'arrival_airport' => $seg['destination'] ?? null,
                        'departure_datetime' => $this->parseSegmentDate($seg, 'departure'),
                        'arrival_datetime' => $this->parseSegmentDate($seg, 'arrival'),
                        'booking_class' => $seg['bookingClass'] ?? null,
                    ]);
                }
            }

            return redirect()->route('flt.booking.confirm', ['pnr_id' => $pnr->id]);
        } catch (\Throwable $e) {
            $this->log('error', 'CreatePNR failed', ['error' => $e->getMessage()]);
            return back()->withErrors(['pnr' => 'PNR creation failed: ' . $e->getMessage()]);
        }
    }

    public function bookingConfirm(Request $request)
    {
        $pnr = PnrRecord::with(['passengers', 'segments', 'offer'])->findOrFail($request->query('pnr_id'));
        return Inertia::render('FlightBooking/views/BookingConfirmView', [
            'pnr' => $pnr->toArray(),
        ]);
    }

    public function pnrManage(Request $request)
    {
        $pnr = null;
        $pnrLocator = $request->query('pnr_locator');
        if ($pnrLocator) {
            $pnr = PnrRecord::with(['passengers', 'segments', 'tickets', 'offer'])
                ->where('pnr_locator', $pnrLocator)->first();
        }
        return Inertia::render('FlightBooking/views/PNRManageView', [
            'pnr' => $pnr?->toArray(),
        ]);
    }

    public function retrievePNR(Request $request)
    {
        try {
            $pnrLocator = $request->input('pnr_locator');
            $result = $this->amadeus->retrievePNR(['pnr_locator' => $pnrLocator]);
            return $this->jsonOk($result);
        } catch (\Throwable $e) {
            return $this->jsonError('PNR retrieve failed: ' . $e->getMessage());
        }
    }

    public function farePricePNR(Request $request)
    {
        try {
            $pnrLocator = $request->input('pnr_locator');
            $result = $this->amadeus->farePricePNR(['pnr_locator' => $pnrLocator]);
            return $this->jsonOk($result);
        } catch (\Throwable $e) {
            return $this->jsonError('Fare pricing failed: ' . $e->getMessage());
        }
    }

    public function issueTicket(Request $request)
    {
        try {
            $pnrId = $request->input('pnr_id');
            $pnr = PnrRecord::with('passengers')->findOrFail($pnrId);
            $result = $this->amadeus->issueTicket(['pnr_locator' => $pnr->pnr_locator]);

            // Update PNR status
            $pnr->update(['status' => 'ticketed']);

            // Store tickets (parse from result if available)
            foreach ($pnr->passengers as $pax) {
                FlightTicket::create([
                    'pnr_id' => $pnr->id,
                    'passenger_id' => $pax->id,
                    'status' => 'issued',
                    'issued_at' => now(),
                    'raw_response' => json_encode($result),
                ]);
            }

            return $this->jsonOk($result, 'Ticket issued successfully');
        } catch (\Throwable $e) {
            $this->log('error', 'IssueTicket failed', ['error' => $e->getMessage()]);
            return $this->jsonError('Ticket issuance failed: ' . $e->getMessage());
        }
    }

    public function cancelPNR(Request $request)
    {
        try {
            $pnrId = $request->input('pnr_id');
            $pnr = PnrRecord::findOrFail($pnrId);
            $result = $this->amadeus->cancelPNR(['pnr_locator' => $pnr->pnr_locator]);
            $pnr->update(['status' => 'cancelled']);
            return $this->jsonOk($result, 'PNR cancelled successfully');
        } catch (\Throwable $e) {
            return $this->jsonError('PNR cancellation failed: ' . $e->getMessage());
        }
    }

    public function bookingHistory()
    {
        $pnrs = PnrRecord::with(['passengers', 'segments', 'tickets', 'offer'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(20);

        return Inertia::render('FlightBooking/views/BookingHistoryView', [
            'bookings' => $pnrs,
        ]);
    }

    public function ticketList()
    {
        $tickets = FlightTicket::with(['pnrRecord', 'passenger'])
            ->whereHas('pnrRecord', fn($q) => $q->where('user_id', Auth::id()))
            ->orderByDesc('issued_at')
            ->paginate(20);

        return Inertia::render('FlightBooking/views/BookingHistoryView', [
            'tickets' => $tickets,
            'mode' => 'tickets',
        ]);
    }

    // ─── HELPERS ────────────────────────────────────────────────────

    protected function extractPnrLocator(array $result): ?string
    {
        // PNR_AddMultiElements response (EOT) structure
        if (isset($result['PNR_Reply']['pnrHeader']['reservationInfo']['reservation']['controlNumber'])) {
            return $result['PNR_Reply']['pnrHeader']['reservationInfo']['reservation']['controlNumber'];
        }

        // Alternative path if direct lookup fails
        return $this->findKey($result, 'controlNumber');
    }

    protected function findKey(array $data, string $key)
    {
        foreach ($data as $k => $v) {
            if ($k === $key)
                return $v;
            if (is_array($v)) {
                $found = $this->findKey($v, $key);
                if ($found !== null)
                    return $found;
            }
        }
        return null;
    }

    protected function parseSegmentDate(array $seg, string $type): ?string
    {
        $dateKey = $type === 'departure' ? 'departureDate' : 'arrivalDate';
        $timeKey = $type === 'departure' ? 'departureTime' : 'arrivalTime';
        $date = $seg[$dateKey] ?? null;
        $time = $seg[$timeKey] ?? '0000';
        if (!$date)
            return null;
        try {
            // Handle DDMMYY format
            if (strlen($date) === 6) {
                $d = substr($date, 0, 2);
                $m = substr($date, 2, 2);
                $y = '20' . substr($date, 4, 2);
                $h = substr($time, 0, 2);
                $i = substr($time, 2, 2);
                return "{$y}-{$m}-{$d} {$h}:{$i}:00";
            }
            return $date;
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function getAirportsData(): array
    {
        $path = resource_path('js/data/airports.json');
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?? [];
        }
        return [];
    }

    protected function getCountriesData(): array
    {
        $path = resource_path('js/data/countries.json');
        if (file_exists($path)) {
            return json_decode(file_get_contents($path), true) ?? [];
        }
        return [];
    }
}
