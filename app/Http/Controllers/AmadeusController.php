<?php

namespace App\Http\Controllers;
use App\Services\AmadeusService;
use App\Helpers\AmadeusSessionHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AmadeusController extends Controller
{
    protected $amadeus;

    public function __construct(AmadeusService $amadeus)
    {
        $this->amadeus = $amadeus;
    }

    public function search(Request $request)
    {
        try {
            // Detect if multicity request
            $ismultiway = $request->input('ismultiway') ?: $request->input('flights');

            // Extract date from departureDate or date
            $rawDate = $request->input('departureDate') ?: $request->input('date');
            $formattedDate = $rawDate ? Carbon::parse($rawDate)->format('dmy') : null;

            // Build params dynamically
            $params = [
                'departure' => $request->input('from') ?: $request->input('departure'),
                'arrival' => $request->input('to') ?: $request->input('arrival'),
                'date' => $formattedDate,
                'class_type' => $request->input('selectedClass.id') ?: $request->input('class_type'),
                'return_date' => $request->input('arrivalDate') ?: $request->input('return_date'),
                'passengers' => $request->input('passengers') ?: [
                    'ADT' => $request->input('adults', 1),
                    'CNN' => $request->input('children', 0),
                    'INF' => 0,
                    'INS' => $request->input('infants', 0),
                ],
                'ismultiway' => is_array($ismultiway) && count($ismultiway) > 0 ? $ismultiway : null,
            ];

            // Handle return date if present
            if ($params['return_date'] && strlen($params['return_date']) > 6) {
                $params['return_date'] = Carbon::parse($params['return_date'])->format('dmy');
            }

            // If multicity, validate segments (avoid malformed XML)
            if (!empty($params['ismultiway'])) {
                foreach ($params['ismultiway'] as $index => $segment) {
                    if (empty($segment['departure']) || empty($segment['arrival']) || empty($segment['date'])) {
                        return response()->json([
                            'error' => "Invalid multicity segment at index {$index}: departure, arrival, and date are required."
                        ], 422);
                    }
                }
            }

            // Call service
            $results = $this->amadeus->masterPricerTravelBoardSearch($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function getFarePricingWithRules(Request $request)
    {
        try {
            // Check if request already has a 'segments' array
            $segments = $request->input('segments');

            // Fallback for single segment legacy format
            if (!$segments) {
                // Ensure required legacy fields are present
                $requiredFields = ['origin', 'destination', 'departureDate', 'departureTime', 'arrivalDate', 'arrivalTime', 'marketingCompany', 'flightNumber', 'bookingClass'];
                foreach ($requiredFields as $field) {
                    if (empty($request->input($field))) {
                        return response()->json([
                            'error' => "Missing required field: {$field} (or provide 'segments' array)"
                        ], 422);
                    }
                }

                $segments = [
                    [
                        'departureAirport' => $request->input('origin'),
                        'arrivalAirport' => $request->input('destination'),
                        'departureDate' => $request->input('departureDate'),
                        'departureTime' => $request->input('departureTime'),
                        'arrivalDate' => $request->input('arrivalDate'),
                        'arrivalTime' => $request->input('arrivalTime'),
                        'marketingCompany' => $request->input('marketingCompany'),
                        'operatingCompany' => $request->input('operatingCompany') ?? $request->input('marketingCompany'),
                        'airlineCode' => $request->input('marketingCompany'),
                        'flightNumber' => $request->input('flightNumber'),
                        'rbd' => $request->input('bookingClass'),
                    ]
                ];
            }

            // Build params for Fare Pricing with Rules API
            $params = [
                'segments' => $segments,
                'passengerType' => $request->input('passengerType', 'ADT'),
                'passengers' => $request->input('passengers', null),
                'ruleSections' => $request->input('ruleSections', [7, 8, 14, 15, 16]),
            ];

            // Detect multi-carrier itinerary and set validating carrier
            $marketingCarriers = array_unique(array_column($segments, 'marketingCompany'));
            if (count($marketingCarriers) > 1) {
                $params['validatingCarrier'] = $segments[0]['marketingCompany'];
            }

            // Call service
            $results = $this->amadeus->getFarePricingWithRules($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function createPnr(Request $request)
    {
        try {
            // Get session credentials from helper
            $sessionData = AmadeusSessionHelper::getSessionData();

            // Build params for PNR creation
            $params = [
                // Flight details
                'origin' => $request->input('origin'),
                'destination' => $request->input('destination'),
                'departureDate' => $request->input('departureDate'),
                'departureTime' => $request->input('departureTime'),
                'arrivalDate' => $request->input('arrivalDate'),
                'arrivalTime' => $request->input('arrivalTime'),
                'marketingCompany' => $request->input('marketingCompany'),
                'operatingCompany' => $request->input('operatingCompany'),
                'flightNumber' => $request->input('flightNumber'),
                'bookingClass' => $request->input('bookingClass'),
                'flightIndicator' => $request->input('flightIndicator', 'ET'),

                // Passenger details (single passenger - for backwards compatibility)
                'passengerSurname' => $request->input('passengerSurname'),
                'passengerFirstName' => $request->input('passengerFirstName'),
                'passengerType' => $request->input('passengerType', 'ADT'),

                // Contact details
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'reference' => $request->input('reference'),

                // Ticket details
                'ticketDate' => $request->input('ticketDate'),
                'ticketOfficeId' => env('AMADEUS_OFFICE'),

                // Passport details (single passenger)
                'passportNumber' => $request->input('passportNumber'),
                'passportNationality' => $request->input('passportNationality'),
                'passportExpiry' => $request->input('passportExpiry'),
                'dateOfBirth' => $request->input('dateOfBirth'),
                'gender' => $request->input('gender'),

                // Multiple passengers array (if provided)
                'passengers' => $request->input('passengers', []),

                // Session credentials
                'awsseSessionId' => $sessionData['awsseSessionId'],
                'awsseSequenceNumber' => $sessionData['awsseSequenceNumber'],
                'awsseSecurityToken' => $sessionData['awsseSecurityToken'],
            ];

            // Validate required fields
            $requiredFields = [
                'origin',
                'destination',
                'departureDate',
                'departureTime',
                'arrivalDate',
                'arrivalTime',
                'marketingCompany',
                'flightNumber',
                'bookingClass',
                'passengerSurname',
                'passengerFirstName'
            ];

            foreach ($requiredFields as $field) {
                if (empty($params[$field])) {
                    return response()->json([
                        'error' => "Missing required field: {$field}"
                    ], 422);
                }
            }

            // Call service
            $results = $this->amadeus->createPnr($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function createMultiSegmentPnr(Request $request)
    {
        try {
            // Build params for multi-segment PNR creation
            $params = [
                'segments' => $request->input('segments', []),

                // Passenger details (single passenger - for backwards compatibility)
                'passengerSurname' => $request->input('passengerSurname'),
                'passengerFirstName' => $request->input('passengerFirstName'),
                'passengerType' => $request->input('passengerType', 'ADT'),

                // Contact details
                'email' => $request->input('email'),
                'phone' => $request->input('phone'),
                'reference' => $request->input('reference'),

                // Ticket details
                'ticketDate' => $request->input('ticketDate'),
                'ticketOfficeId' => env('AMADEUS_OFFICE'),

                // Passport details (single passenger - for backwards compatibility)
                'passportNumber' => $request->input('passportNumber'),
                'passportNationality' => $request->input('passportNationality'),
                'passportExpiry' => $request->input('passportExpiry'),
                'dateOfBirth' => $request->input('dateOfBirth'),
                'gender' => $request->input('gender'),

                // Multiple passengers array (if provided)
                'passengers' => $request->input('passengers', []),
            ];

            // Validate required fields
            if (empty($params['segments']) || !is_array($params['segments'])) {
                return response()->json([
                    'error' => "Missing or invalid segments array"
                ], 422);
            }

            foreach ($params['segments'] as $index => $segment) {
                $segType = strtoupper($segment['segmentType'] ?? 'AIR');

                // ARNK/Surface segments only need origin and destination
                if ($segType === 'ARNK' || $segType === 'SURFACE') {
                    $requiredSegmentFields = ['origin', 'destination'];
                } else {
                    $requiredSegmentFields = [
                        'origin',
                        'destination',
                        'departureDate',
                        'departureTime',
                        'arrivalDate',
                        'arrivalTime',
                        'marketingCompany',
                        'flightNumber',
                        'bookingClass'
                    ];
                }

                foreach ($requiredSegmentFields as $field) {
                    if (empty($segment[$field])) {
                        return response()->json([
                            'error' => "Missing required field in segment {$index}: {$field}"
                        ], 422);
                    }
                }
            }

            $requiredPassengerFields = ['passengerSurname', 'passengerFirstName'];
            foreach ($requiredPassengerFields as $field) {
                if (empty($params[$field])) {
                    return response()->json([
                        'error' => "Missing required field: {$field}"
                    ], 422);
                }
            }

            // Call service
            $results = $this->amadeus->createMultiSegmentPnr($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function pnrRetrieve(Request $request)
    {
        try {
            // Build params for PNR retrieval (no session credentials needed - starts new session)
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
            ];

            // Validate required fields
            if (empty($params['pnrNumber'])) {
                return response()->json([
                    'error' => "Missing required field: pnrNumber"
                ], 422);
            }

            // Call service
            $results = $this->amadeus->pnrRetrieve($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function Fare_PricePNRWithBookingClass(Request $request)
    {
        try {
            // Build params for Fare_PricePNRWithBookingClass
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
                'pricingOptionKey' => $request->input('pricingOptionKey', 'RP'),
            ];

            // Validate required fields
            if (empty($params['pnrNumber'])) {
                return response()->json([
                    'error' => "Missing required field: pnrNumber"
                ], 422);
            }

            // Call service
            $results = $this->amadeus->farePricePnrWithBookingClass($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Combined PNR Retrieve + Fare Price with clean parsed output.
     * Returns structured data: segments, passengers (with types & docs), contacts, fare breakdown.
     */
    public function pnrDetails(Request $request)
    {
        try {
            $pnrNumber = $request->input('pnrNumber');
            if (empty($pnrNumber)) {
                return response()->json(['error' => 'Missing required field: pnrNumber'], 422);
            }

            $params = ['pnrNumber' => $pnrNumber];

            // Call both APIs
            $pnrRaw = null;
            $fareRaw = null;
            $errors = [];

            try {
                $pnrRaw = $this->amadeus->pnrRetrieve($params);
            } catch (\Exception $e) {
                $errors[] = 'PNR Retrieve: ' . $e->getMessage();
            }

            try {
                $fareRaw = $this->amadeus->farePricePnrWithBookingClass($params);
            } catch (\Exception $e) {
                $errors[] = 'Fare Price: ' . $e->getMessage();
            }

            // Parse PNR
            $parsed = $this->parsePnrResponse($pnrRaw, $pnrNumber);

            // Parse Fare
            $parsed['fareBreakdown'] = $this->parseFarePriceResponse($fareRaw);

            $parsed['errors'] = $errors;
            $parsed['rawPnr'] = $pnrRaw;
            $parsed['rawFare'] = $fareRaw;

            return response()->json($parsed);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Parse PNR_Reply into clean structured data.
     */
    private function parsePnrResponse(?array $raw, string $pnrNumber): array
    {
        $result = [
            'controlNumber' => $pnrNumber,
            'officeId' => null,
            'segments' => [],
            'passengers' => [],
            'contacts' => [],
            'ticketTimeLimit' => null,
        ];

        if (!$raw)
            return $result;

        // Navigate to PNR_Reply body
        $reply = $raw['soapenvBody']['PNR_Reply'] ?? $raw['PNR_Reply'] ?? $raw;

        // Control number
        $result['controlNumber'] = $reply['pnrHeader']['reservationInfo']['reservation']['controlNumber'] ?? $pnrNumber;
        $result['officeId'] = $reply['pnrHeader']['reservationInfo']['reservation']['companyId'] ?? null;

        // ===== SEGMENTS =====
        $originDest = $reply['originDestinationDetails'] ?? [];
        $itineraryList = $originDest['itineraryInfo'] ?? [];
        if (!empty($itineraryList) && !isset($itineraryList[0])) {
            $itineraryList = [$itineraryList]; // Single segment -> wrap in array
        }

        $statusMap = [
            'HK' => 'Confirmed',
            'RR' => 'Reconfirmed',
            'UC' => 'Unconfirmed',
            'UN' => 'Unable',
            'NO' => 'No Action',
            'HL' => 'Waitlisted',
            'KK' => 'Confirmed',
            'TK' => 'Schedule Change',
            'GK' => 'Ghost',
        ];

        foreach ($itineraryList as $item) {
            if (!isset($item['travelProduct']))
                continue;

            $tp = $item['travelProduct'];
            $product = $tp['product'] ?? [];
            $company = $tp['companyDetail'] ?? [];
            $productDetails = $tp['productDetails'] ?? [];
            $related = $item['relatedProduct'] ?? [];

            $statusCode = $related['status'] ?? ($related['statusCode'] ?? '');
            if (is_array($statusCode))
                $statusCode = $statusCode[0] ?? '';

            $result['segments'][] = [
                'airline' => $company['identification'] ?? '',
                'flightNumber' => $productDetails['identification'] ?? '',
                'bookingClass' => $productDetails['classOfService'] ?? '',
                'origin' => $tp['boardpointDetail']['cityCode'] ?? '',
                'destination' => $tp['offpointDetail']['cityCode'] ?? '',
                'depDate' => $this->formatAmadeusDate($product['depDate'] ?? ''),
                'depTime' => $this->formatAmadeusTime($product['depTime'] ?? ''),
                'arrDate' => $this->formatAmadeusDate($product['arrDate'] ?? ''),
                'arrTime' => $this->formatAmadeusTime($product['arrTime'] ?? ''),
                'status' => $statusCode,
                'statusText' => $statusMap[$statusCode] ?? $statusCode ?: 'Unknown',
                'seats' => $related['quantity'] ?? '',
            ];
        }

        // ===== PASSENGERS =====
        $travellerInfoList = $reply['travellerInfo'] ?? [];
        if (!empty($travellerInfoList) && !isset($travellerInfoList[0])) {
            $travellerInfoList = [$travellerInfoList];
        }

        // First pass: build passenger list from travellerInfo
        $passengersById = [];
        foreach ($travellerInfoList as $t) {
            $paxData = $t['passengerData'] ?? null;
            if (!$paxData)
                continue;

            $travellerInfo = $paxData['travellerInformation'] ?? [];
            $traveller = $travellerInfo['traveller'] ?? [];
            $passenger = $travellerInfo['passenger'] ?? [];

            // Handle multiple passengers in one travellerInfo (e.g., infants attached to adults)
            $passengerList = [];
            if (isset($passenger['firstName'])) {
                $passengerList[] = $passenger;
            } elseif (is_array($passenger)) {
                $passengerList = $passenger;
            }

            // Get reference number for this traveller group
            $elementRef = $t['elementManagementPassenger']['reference']['number'] ?? null;

            foreach ($passengerList as $pax) {
                $paxType = $pax['type'] ?? '';

                // Map Amadeus passenger type codes to readable names
                $typeMap = [
                    'ADT' => 'Adult',
                    'AD' => 'Adult',
                    'A' => 'Adult',
                    'CHD' => 'Child',
                    'CH' => 'Child',
                    'C' => 'Child',
                    'CNN' => 'Child',
                    'INF' => 'Infant',
                    'IN' => 'Infant',
                    'I' => 'Infant',
                    '' => 'Adult',
                ];
                $paxTypeName = $typeMap[strtoupper($paxType)] ?? $paxType ?: 'Adult';

                $paxEntry = [
                    'surname' => $traveller['surname'] ?? '',
                    'firstName' => $pax['firstName'] ?? '',
                    'type' => $paxType,
                    'typeName' => $paxTypeName,
                    'dateOfBirth' => '',
                    'gender' => '',
                    'nationality' => '',
                    'passportNumber' => '',
                    'passportExpiry' => '',
                    'passportCountry' => '',
                    'refNumber' => $elementRef,
                ];

                // Extract date of birth from enhancedPassengerData
                $enhanced = $t['enhancedPassengerData'] ?? null;
                if ($enhanced) {
                    $dobInfo = $enhanced['dateOfBirthInEnhancedPaxData'] ?? [];
                    if (isset($dobInfo['dateAndTimeDetails']['date'])) {
                        $paxEntry['dateOfBirth'] = $this->formatAmadeusDate($dobInfo['dateAndTimeDetails']['date']);
                    } elseif (isset($dobInfo['dateAndTimeDetails'])) {
                        // Could be array of date/time details
                        $dtList = is_array($dobInfo['dateAndTimeDetails']) && isset($dobInfo['dateAndTimeDetails'][0])
                            ? $dobInfo['dateAndTimeDetails'] : [$dobInfo['dateAndTimeDetails']];
                        foreach ($dtList as $dt) {
                            if (isset($dt['date'])) {
                                $paxEntry['dateOfBirth'] = $this->formatAmadeusDate($dt['date']);
                                break;
                            }
                        }
                    }
                }

                $passengersById[] = $paxEntry;
            }
        }

        // Second pass: extract SSR DOCS data from dataElementsMaster
        $dataElements = $reply['dataElementsMaster']['dataElementsIndiv'] ?? [];
        if (!empty($dataElements) && !isset($dataElements[0])) {
            $dataElements = [$dataElements];
        }

        foreach ($dataElements as $elem) {
            $segName = $elem['elementManagementData']['segmentName'] ?? '';

            // SSR elements (passport, visa, etc.)
            if ($segName === 'SSR') {
                $ssrInfo = $elem['serviceRequest'] ?? [];
                $ssrType = $ssrInfo['ssrb']['type'] ?? ($ssrInfo['ssr']['type'] ?? '');
                $freeText = $ssrInfo['ssrb']['freeText'] ?? ($ssrInfo['ssr']['freeText'] ?? '');

                // DOCS = Passport/Travel Document
                if ($ssrType === 'DOCS' || (empty($ssrType) && !empty($freeText) && str_contains($freeText, 'DOCS'))) {
                    $this->parseDocsIntoPassengers($freeText, $passengersById);
                }
            }

            // Contact elements
            if ($segName === 'AP' || $segName === 'APE' || $segName === 'APM') {
                $freetext = $elem['otherDataFreetext']['longFreetext'] ?? '';
                $freetextType = $elem['otherDataFreetext']['freetextDetail']['type'] ?? '';

                if (!empty($freetext)) {
                    $contactType = 'other';
                    if ($freetextType === 'P02' || str_contains($freetext, '@')) {
                        $contactType = 'email';
                    } elseif (
                        $freetextType === '5' || $freetextType === '3' ||
                        $freetextType === 'P01' || preg_match('/^\+?\d{5,}/', $freetext)
                    ) {
                        $contactType = 'phone';
                    }
                    $result['contacts'][] = ['type' => $contactType, 'value' => $freetext];
                }
            }

            // Ticket time limit
            if ($segName === 'TK') {
                $ticketDate = $elem['ticketElement']['ticket']['date'] ?? '';
                $ticketTime = $elem['ticketElement']['ticket']['time'] ?? '';
                if ($ticketDate) {
                    $result['ticketTimeLimit'] = $this->formatAmadeusDate($ticketDate) .
                        ($ticketTime ? ' ' . $this->formatAmadeusTime($ticketTime) : '');
                }
            }

            // Also check for AP-type free text in other elements
            if (empty($segName) || $segName === 'RF' || $segName === 'RM') {
                $freetext = $elem['otherDataFreetext']['longFreetext'] ?? '';
                $freetextType = $elem['otherDataFreetext']['freetextDetail']['type'] ?? '';
                if (!empty($freetext) && ($freetextType === 'P02' || str_contains($freetext, '@'))) {
                    $result['contacts'][] = ['type' => 'email', 'value' => $freetext];
                }
            }
        }

        $result['passengers'] = $passengersById;
        return $result;
    }

    /**
     * Parse DOCS free text into passenger records.
     * DOCS format: ////P/XX/PASSPORTNUMBER/XX/DDMMMYY/M-F/DDMMMYY/SURNAME/FIRSTNAME
     */
    private function parseDocsIntoPassengers(string $freeText, array &$passengers): void
    {
        // Common DOCS formats:
        // "P/LK/N1234567/LK/01JAN90/M/01JAN30/SURNAME/FIRSTNAME"
        // "////P/LK/N1234567/LK/01JAN90/M/01JAN30/SURNAME/FIRSTNAME"
        $parts = explode('/', trim($freeText));

        // Remove leading empty parts
        while (count($parts) > 0 && $parts[0] === '') {
            array_shift($parts);
        }

        // Try to find the 'P' (passport) marker
        $pIdx = array_search('P', $parts);
        if ($pIdx === false)
            return;

        // After 'P': nationality/passportNo/issueCountry/DOB/gender/expiry/surname/firstname
        $offset = $pIdx + 1;
        $nationality = $parts[$offset] ?? '';
        $passportNumber = $parts[$offset + 1] ?? '';
        $passportCountry = $parts[$offset + 2] ?? '';
        $dob = $parts[$offset + 3] ?? '';
        $gender = $parts[$offset + 4] ?? '';
        $passportExpiry = $parts[$offset + 5] ?? '';
        $surname = $parts[$offset + 6] ?? '';
        $firstName = $parts[$offset + 7] ?? '';

        // Map gender codes
        $genderMap = ['M' => 'Male', 'F' => 'Female', 'MI' => 'Male (Infant)', 'FI' => 'Female (Infant)'];
        $genderText = $genderMap[strtoupper($gender)] ?? $gender;

        // Match to passenger by surname + firstName
        foreach ($passengers as &$pax) {
            if (
                stripos($pax['surname'], $surname) !== false ||
                stripos($surname, $pax['surname']) !== false
            ) {
                // Also check firstName if available
                if (!empty($firstName) && !empty($pax['firstName'])) {
                    if (
                        stripos($pax['firstName'], $firstName) === false &&
                        stripos($firstName, $pax['firstName']) === false
                    ) {
                        continue; // firstName doesn't match
                    }
                }

                $pax['nationality'] = $nationality ?: $pax['nationality'];
                $pax['passportNumber'] = $passportNumber ?: $pax['passportNumber'];
                $pax['passportCountry'] = $passportCountry ?: $pax['passportCountry'];
                $pax['passportExpiry'] = $passportExpiry ? $this->formatAmadeusDateAlpha($passportExpiry) : $pax['passportExpiry'];
                $pax['gender'] = $genderText ?: $pax['gender'];
                if ($dob && empty($pax['dateOfBirth'])) {
                    $pax['dateOfBirth'] = $this->formatAmadeusDateAlpha($dob);
                }
                break;
            }
        }
    }

    /**
     * Parse Fare_PricePNRWithBookingClassReply into per-passenger fare breakdown.
     */
    private function parseFarePriceResponse(?array $raw): array
    {
        $result = ['fares' => [], 'grandTotal' => 0, 'currency' => ''];

        if (!$raw)
            return $result;

        $pricingData = $raw['pricingDetails'] ?? $raw;
        $reply = $pricingData['soapenvBody']['Fare_PricePNRWithBookingClassReply']
            ?? $pricingData['Fare_PricePNRWithBookingClassReply']
            ?? $pricingData;

        $fareList = $reply['fareList'] ?? [];
        if (!empty($fareList) && !isset($fareList[0])) {
            $fareList = [$fareList];
        }

        $grandTotal = 0;
        $currency = '';

        foreach ($fareList as $f) {
            $fareDataInfo = $f['fareDataInformation'] ?? [];
            $fareDataSup = $fareDataInfo['fareDataSupInformation'] ?? $fareDataInfo;
            if (!empty($fareDataSup) && !isset($fareDataSup[0])) {
                $fareDataSup = [$fareDataSup];
            }

            $baseFare = 0;
            $totalFare = 0;
            $equivFare = 0;
            $fareCurrency = '';
            $fareBaseCurrency = '';

            foreach ($fareDataSup as $fi) {
                $qualifier = $fi['fareDataQualifier'] ?? '';
                $amount = floatval($fi['fareAmount'] ?? 0);
                $cur = $fi['fareCurrency'] ?? '';

                if ($qualifier === 'B') {
                    $baseFare = $amount;
                    $fareBaseCurrency = $cur;
                } elseif ($qualifier === 'E') {
                    $equivFare = $amount;
                    $fareCurrency = $cur;
                } elseif ($qualifier === 'TFT') {
                    $totalFare = $amount;
                    if (!$fareCurrency)
                        $fareCurrency = $cur;
                }
            }

            // Use equivalent fare as base if available (this is the fare in the selling currency)
            $displayBase = $equivFare > 0 ? $equivFare : $baseFare;
            $displayCurrency = $fareCurrency ?: $fareBaseCurrency;
            $totalTax = $totalFare - $displayBase;
            if ($totalTax < 0)
                $totalTax = 0;

            // Extract passenger reference
            $paxSegRef = $f['paxSegReference'] ?? [];
            $refDetails = $paxSegRef['refDetails'] ?? [];
            if (!empty($refDetails) && !isset($refDetails[0])) {
                $refDetails = [$refDetails];
            }

            $paxRef = '';
            $segRef = '';
            foreach ($refDetails as $rd) {
                $refQualifier = $rd['refQualifier'] ?? '';
                $refNumber = $rd['refNumber'] ?? '';
                if ($refQualifier === 'PA' || $refQualifier === 'P') {
                    $paxRef = $refNumber;
                } elseif ($refQualifier === 'S' || $refQualifier === 'ST') {
                    $segRef = $refNumber;
                }
            }

            // Passenger type from statusInformation
            $statusInfo = $f['statusInformation'] ?? [];
            $firstStatusInfo = is_array($statusInfo) && isset($statusInfo[0]) ? $statusInfo[0] : $statusInfo;
            $paxType = $firstStatusInfo['firstStatusDetails']['tstFlag'] ?? '';

            // If no paxType from status, try fareQualifier
            if (empty($paxType)) {
                $paxType = $f['fareQualifier']['farePaxSegTstReference']['referenceDetails']['value'] ?? '';
            }

            // Map to readable type
            $typeMap = [
                'ADT' => 'Adult',
                'AD' => 'Adult',
                'CHD' => 'Child',
                'CH' => 'Child',
                'CNN' => 'Child',
                'INF' => 'Infant',
                'IN' => 'Infant',
            ];

            $currency = $displayCurrency ?: $currency;
            $grandTotal += $totalFare;

            $result['fares'][] = [
                'paxRef' => $paxRef,
                'paxType' => $paxType,
                'paxTypeName' => $typeMap[strtoupper($paxType)] ?? ($paxType ?: 'Adult'),
                'baseFare' => round($displayBase, 2),
                'totalTax' => round($totalTax, 2),
                'totalFare' => round($totalFare, 2),
                'currency' => $displayCurrency,
                'baseCurrency' => $fareBaseCurrency,
                'baseInOriginalCurrency' => round($baseFare, 2),
            ];
        }

        $result['grandTotal'] = round($grandTotal, 2);
        $result['currency'] = $currency;
        return $result;
    }

    /**
     * Format Amadeus DDMMYY date to DD-MM-YYYY.
     */
    private function formatAmadeusDate(string $d): string
    {
        if (empty($d))
            return '';
        if (strlen($d) === 6) {
            $day = substr($d, 0, 2);
            $month = substr($d, 2, 2);
            $year = substr($d, 4, 2);
            $fullYear = intval($year) > 50 ? '19' . $year : '20' . $year;
            return "{$day}-{$month}-{$fullYear}";
        }
        return $d;
    }

    /**
     * Format Amadeus HHMM time to HH:MM.
     */
    private function formatAmadeusTime(string $t): string
    {
        if (empty($t))
            return '';
        if (strlen($t) >= 4) {
            return substr($t, 0, 2) . ':' . substr($t, 2, 2);
        }
        return $t;
    }

    /**
     * Format Amadeus alpha date (DDMMMYY or DDMMMYYYY) to DD-MMM-YYYY.
     * E.g. "01JAN90" -> "01-JAN-1990", "15FEB2025" -> "15-FEB-2025"
     */
    private function formatAmadeusDateAlpha(string $d): string
    {
        if (empty($d))
            return '';
        try {
            // Try DDMMMYY
            if (strlen($d) === 7) {
                $dt = \DateTime::createFromFormat('dMy', $d);
                if ($dt)
                    return $dt->format('d-M-Y');
            }
            // Try DDMMMYYYY
            if (strlen($d) === 9) {
                $dt = \DateTime::createFromFormat('dMY', $d);
                if ($dt)
                    return $dt->format('d-M-Y');
            }
        } catch (\Exception $e) {
        }
        return $d;
    }

    public function FOP_CreateFormOfPayment(Request $request)
    {
        try {
            // Build params for FOP_CreateFormOfPayment
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
                'fopCode' => $request->input('fopCode', 'CASH'),
                'fopSequenceNumber' => $request->input('fopSequenceNumber', '1'),
                // Optional card fields if needed in future (not used for CASH by default)
                'cardNumber' => $request->input('cardNumber'),
                'cardExpiry' => $request->input('cardExpiry'),
                'cardCvc' => $request->input('cardCvc'),
                'cardType' => $request->input('cardType'),
            ];

            // Validate required fields
            if (empty($params['pnrNumber'])) {
                return response()->json([
                    'error' => "Missing required field: pnrNumber"
                ], 422);
            }

            // Call service
            $results = $this->amadeus->fopCreateFormOfPayment($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function Ticket_CreateTSTFromPricing(Request $request)
    {
        try {
            // Build params for Ticket_CreateTSTFromPricing
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
                // Optional: array of TST references, defaults to ['1']
                'tstReferences' => $request->input('tstReferences'),
            ];

            // Validate required fields
            if (empty($params['pnrNumber'])) {
                return response()->json([
                    'error' => "Missing required field: pnrNumber"
                ], 422);
            }

            // Call service
            $results = $this->amadeus->ticketCreateTSTFromPricing($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function pnrSave(Request $request)
    {
        try {
            // Build params for PNR save (PNR_AddMultiElements with option 11)
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
                // Session data should be provided by client
                'awsseSessionId' => $request->input('awsseSessionId'),
                'awsseSequenceNumber' => $request->input('awsseSequenceNumber'),
                'awsseSecurityToken' => $request->input('awsseSecurityToken'),
            ];

            // Validate required fields
            if (empty($params['pnrNumber']) || empty($params['awsseSessionId']) || empty($params['awsseSequenceNumber']) || empty($params['awsseSecurityToken'])) {
                return response()->json([
                    'error' => "Missing required fields: pnrNumber, awsseSessionId, awsseSequenceNumber, awsseSecurityToken"
                ], 422);
            }

            // Call service - this will use PNR_AddMultiElements with option 11
            $results = $this->amadeus->pnrAddMultiElementsSave($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function issueTicket(Request $request)
    {
        try {
            // Build params for ticket issuance
            $params = [
                'pnrNumber' => $request->input('pnrNumber'),
                'tstReferences' => $request->input('tstReferences', ['1']),
                'fopCode' => $request->input('fopCode', 'CASH'),
                'fopSequenceNumber' => $request->input('fopSequenceNumber', '1'),
                // Commission parameters
                'commissionType' => $request->input('commissionType'),     // 'P' = Percentage, 'A' = Amount
                'commissionValue' => $request->input('commissionValue'),   // e.g., '5' for 5%
            ];

            // Validate required fields
            if (empty($params['pnrNumber'])) {
                return response()->json([
                    'error' => "Missing required field: pnrNumber"
                ], 422);
            }

            // Call service
            $results = $this->amadeus->issueTicket($params);
            return response()->json($results);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function cancel_pnr(Request $request)
    {
        try {
            $params = [
                'PNR_CONTROL_NUMBER' => $request->input('PNR_CONTROL_NUMBER'),
            ];

            $requiredFields = ['PNR_CONTROL_NUMBER'];
            foreach ($requiredFields as $field) {
                if (empty($params[$field])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Missing required field: {$field}"
                    ], 422);
                }
            }

            $results = $this->amadeus->cancel_pnr($params);

            return response()->json([
                'status' => 'success',
                'data' => $results
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to cancel PNR.',
                'details' => $e->getMessage()
            ], 500);
        }
    }

    public function miniRules(Request $request)
    {
        try {
            $params = [
                'recordLocator' => $request->input('pnr'),
                'officeId' => env('AMADEUS_OFFICE'),
            ];

            $requiredFields = ['recordLocator', 'officeId'];
            foreach ($requiredFields as $field) {
                if (empty($params[$field])) {
                    return response()->json([
                        'status' => 'error',
                        'message' => "Missing required field: {$field}"
                    ], 422);
                }
            }


            $results = $this->amadeus->getMiniRulesFromRecord($params);

            return response()->json([
                'status' => 'success',
                'data' => $results
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve mini rules.',
                'details' => $e->getMessage()
            ], 500);
        }
    }





}
