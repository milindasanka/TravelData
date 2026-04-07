<?php

namespace App\Http\Controllers\BookingControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Business;
use App\Models\AirLine;
use App\Models\FlightBookingModels\Airport;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class QuotationController extends Controller
{
    public function generatePdf(Request $request)
    {
        $flights = $request->input('flights', []);
        $quotationNo = $request->input('quotationNo');
        $user = Auth::user();
        $business = $user->business;

        \Log::info('Generating backend quotation PDF', [
            'user_id' => $user->id,
            'quotation_no' => $quotationNo,
            'flights_count' => count($flights)
        ]);

        $data = [

            'flights' => $flights,
            'quotationNo' => $quotationNo,
            'user' => $user,
            'business' => $business,
            'date' => now()->format('l, F j, Y'),
        ];

        // Prepare some helper data for the view
        $data['airlineNames'] = $this->getAirlineNames($flights);
        $data['airportNames'] = $this->getAirportNames($flights);

        $pdf = Pdf::loadView('pdf.quotation', $data);

        // Use domestic format (A4)
        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Quotation_' . now()->format('Y-m-d') . '.pdf');
    }

    private function getAirlineNames($flights)
    {
        $codes = [];
        foreach ($flights as $flight) {
            foreach ($flight['flightInfo'] as $segment) {
                $code = $segment['airlineCode'] ?? substr($segment['flightCode'] ?? '', 0, 2);
                if ($code)
                    $codes[] = strtoupper(trim($code));
            }
        }
        $codes = array_unique($codes);
        return AirLine::whereIn('code', $codes)->pluck('name', 'code')->toArray();
    }

    private function getAirportNames($flights)
    {
        $codes = [];
        foreach ($flights as $flight) {
            foreach ($flight['flightInfo'] as $segment) {
                if (isset($segment['departureAirport']))
                    $codes[] = $segment['departureAirport'];
                if (isset($segment['arrivalAirport']))
                    $codes[] = $segment['arrivalAirport'];
            }
        }
        $codes = array_unique($codes);
        return Airport::whereIn('iata_code', $codes)->pluck('name', 'iata_code')->toArray();
    }
}
