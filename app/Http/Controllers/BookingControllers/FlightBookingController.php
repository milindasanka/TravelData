<?php

namespace App\Http\Controllers\BookingControllers;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Illuminate\Support\Collection;

use App\Models\FlightBookingModels\Airport;
use App\Models\AirLine;
use App\Models\Booking;
use App\Models\Passenger;
use App\Models\BusinessAirline;
use App\Models\Business;
use App\Services\AmadeusService;
use App\Http\Controllers\AmadeusController;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\TicketOTP;
use App\Services\PricingRuleParser;


class FlightBookingController extends Controller
{
    protected AmadeusService $amadeusService;
    protected AmadeusController $amadeusController;

    public function __construct(AmadeusService $amadeusService, AmadeusController $amadeusController)
    {
        $this->amadeusService = $amadeusService;
        $this->amadeusController = $amadeusController;
    }

    /**
     * Log to the dedicated flight_booking channel
     * Uses json_encode to preserve full data depth without Monolog normalization
     */
    private function logFlightBooking(string $level, string $message, array $context = []): void
    {
        // Encode context as JSON to bypass Monolog's depth normalization
        $jsonContext = json_encode($context, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        Log::channel('flight_booking')->$level($message . ' ' . $jsonContext);
    }

    public function index(Request $request): Response
    {
        $main_airports = Airport::where('is_main_airport', 1)
            ->orderBy('city')
            ->get()
            ->groupBy('continent')
            ->sortBy(function ($airports, $continent) {
                $order = [
                    'Asia' => 1,
                    'Europe' => 2,
                    'North America' => 3,
                    'South America' => 4,
                    'Australia' => 5,
                    'Africa' => 6
                ];

                return $order[$continent] ?? 999;
            });

        return Inertia::render(
            'Bookings/SubAgentFlightBooking',
            [
                'MainAirports' => $main_airports,
                'authUser' => Auth::user()
            ]
        );
    }

    public function airportsSearch(Request $request)
    {
        $term = $request->get('q');
        $results = Airport::query()
            ->select('iata_code', 'name', 'iata_code_name')
            ->where('iata_code', 'LIKE', "%{$term}%")
            ->orWhere('name', 'LIKE', "%{$term}%")
            ->orWhere('iata_code_name', 'LIKE', "%{$term}%")
            ->limit(10)
            ->get()
            ->map(function ($airport) {
                return [
                    'code' => $airport->iata_code,
                    'name' => $airport->name,
                    'label' => $airport->iata_code_name,
                ];
            });

        // LOG::info($results);
        return response()->json($results);
    }

    public function searchFlights(Request $request)
    {
        $userId = auth()->id();
        $this->logFlightBooking('info', 'Flight search request received', [
            'user_id' => $userId,
            'request' => $request->all(),
        ]);

        try {
            // Validate and prepare request data
            $requestData = $this->prepareRequestData($request);

            // Make API request
            $apiResponse = $this->callFlightSearchApi($requestData);

            if (!$apiResponse['success']) {
                $this->logFlightBooking('error', 'Flight search API failed', [
                    'user_id' => $userId,
                    'status' => $apiResponse['status'],
                    'request_data' => $requestData,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'API request failed',
                    'status' => $apiResponse['status'],
                    'body' => $apiResponse['body'],
                ], $apiResponse['status']);
            }

            // Parse flight data based on travel mode
            $parsedData = $this->parseFlightData($apiResponse['data'], $request->travelMode);

            // Filter flights by allowed airlines
            $filteredData = $this->filterFlightsByAirlines($parsedData);

            if (empty($filteredData['flights'])) {
                $this->logFlightBooking('info', 'Flight search returned no flights', [
                    'user_id' => $userId,
                    'request_data' => $requestData,
                ]);
                return $this->renderNoFlightsView($request, $requestData);
            }

            // Prepare response data
            $responseData = $this->prepareResponseData($filteredData, $request, $requestData);

            $this->logFlightBooking('info', 'Flight search completed successfully', [
                'user_id' => $userId,
                'flights_count' => count($responseData['flights']),
                'min_price' => $responseData['minTicketPrice'] ?? null,
                'max_price' => $responseData['maxTicketPrice'] ?? null,
                'response' => $responseData
            ]);
            return Inertia::render('Bookings/SubAgentFlightBooking', $responseData);
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'Flight search exception', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return Inertia::render('Bookings/SubAgentFlightBooking', [
                'success' => false,
                'flights' => [],
            ]);
        }
    }


    // --- Helper Functions ---

    /**
     * Normalize API response fields to arrays
     */
    private function normalizeToArray($value): array
    {
        if (is_array($value) && array_keys($value) === range(0, count($value) - 1)) {
            return $value; // already a numeric array
        }
        if ($value === null) {
            return [];
        }
        return [$value];
    }

    /**
     * Prepare request data for different travel modes
     */
    private function prepareRequestData(Request $request): array
    {
        $date = '';
        $returnDate = '';

        if ($request->travelMode == 'one_way') {
            $date = Carbon::parse($request->departureDate)->format('dmy');
            return [
                "departure" => $request->from,
                "arrival" => $request->to,
                "date" => $date,
                "return_date" => 0,
                "class_type" => $request->selectedClass['id'],
                "passengers" => [
                    "ADT" => $request->adults ?? 1,
                    "CHD" => $request->children ?? 0,
                    "INF" => $request->infants ?? 0,
                ],
                "multiple1" => 0,
                "multiple2" => 0
            ];
        }

        if ($request->travelMode == 'round_trip') {
            $date = Carbon::parse($request->departureDate)->format('dmy');
            $returnDate = Carbon::parse($request->arrivalDate)->format('dmy');
            return [
                "departure" => $request->from,
                "arrival" => $request->to,
                "date" => $date,
                "return_date" => $returnDate,
                "class_type" => $request->selectedClass['id'],
                "passengers" => [
                    "ADT" => $request->adults ?? 1,
                    "CHD" => $request->children ?? 0,
                    "INF" => $request->infants ?? 0,
                ],
                "multiple1" => 0,
                "multiple2" => 0
            ];
        }

        // Multi-city
        $setOfFlights = [];
        foreach ($request->flights as $flight) {
            $date = Carbon::parse($flight['departureDate'])->format('dmy');
            $setOfFlights[] = [
                "departure" => $flight['from'],
                "arrival" => $flight['to'],
                "date" => $date
            ];
        }

        return [
            "class_type" => $request->selectedClass['id'],
            "passengers" => [
                "ADT" => $request->adults ?? 1,
                "CHD" => $request->children ?? 0,
                "INF" => $request->infants ?? 0,
            ],
            "ismultiway" => $setOfFlights
        ];
    }

    /**
     * Call the flight search using AmadeusService
     */
    private function callFlightSearchApi(array $data): array
    {
        $this->logFlightBooking('info', 'Calling AmadeusService.masterPricerTravelBoardSearch', [
            'request_data' => $data,
        ]);

        try {
            // Call AmadeusService directly instead of HTTP API
            $response = $this->amadeusService->masterPricerTravelBoardSearch($data);

            $this->logFlightBooking('info', 'AmadeusService flight search response received', [
                'response' => $response,
            ]);

            return [
                'success' => !isset($response['error']),
                'status' => isset($response['error']) ? 500 : 200,
                'body' => json_encode($response),
                'data' => !isset($response['error']) ? $response : null
            ];
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'AmadeusService flight search failed', [
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'status' => 500,
                'body' => $e->getMessage(),
                'data' => null
            ];
        }
    }

    /**
     * Parse flight data based on travel mode
     */
    private function parseFlightData(array $flights, string $travelMode): array
    {
        return match ($travelMode) {
            'one_way' => $this->parseOneWayFlights($flights),
            'round_trip' => $this->parseRoundTripFlights($flights),
            default => $this->parseMultiCityFlights($flights)
        };
    }

    /**
     * Parse one-way flights
     */
    private function parseOneWayFlights(array $flights): array
    {
        $flightsNew = [];
        $airlines = [];

        // Extract cabin details
        $cabinDetails = $this->extractCabinDetails($flights);

        // Parse flight indexes
        $flightIndexes = $this->normalizeToArray(
            $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['flightIndex'] ?? []
        );

        foreach ($flightIndexes as $index => $flightIndex) {
            $segRef = $flightIndex['requestedSegmentRef']['segRef'] ?? '1';
            $tripType = $segRef == '1' ? 'Depart' : 'Return';

            $groupOfFlightsList = $this->normalizeToArray($flightIndex['groupOfFlights'] ?? []);

            Log::channel('flight_booking')->info("Processing flightIndex #{$index}, tripref: {$segRef}, groupCount: " . count($groupOfFlightsList));

            foreach ($groupOfFlightsList as $gIndex => $groupOfFlights) {
                // Ensure flightProposal is an array
                $proposals = $this->normalizeToArray($groupOfFlights['propFlightGrDetail']['flightProposal'] ?? []);
                $ref = $proposals[0]['ref'] ?? null;

                $flightInfo = $this->parseFlightSegment($groupOfFlights, $tripType, $cabinDetails);

                if (!empty($flightInfo['segments'])) {
                    $flightsNew[] = [
                        'refNumber' => $ref,
                        'flightInfo' => $flightInfo['segments']
                    ];
                    $airlines = array_merge($airlines, $flightInfo['airlines']);
                }
            }
        }

        // Parse prices and cabins
        $result = $this->parsePricesAndCabins($flights, $flightsNew);
        $result['airlines'] = array_unique(array_filter($airlines));

        return $result;
    }

    /**
     * Parse round trip flights
     */
    private function parseRoundTripFlights(array $flights): array
    {
        $flightsNew = [];
        $airlines = [];
        $roundTripFlightsTemp = [];

        // Extract cabin details
        $cabinDetails = $this->extractCabinDetails($flights);

        // Parse flight indexes
        $groupOfFlightsIndexes = $this->normalizeToArray(
            $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['flightIndex'] ?? []
        );

        foreach ($groupOfFlightsIndexes as $groupOfFlightsIndex) {
            $segRef = $groupOfFlightsIndex['requestedSegmentRef']['segRef'] ?? '1';
            $tripType = $segRef == '1' ? 'Departure' : 'Return';

            $groupOfFlightsList = $this->normalizeToArray($groupOfFlightsIndex['groupOfFlights'] ?? []);

            foreach ($groupOfFlightsList as $groupOfFlights) {
                $flightInfo = $this->parseFlightSegment($groupOfFlights, $tripType, $cabinDetails);

                if (!empty($flightInfo['segments'])) {
                    $proposals = $this->normalizeToArray($groupOfFlights['propFlightGrDetail']['flightProposal'] ?? []);
                    $roundTripFlightsTemp[] = [
                        'refNumber' => $proposals[0]['ref'] ?? null,
                        'flightInfo' => $flightInfo['segments']
                    ];
                    $airlines = array_merge($airlines, $flightInfo['airlines']);
                }
            }
        }

        // Merge flights by refNumber
        foreach ($roundTripFlightsTemp as $flight) {
            $refNumber = $flight['refNumber'];
            if (isset($flightsNew[$refNumber])) {
                $flightsNew[$refNumber]['flightInfo'] = array_merge(
                    $flightsNew[$refNumber]['flightInfo'],
                    $flight['flightInfo']
                );
            } else {
                $flightsNew[$refNumber] = $flight;
            }
        }

        $flightsNew = array_values($flightsNew);

        // Parse prices and cabins
        $result = $this->parsePricesAndCabins($flights, $flightsNew);
        $result['airlines'] = array_unique(array_filter($airlines));

        return $result;
    }

    /**
     * Parse multi-city flights
     * Multi-city flights have multiple segment references (segRef: 1, 2, 3, etc.)
     * Each segment represents a leg of the multi-city journey
     */
    private function parseMultiCityFlights(array $flights): array
    {
        $flightsNew = [];
        $airlines = [];
        $multiCityFlightsTemp = [];

        // Extract cabin details
        $cabinDetails = $this->extractCabinDetails($flights);

        // Parse flight indexes - each index represents a leg of the journey
        $flightIndexes = $this->normalizeToArray(
            $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['flightIndex'] ?? []
        );

        foreach ($flightIndexes as $flightIndex) {
            $segRef = $flightIndex['requestedSegmentRef']['segRef'] ?? '1';
            $tripType = 'Leg ' . $segRef;

            $groupOfFlightsList = $this->normalizeToArray($flightIndex['groupOfFlights'] ?? []);

            foreach ($groupOfFlightsList as $groupOfFlights) {
                $flightInfo = $this->parseFlightSegment($groupOfFlights, $tripType, $cabinDetails);

                if (!empty($flightInfo['segments'])) {
                    $multiCityFlightsTemp[] = [
                        'refNumber' => $groupOfFlights['propFlightGrDetail']['flightProposal'][0]['ref'] ?? null,
                        'segRef' => $segRef,
                        'flightInfo' => $flightInfo['segments']
                    ];
                    $airlines = array_merge($airlines, $flightInfo['airlines']);
                }
            }
        }

        // Group flights by refNumber, merging all legs into one flight option
        foreach ($multiCityFlightsTemp as $flight) {
            $refNumber = $flight['refNumber'];
            if (isset($flightsNew[$refNumber])) {
                // Append segments from this leg to existing flight
                $flightsNew[$refNumber]['flightInfo'] = array_merge(
                    $flightsNew[$refNumber]['flightInfo'],
                    $flight['flightInfo']
                );
            } else {
                $flightsNew[$refNumber] = [
                    'refNumber' => $refNumber,
                    'flightInfo' => $flight['flightInfo']
                ];
            }
        }

        $flightsNew = array_values($flightsNew);

        // Parse prices and cabins
        $result = $this->parsePricesAndCabins($flights, $flightsNew);
        $result['airlines'] = array_unique(array_filter($airlines));

        return $result;
    }

    /**
     * Extract cabin details from flight data
     */
    private function extractCabinDetails(array $flights): array
    {
        $cabinDetails = [];
        $cabinMapCodes = [
            'M' => 'Economy',
            'W' => 'Premium Economy',
            'C' => 'Business',
            'F' => 'First',
        ];

        $recommendations = $this->normalizeToArray(
            $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['recommendation'] ?? []
        );

        foreach ($recommendations as $recommendation) {
            $paxFareProducts = $this->normalizeToArray($recommendation['paxFareProduct'] ?? []);

            foreach ($paxFareProducts as $paxFareProduct) {
                $fareDetails = $this->normalizeToArray($paxFareProduct['fareDetails']['groupOfFares'] ?? []);

                foreach ($fareDetails as $fareDetail) {
                    $productInfo = $fareDetail['productInformation']['cabinProduct'] ?? [];
                    $ref = $fareDetail['productInformation']['fareProductDetail']['fareBasis'] ?? uniqid('ref_');

                    $cabin = $productInfo['cabin'] ?? null;
                    $cabinDetails[$ref] = [
                        'cabinCode' => $cabin,
                        'classType' => $cabinMapCodes[$cabin] ?? 'Unknown',
                        'rbd' => $productInfo['rbd'] ?? null,
                    ];
                }
            }
        }



        return $cabinDetails;
    }

    /**
     * Parse a single flight segment
     */
    private function parseFlightSegment(array $groupOfFlights, string $tripType, array $cabinDetails): array
    {
        $segments = [];
        $airlines = [];

        $flightDetailsList = $this->normalizeToArray($groupOfFlights['flightDetails'] ?? []);

        foreach ($flightDetailsList as $flightDetails) {
            if (!isset($flightDetails['flightInformation'])) {
                continue;
            }

            $info = $flightDetails['flightInformation'];
            $segment = $this->extractFlightInfo($info);

            if ($segment) {
                // Add trip type and cabin info
                $segment['tripType'] = $tripType;

                // Get cabin info
                $firstCabin = reset($cabinDetails);
                $segment['cabinCode'] = $firstCabin['cabinCode'] ?? null;
                $segment['classType'] = $firstCabin['classType'] ?? 'Economy';
                $segment['rbd'] = $firstCabin['rbd'] ?? null;

                $segments[] = $segment;
                $airlines[] = $segment['airlineCode'];
            }
        }

        return [
            'segments' => $segments,
            'airlines' => $airlines
        ];
    }

    /**
     * Extract flight information from flight data
     */
    private function extractFlightInfo(array $info): ?array
    {
        $locations = $this->normalizeToArray($info['location'] ?? []);
        if (count($locations) < 2) {
            return null;
        }

        $departureAirport = $locations[0]['locationId'] ?? null;
        $arrivalAirport = $locations[1]['locationId'] ?? null;

        $productDateTime = $info['productDateTime'] ?? [];
        $companyId = $info['companyId'] ?? [];

        // Format times
        $departureDateTime = $this->formatDateTime(
            $productDateTime['dateOfDeparture'] ?? '',
            $productDateTime['timeOfDeparture'] ?? ''
        );

        $arrivalDateTime = $this->formatDateTime(
            $productDateTime['dateOfArrival'] ?? '',
            $productDateTime['timeOfArrival'] ?? ''
        );

        // Calculate duration
        $duration = $this->calculateFlightDuration($productDateTime);

        $marketingCarrier = $companyId['marketingCarrier'] ?? '';
        $flightNumber = $info['flightOrtrainNumber'] ?? '';
        $flightCode = trim($marketingCarrier . ' ' . $flightNumber);
        $operatingCarrier = $companyId['operatingCarrier'] ?? $marketingCarrier;

        // Flight indicator: typically "ET" for e-ticket
        $flightIndicator = 'ET';

        return [
            'flightCode' => $flightCode,
            'airlineCode' => $marketingCarrier,
            'marketingCompany' => $marketingCarrier,
            'operatingCompany' => $operatingCarrier,
            'flightNumber' => $flightNumber,
            'flightIndicator' => $flightIndicator,
            'departureTime' => $departureDateTime,
            'departureAirport' => $departureAirport,
            'duration' => $duration,
            'arrivalTime' => $arrivalDateTime,
            'arrivalAirport' => $arrivalAirport,
        ];
    }

    /**
     * Format date and time
     */
    private function formatDateTime(?string $date, ?string $time): string
    {
        if (!$date || !$time || strlen($time) < 4) {
            return '';
        }

        $formattedTime = substr($time, 0, 2) . ':' . substr($time, 2, 2);
        return $date . ',' . $formattedTime;
    }

    /**
     * Calculate flight duration
     */
    private function calculateFlightDuration(array $productDateTime): string
    {
        try {
            $departureDate = $productDateTime['dateOfDeparture'] ?? '';
            $departureTime = $productDateTime['timeOfDeparture'] ?? '';
            $arrivalDate = $productDateTime['dateOfArrival'] ?? '';
            $arrivalTime = $productDateTime['timeOfArrival'] ?? '';

            if (!$departureDate || !$departureTime || !$arrivalDate || !$arrivalTime) {
                return '';
            }

            $depDateTime = Carbon::createFromFormat('ymdHis', $departureDate . $departureTime . '00');
            $arrDateTime = Carbon::createFromFormat('ymdHis', $arrivalDate . $arrivalTime . '00');

            if (isset($productDateTime['dateVariation']) && $productDateTime['dateVariation'] > 0) {
                $arrDateTime->addDays((int) $productDateTime['dateVariation']);
            }

            $diff = $depDateTime->diff($arrDateTime);
            $duration = '';

            if ($diff->h != 0)
                $duration .= $diff->h . ' H ';
            if ($diff->i != 0)
                $duration .= $diff->i . ' Min';

            return trim($duration);
        } catch (\Exception $e) {
            return '';
        }
    }

    /**
     * Parse prices and cabin information
     */
    private function parsePricesAndCabins(array $flights, array $flightsNew): array
    {
        // Group identical flights into a single flight option
        $groupedFlights = [];
        foreach ($flightsNew as $flight) {
            $segmentKeys = [];
            foreach ($flight['flightInfo'] as $seg) {
                $segmentKeys[] = ($seg['marketingCompany'] ?? $seg['airlineCode'] ?? '') . '_' .
                    ($seg['flightNumber'] ?? '') . '_' .
                    ($seg['departureTime'] ?? '') . '_' .
                    ($seg['departureAirport'] ?? '') . '_' .
                    ($seg['arrivalAirport'] ?? '');
            }
            $flightHash = md5(implode('|', $segmentKeys));

            if (!isset($groupedFlights[$flightHash])) {
                $groupedFlights[$flightHash] = $flight;
                $groupedFlights[$flightHash]['associatedRefNumbers'] = [$flight['refNumber']];
            } else {
                $groupedFlights[$flightHash]['associatedRefNumbers'][] = $flight['refNumber'];
            }
        }

        // Set empty price placeholders — prices will be loaded separately via fetch-pricing
        foreach ($groupedFlights as &$flight) {
            $flight['price'] = [
                'finalPrice' => null,
                'basicPrice' => null,
                'currency' => null,
                'fares' => []
            ];
            // Pre-declare properties so Vue reactivity can track them
            $flight['pricing_loading'] = false;
            $flight['pricing_error'] = null;
            $flight['pricing_rules'] = null;
            $flight['fare_family'] = null;
        }
        unset($flight);

        return [
            'flights' => array_values($groupedFlights),
            'minFinalPrice' => 0,
            'maxFinalPrice' => 0
        ];
    }

    /**
     * Extract baggage information from flight data
     *
     * The Amadeus MasterPricer serviceFeesGrp structure is:
     *   serviceFeesGrp → serviceCoverageInfoGrp[] → maps coverage items to recommendations
     *   serviceFeesGrp → freeBagAllowanceGrp[] → maps baggage allowances by sequential item number
     *
     * serviceCoverageInfoGrp[i].itemNumberInfo.itemNumber.number = coverage item number
     * serviceCoverageInfoGrp[i].serviceCovInfoGrp.coveragePerFlightsInfo.numberOfItemsDetails.refNum = recommendation ref
     * serviceCoverageInfoGrp[i].serviceCovInfoGrp.refInfo.referencingDetail.refNumber = baggage item number (links to freeBagAllowanceGrp)
     *
     * freeBagAllowanceGrp[j].itemNumberInfo.itemNumberDetails.number = baggage item number
     * freeBagAllowanceGrp[j].freeBagAllownceInfo.baggageDetails = { freeAllowance, quantityCode, unitQualifier }
     *
     * @return array Keyed by recommendation refNumber → ['checked' => '30KG' or '2PC', 'unit' => 'K' or 'N']
     */
    private function extractBaggageInfo(array $flights): array
    {
        $baggageAllowances = [];
        $serviceFeesGrp = $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['serviceFeesGrp'] ?? [];

        // Step 1: Build a lookup of baggage details keyed by item number from freeBagAllowanceGrp
        $baggageLookup = [];
        $freeBagAllowanceGrp = $this->normalizeToArray($serviceFeesGrp['freeBagAllowanceGrp'] ?? []);

        foreach ($freeBagAllowanceGrp as $baggage) {
            $itemNumber = $baggage['itemNumberInfo']['itemNumberDetails']['number'] ?? null;
            $allowance = $baggage['freeBagAllownceInfo']['baggageDetails'] ?? [];

            if ($itemNumber !== null) {
                $freeAllowance = $allowance['freeAllowance'] ?? null;
                $quantityCode = $allowance['quantityCode'] ?? null; // W=Weight, N=Number of pieces
                $unitQualifier = $allowance['unitQualifier'] ?? null; // K=Kilograms, L=Pounds

                // Format the checked baggage string
                $checkedStr = null;
                if ($freeAllowance !== null && (int) $freeAllowance > 0) {
                    if ($quantityCode === 'N') {
                        // Piece-based: e.g., "1PC", "2PC"
                        $checkedStr = $freeAllowance . 'PC';
                    } else {
                        // Weight-based: e.g., "30KG", "35KG"
                        $unit = ($unitQualifier === 'L') ? 'LB' : 'KG';
                        $checkedStr = $freeAllowance . $unit;
                    }
                } elseif ($freeAllowance !== null) {
                    $checkedStr = '0KG'; // Explicitly no baggage
                }

                $baggageLookup[$itemNumber] = [
                    'checked' => $checkedStr,
                    'freeAllowance' => $freeAllowance,
                    'quantityCode' => $quantityCode,
                    'unitQualifier' => $unitQualifier,
                ];
            }
        }

        // Step 2: Build mapping from recommendation refNumber to baggage item number
        // via serviceCoverageInfoGrp
        // Step 2: Build mapping from recommendation refNumber to baggage item number
        // via serviceCoverageInfoGrp
        $serviceCoverageInfoGrp = $this->normalizeToArray($serviceFeesGrp['serviceCoverageInfoGrp'] ?? []);

        foreach ($serviceCoverageInfoGrp as $coverage) {
            // The coverage item number (this is the coverage group index, not directly recommendation)
            $coverageItemNumber = $coverage['itemNumberInfo']['itemNumber']['number'] ?? null;

            // Get the service coverage info group (can be single or array)
            $serviceCovInfoGrp = $coverage['serviceCovInfoGrp'] ?? null;
            if (!$serviceCovInfoGrp)
                continue;

            // Normalize: could be single object or array
            $serviceCovInfoItems = isset($serviceCovInfoGrp['paxRefInfo']) ? [$serviceCovInfoGrp] : $this->normalizeToArray($serviceCovInfoGrp);

            foreach ($serviceCovInfoItems as $covInfo) {
                // Get the recommendation reference number from coveragePerFlightsInfo
                $flightsInfo = $covInfo['coveragePerFlightsInfo'] ?? null;
                if (!$flightsInfo)
                    continue;

                // numberOfItemsDetails contains the recommendation reference
                $numberOfItemsDetails = $flightsInfo['numberOfItemsDetails'] ?? null;
                if (!$numberOfItemsDetails)
                    continue;

                $refQualifier = $numberOfItemsDetails['referenceQualifier'] ?? null;
                $recommendationRef = $numberOfItemsDetails['refNum'] ?? null;

                if ($refQualifier !== 'RS' || !$recommendationRef)
                    continue;

                // Get the baggage item reference from refInfo
                $refInfo = $covInfo['refInfo'] ?? null;
                if ($refInfo) {
                    $referencingDetail = $refInfo['referencingDetail'] ?? null;
                    if ($referencingDetail) {
                        // Normalize referencingDetail (could be single or array)
                        $refDetails = isset($referencingDetail['refQualifier']) ? [$referencingDetail] : $this->normalizeToArray($referencingDetail);
                        foreach ($refDetails as $refDetail) {
                            $refQual = $refDetail['refQualifier'] ?? null;
                            $bagItemRef = $refDetail['refNumber'] ?? null;

                            // refQualifier 'F' = fare/baggage reference
                            if ($refQual === 'F' && $bagItemRef && isset($baggageLookup[$bagItemRef])) {
                                $baggageAllowances[$recommendationRef] = $baggageLookup[$bagItemRef];
                            }
                        }
                    }
                }

                // Fallback: if coverageItemNumber matches a baggage item directly
                if (!isset($baggageAllowances[$recommendationRef]) && $coverageItemNumber && isset($baggageLookup[$coverageItemNumber])) {
                    $baggageAllowances[$recommendationRef] = $baggageLookup[$coverageItemNumber];
                }
            }
        }

        // Step 3: Fallback — if serviceCoverageInfoGrp mapping didn't work,
        // try direct sequential mapping (item 1 → recommendation 1, etc.)
        if (empty($baggageAllowances) && !empty($baggageLookup)) {
            $baggageAllowances = $baggageLookup;
        }

        return $baggageAllowances;
    }

    /**
     * Extract service descriptions from MasterPricer serviceDetailsGrp
     */
    private function extractServiceDescriptions(array $flights): array
    {
        $serviceFeesGrp = $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['serviceFeesGrp'] ?? [];
        $serviceDetailsGrp = $this->normalizeToArray($serviceFeesGrp['serviceDetailsGrp'] ?? []);
        $descriptions = [];

        foreach ($serviceDetailsGrp as $service) {
            $number = $service['feeDescriptionGrp']['itemNumberInfo']['itemNumberDetails']['number'] ?? null;
            $name = $service['commercialName']['freeText'] ?? '';

            if ($number !== null && $name) {
                $descriptions[$number] = $name;
            }
        }

        return $descriptions;
    }

    /**
     * Extract fare family information from MasterPricer familyInformation element
     * This creates a lookup map of fare families by refNumber
     */
    private function extractFareFamilyFromMasterPricer(array $flights, array $serviceDescriptions): array
    {
        $fareFamilies = [];

        // Try to get familyInformation from MasterPricer response
        $rawFamilyInfo = $flights['soapenvBody']['Fare_MasterPricerTravelBoardSearchReply']['familyInformation'] ?? null;

        $familyInformation = $this->normalizeToArray($rawFamilyInfo ?? []);

        foreach ($familyInformation as $index => $family) {
            // Skip if empty family data
            if (empty($family) || !is_array($family)) {
                continue;
            }

            // Try multiple possible field names for the fare family data
            $refNumber = $family['refNumber'] ?? $family['ref'] ?? null;
            $familyName = $family['fareFamilyname'] ?? $family['fareFamilyName'] ?? $family['commercialFamilyDetails']['commercialFamily']['freeText'] ?? null;
            $carrier = $family['carrier'] ?? $family['companyIdentification']['marketingCompany'] ?? null;

            if ($refNumber && $familyName) {
                // Parse services included in this fare family
                $services = $this->normalizeToArray($family['services'] ?? []);
                $familyServices = [];
                foreach ($services as $service) {
                    $ref = $service['reference'] ?? null;
                    if ($ref && isset($serviceDescriptions[$ref])) {
                        $familyServices[] = [
                            'description' => $serviceDescriptions[$ref],
                            'status' => $service['status'] ?? null
                        ];
                    }
                }

                $fareFamilies[$refNumber] = [
                    'name' => $familyName,
                    'carrier' => $carrier,
                    'refNumber' => $refNumber,
                    'services' => $familyServices
                ];
            }
        }

        // Log extracted fare families for debugging
        $this->logFlightBooking('info', 'Extracted fare families', [
            'fareFamilies' => $fareFamilies,
            'rawFamilyInfo' => $rawFamilyInfo
        ]);

        return $fareFamilies;
    }

    /**
     * Fetch fare family descriptions for unique airline/route combinations
     *
     * @param array $flightsNew - Array of parsed flights
     * @param string $origin - Origin airport code
     * @param string $destination - Destination airport code
     * @param string|null $flightDate - Flight date in Y-m-d format
     * @return array - Keyed by carrier code
     */
    private function fetchFareFamilyDescriptions(array $flightsNew, string $origin, string $destination, ?string $flightDate = null): array
    {
        $fareFamilyDescriptions = [];
        $processedCarriers = [];

        // Get unique carriers from flights
        foreach ($flightsNew as $flight) {
            if (!empty($flight['flightInfo'])) {
                $carrier = strtoupper(trim($flight['flightInfo'][0]['airlineCode'] ?? ''));
                if ($carrier && !in_array($carrier, $processedCarriers)) {
                    $processedCarriers[] = $carrier;
                }
            }
        }

        // Fetch fare family description for each carrier
        foreach ($processedCarriers as $carrier) {
            try {
                $amadeusService = app(AmadeusService::class);
                $response = $amadeusService->getFareFamilyDescription([
                    'fareFamilyName' => '', // Empty to get all fare families
                    'origin' => $origin,
                    'destination' => $destination,
                    'carrier' => $carrier,
                    'flightDate' => $flightDate,
                ]);

                $parsed = $this->parseFareFamilyResponse($response);
                if (!empty($parsed)) {
                    $fareFamilyDescriptions[$carrier] = $parsed;
                }
            } catch (\Exception $e) {
                Log::channel('flight_booking')->warning("Failed to fetch fare family for {$carrier}: " . $e->getMessage());
            }
        }

        return $fareFamilyDescriptions;
    }

    /**
     * Parse fare family description response
     */
    private function parseFareFamilyResponse(array $response): array
    {
        $families = [];

        $descriptionGroups = $this->normalizeToArray(
            $response['soapenvBody']['Fare_GetFareFamilyDescriptionReply']['fareFamilyDescriptionGroup'] ?? []
        );

        foreach ($descriptionGroups as $group) {
            $familyName = $group['fareInformation']['discountDetails']['rateCategory'] ?? null;

            if (!$familyName) {
                continue;
            }

            // Parse services included in this fare family
            $services = [];
            $ocFeeInfo = $this->normalizeToArray($group['ocFeeInformation'] ?? []);

            foreach ($ocFeeInfo as $fee) {
                $type = $fee['feeDescription']['dataTypeInformation']['type'] ?? null;
                $status = $fee['feeDescription']['dataInformation']['indicator'] ?? null;
                $description = $fee['feeFreeFlowDescription']['freeText'] ?? null;

                // Parse fee amount if available
                $amount = null;
                $currency = null;
                if (isset($fee['ocFeeAmount']['monetaryDetails'])) {
                    $amount = $fee['ocFeeAmount']['monetaryDetails']['amount'] ?? null;
                    $currency = $fee['ocFeeAmount']['monetaryDetails']['currency'] ?? 'LKR';
                }

                $services[] = [
                    'type' => $type, // BG=Baggage, ML=Meal, ST=Seat, etc.
                    'status' => $status, // INC=Included, CHA=Chargeable, NOF=Not Offered
                    'description' => is_array($description) ? implode(' ', $description) : $description,
                    'amount' => $amount,
                    'currency' => $currency,
                    'statusLabel' => $this->getServiceStatusLabel($status),
                ];
            }

            // Parse free text descriptions
            $freeTexts = [];
            $freeFlowDesc = $this->normalizeToArray($group['freeFlowDescription'] ?? []);
            foreach ($freeFlowDesc as $desc) {
                $text = $desc['freeText'] ?? null;
                if ($text) {
                    $freeTexts[] = is_array($text) ? implode(' ', $text) : $text;
                }
            }

            $families[$familyName] = [
                'name' => $familyName,
                'services' => $services,
                'descriptions' => $freeTexts,
            ];
        }

        return $families;
    }

    /**
     * Get human-readable label for service status
     */
    private function getServiceStatusLabel(?string $status): string
    {
        return match ($status) {
            'INC' => 'Included',
            'CHA' => 'Chargeable',
            'NOF' => 'Not Offered',
            'NI' => 'Not Included',
            default => $status ?? 'Unknown',
        };
    }

    /**
     * Parse a single recommendation
     */
    private function parseRecommendation(array $recommendation, array $mapPtc, array $baggageAllowances, ?string $airlineCode = null, array $fareFamilies = []): ?array
    {
        $passengerDetails = [];
        $totalBaseFare = 0;
        $totalTaxes = 0;
        $cabins = [];
        $fares = [];

        $cabinMap = [
            'M' => 'Economy',
            'Y' => 'Economy',
            'W' => 'Premium Economy',
            'S' => 'Premium Economy',
            'C' => 'Business',
            'J' => 'Business',
            'D' => 'Business',
            'I' => 'Business',
            'F' => 'First',
            'P' => 'First',
            'A' => 'First',
            'R' => 'First',
        ];

        $itemNumber = $recommendation['itemNumber']['itemNumberId']['number'] ?? null;
        $baggageInfo = $baggageAllowances[$itemNumber] ?? null;

        $fareFamilyData = $recommendation['fareFamilyRef'] ?? null;
        $fareFamilyRef = null;
        if ($fareFamilyData) {
            if (is_array($fareFamilyData) && isset($fareFamilyData['referencingDetail'])) {
                $fareFamilyRef = $fareFamilyData['referencingDetail']['refNumber'] ?? null;
            } elseif (is_array($fareFamilyData) && count($fareFamilyData) > 0 && isset($fareFamilyData[0]['referencingDetail'])) {
                $fareFamilyRef = $fareFamilyData[0]['referencingDetail']['refNumber'] ?? null;
            }
        }

        // Log fare family data for debugging
        $this->logFlightBooking('info', 'Fare family data in recommendation', [
            'fareFamilyData' => $fareFamilyData,
            'fareFamilyRef' => $fareFamilyRef,
            'recommendationItemNumber' => $itemNumber
        ]);

        $fareFamily = null;
        $familyServices = [];
        if ($fareFamilyRef && isset($fareFamilies[$fareFamilyRef])) {
            $fareFamily = $fareFamilies[$fareFamilyRef];
            $familyServices = $fareFamily['services'] ?? [];
        }

        // Log fare family matching for debugging
        $this->logFlightBooking('info', 'Fare family matching', [
            'fareFamilyRef' => $fareFamilyRef,
            'fareFamilyFound' => $fareFamily !== null,
            'fareFamily' => $fareFamily,
            'availableFareFamilyRefs' => array_keys($fareFamilies)
        ]);

        $paxFareProducts = $this->normalizeToArray($recommendation['paxFareProduct'] ?? []);

        // We use the familyServices extracted from the fare family ref
        $carryOnInfo = null;

        foreach ($paxFareProducts as $item) {
            $passengerData = $this->parsePassengerFare($item, $mapPtc, $cabinMap, $baggageInfo, $carryOnInfo, $familyServices);

            if ($passengerData) {
                $passengerDetails[] = $passengerData['passengerDetail'];
                $totalBaseFare += $passengerData['passengerDetail']['netFareAmount'] * $passengerData['passengerDetail']['qty'];
                $totalTaxes += $passengerData['passengerDetail']['totalTaxAmount'] * $passengerData['passengerDetail']['qty'];
                $cabins = array_merge($cabins, $passengerData['cabins']);
                $fares = array_merge($fares, $passengerData['fares']);
            }
        }

        if (empty($passengerDetails)) {
            return null;
        }

        // Step 1: Get airline commission percentage from database
        $airlineCommissionPercent = 0;
        if ($airlineCode) {
            $airline = AirLine::where('code', $airlineCode)->first();
            if ($airline && $airline->commission > 0) {
                $airlineCommissionPercent = $airline->commission;
            }
        }


        // Step 2: Get business markup settings
        $businessMarkupPercent = 0;
        $businessMarkupFixed = 0;
        $businessMarkupType = null;
        $authUser = auth()->user();
        $business = Business::select('markup_type', 'markup_value')->where('id', $authUser->business_id)->first();

        if ($business && $business->markup_value) {
            $businessMarkupType = $business->markup_type;
            if ($business->markup_type == 'commission') {
                $businessMarkupPercent = $business->markup_value;
            } else if ($business->markup_type == 'amount') {
                $businessMarkupFixed = $business->markup_value;
            }
        }

        // Step 3: Calculate per-passenger commission and markup
        $airlineCommissionTotal = 0;
        $businessMarkupTotal = 0;

        foreach ($passengerDetails as &$passenger) {
            $passengerNetFare = $passenger['netFareAmount'];
            $passengerQty = $passenger['qty'];

            // Calculate airline commission for this passenger type (per passenger)
            $passengerAirlineCommission = $passengerNetFare * $airlineCommissionPercent / 100;

            // Calculate business markup for this passenger type (per passenger)
            if ($businessMarkupType == 'commission') {
                $passengerBusinessMarkup = $passengerNetFare * $businessMarkupPercent / 100;
            } else if ($businessMarkupType == 'amount') {
                $passengerBusinessMarkup = $businessMarkupFixed;
            } else {
                $passengerBusinessMarkup = 0;
            }

            // Add per-passenger breakdown to each passenger detail
            $passenger['airlineCommission'] = $passengerAirlineCommission;
            $passenger['airlineCommissionPercent'] = $airlineCommissionPercent;
            $passenger['businessMarkup'] = $passengerBusinessMarkup;
            $passenger['businessMarkupPercent'] = $businessMarkupPercent;
            $passenger['businessMarkupType'] = $businessMarkupType;

            // Price after airline commission (per passenger)
            $passenger['priceAfterCommission'] = $passengerNetFare - $passengerAirlineCommission;

            // Final price per passenger = (Base Fare - Commission) + Markup + Taxes
            $passenger['finalPrice'] = $passenger['priceAfterCommission'] + $passengerBusinessMarkup + $passenger['totalTaxAmount'];

            // Add to totals
            $airlineCommissionTotal += $passengerAirlineCommission * $passengerQty;
            $businessMarkupTotal += $passengerBusinessMarkup * $passengerQty;
        }
        unset($passenger); // Break reference

        // Calculate overall totals
        $priceAfterCommission = $totalBaseFare - $airlineCommissionTotal;
        $finalPrice = $priceAfterCommission + $businessMarkupTotal + $totalTaxes;

        // Log pricing calculations for troubleshooting
        $this->logFlightBooking('info', 'Pricing calculation details', [
            'airlineCode' => $airlineCode,
            'airlineCommissionPercent' => $airlineCommissionPercent,
            'businessMarkupType' => $businessMarkupType,
            'businessMarkupPercent' => $businessMarkupPercent,
            'businessMarkupFixed' => $businessMarkupFixed,
            'originalValues' => [
                'totalBaseFare' => $totalBaseFare,
                'totalTaxes' => $totalTaxes,
                'passengerDetails' => $passengerDetails
            ],
            'calculations' => [
                'airlineCommissionTotal' => $airlineCommissionTotal,
                'businessMarkupTotal' => $businessMarkupTotal,
                'priceAfterCommission' => $priceAfterCommission,
                'finalPrice' => $finalPrice
            ]
        ]);

        // Step 4: Update fares array with calculated prices including commission/markup
        foreach ($fares as &$fare) {
            if (isset($fare['price']) && $fare['price'] > 0) {
                $fareNetPrice = $fare['price']; // Original total fare amount

                // Get the first passenger's base fare and taxes for calculation
                $fareBaseFare = $passengerDetails[0]['netFareAmount'] ?? 0;
                $fareTaxes = $passengerDetails[0]['totalTaxAmount'] ?? 0;

                // Calculate commission and markup for this fare
                $fareCommission = $fareBaseFare * $airlineCommissionPercent / 100;
                if ($businessMarkupType == 'commission') {
                    $fareMarkup = $fareBaseFare * $businessMarkupPercent / 100;
                } elseif ($businessMarkupType == 'amount') {
                    $fareMarkup = $businessMarkupFixed;
                } else {
                    $fareMarkup = 0;
                }

                // Final fare price = (Base - Commission) + Markup + Taxes
                $fare['price'] = ($fareBaseFare - $fareCommission) + $fareMarkup + $fareTaxes;
                $fare['originalPrice'] = $fareNetPrice;
                $fare['commission'] = $fareCommission;
                $fare['markup'] = $fareMarkup;
            }
        }
        unset($fare);

        // For display: basicPrice should show the per-passenger net fare
        $basicPrice = $passengerDetails[0]['netFareAmount'] ?? 0;

        // Step 5: Add fare family to each fare
        foreach ($fares as &$fare) {
            $fare['fareFamily'] = $fareFamily;
        }
        unset($fare);

        // Step 6: Deduplicate fares - remove identical fare cards
        // For branded fares, we want ONE card per brand/cabin combination
        $uniqueFares = [];
        $seenBrands = [];
        foreach ($fares as $fare) {
            $brandName = $fare['fareFamily']['name'] ?? 'Standard';
            $cabinType = $fare['type'] ?? 'Economy';
            $fareBasis = $fare['fareBasis'] ?? '';
            $brandKey = $brandName . '_' . $cabinType . '_' . $fareBasis . '_' . ($fare['price'] ?? 0);

            if (!isset($seenBrands[$brandKey])) {
                $seenBrands[$brandKey] = true;
                $uniqueFares[] = $fare;
            }
        }
        $fares = $uniqueFares;

        return [
            'basicPrice' => $basicPrice,
            'totalBaseFare' => $totalBaseFare,
            'airlineCommission' => $airlineCommissionTotal,
            'airlineCommissionPercent' => $airlineCommissionPercent,
            'priceAfterCommission' => $priceAfterCommission,
            'businessMarkup' => $businessMarkupTotal,
            'businessMarkupPercent' => $businessMarkupPercent,
            'businessMarkupType' => $businessMarkupType,
            'totalTaxes' => $totalTaxes,
            'finalPrice' => $finalPrice,
            'commission' => $businessMarkupTotal, // Keep for backward compatibility
            'passengerDetails' => $passengerDetails,
            'cabins' => array_unique($cabins),
            'fares' => $fares,
            'fareFamily' => $fareFamily,
        ];
    }

    /**
     * Parse passenger fare information
     */
    private function parsePassengerFare(array $item, array $mapPtc, array $cabinMap, ?array $baggageInfo, ?string $carryOnInfo = null, array $familyServices = []): ?array
    {
        $ptc = $item['paxReference']['ptc'] ?? '';
        $passengerType = $mapPtc[$ptc] ?? $ptc;

        $travellers = $item['paxReference']['traveller'] ?? [];
        $qty = is_array($travellers) && isset($travellers[0]) ? count($travellers) : 1;

        $totalFareAmount = (int) ($item['paxFareDetail']['totalFareAmount'] ?? 0);
        $totalTaxAmount = (int) ($item['paxFareDetail']['totalTaxAmount'] ?? 0);
        $netFareAmount = $totalFareAmount - $totalTaxAmount;

        // Extract fare rules
        $fareRules = $this->extractFareRules($item);

        // Extract cabin and fare data
        $cabins = [];
        $fares = [];

        // Handle fareDetails as either array of segments OR single object
        $fareDetailsArray = $item['fareDetails'] ?? [];

        // Check if fareDetails is an array of segment entries (round-trip/multi-city)
        // or a single entry (one-way)
        if (is_array($fareDetailsArray) && isset($fareDetailsArray['groupOfFares'])) {
            // Single segment structure: fareDetails -> groupOfFares
            $fareDetailsArray = [$fareDetailsArray];
        } elseif (is_array($fareDetailsArray)) {
            // Multi-segment structure: fareDetails is array of [{segmentRef, groupOfFares}]
            $fareDetailsArray = $this->normalizeToArray($fareDetailsArray);
        } else {
            $fareDetailsArray = [];
        }

        foreach ($fareDetailsArray as $fareDetail) {
            if (!is_array($fareDetail))
                continue;
            $groupOfFares = $this->normalizeToArray($fareDetail['groupOfFares'] ?? []);

            foreach ($groupOfFares as $fare) {
                if (!is_array($fare) || !isset($fare['productInformation']))
                    continue;
                $cabinProduct = $fare['productInformation']['cabinProduct'] ?? null;
                if (!$cabinProduct)
                    continue;

                $cabinItems = $this->normalizeToArray($cabinProduct);
                foreach ($cabinItems as $product) {
                    if (!is_array($product) || !isset($product['cabin']) || !is_string($product['cabin']) || !isset($cabinMap[$product['cabin']])) {
                        continue;
                    }
                    $cabinType = $cabinMap[$product['cabin']];
                    $cabins[] = $cabinType;

                    // Extract fare product details
                    $fareProductDetail = $fare['productInformation']['fareProductDetail'] ?? [];

                    $fareData = [
                        'type' => $cabinType,
                        'cabinCode' => $product['cabin'] ?? null,
                        'rbd' => $product['rbd'] ?? null,
                        'fareBasis' => $fareProductDetail['fareBasis'] ?? null,
                        'fareType' => $fareProductDetail['fareType'] ?? null,
                        'rules' => [
                            'changeFee' => $fareRules['changeFee'] ?? null,
                            'cancelFee' => $fareRules['cancelFee'] ?? null,
                            'services' => $fareRules['services'] ?? null
                        ],
                        'pricingMessages' => array_merge($fareRules['pricingMessages'] ?? [], array_map(fn($s) => [
                            'category' => 'Service',
                            'qualifier' => 'SVC',
                            'infoType' => null,
                            'description' => $s['description'] ?? '',
                            'amount' => null,
                            'currency' => null,
                        ], $familyServices)),
                        'price' => $totalFareAmount,
                        'baggage' => [
                            'checked' => $baggageInfo['checked'] ?? null,
                            'carry' => $carryOnInfo,
                        ]
                    ];

                    $fares[] = $fareData;
                }
            }
        }

        return [
            'passengerDetail' => [
                'passengerType' => $passengerType,
                'qty' => $qty,
                'totalFareAmount' => $totalFareAmount,
                'totalTaxAmount' => $totalTaxAmount,
                'netFareAmount' => $netFareAmount,
            ],
            'totalFare' => $totalFareAmount * $qty,
            'cabins' => $cabins,
            'fares' => $fares
        ];
    }

    /**
     * Extract fare rules from fare item
     * Parses all pricing messages from Amadeus response
     *
     * Amadeus MasterPricer penalty structure:
     *   qualifier 'PEN' = Penalty (can be change, cancel, or generic)
     *   infoType values help distinguish penalty types
     *   description text is parsed for keywords to differentiate change vs cancel
     *
     * If the description is generic (e.g., "PENALTIES APPLIES"), the amount
     * applies to BOTH change and cancel as the minimum penalty.
     */
    private function extractFareRules(array $item): array
    {
        $fareRules = [
            'changeFee' => null,
            'cancelFee' => null,
            'services' => null,
            'pricingMessages' => [], // Store all parsed pricing messages
        ];

        $fare = $this->normalizeToArray($item['fare'] ?? []);

        // Collect all PEN entries to analyze together
        $penaltyEntries = [];

        foreach ($fare as $rule) {
            if (isset($rule['pricingMessage'])) {
                $qualifier = $rule['pricingMessage']['freeTextQualification']['textSubjectQualifier'] ?? null;
                $infoType = $rule['pricingMessage']['freeTextQualification']['informationType'] ?? null;
                $description = $rule['pricingMessage']['description'] ?? '';

                // Handle description as string or array
                if (is_array($description)) {
                    $description = implode(' ', $description);
                }

                $amount = $rule['monetaryInformation']['monetaryDetail']['amount'] ?? null;
                $currency = $rule['monetaryInformation']['monetaryDetail']['currency'] ?? 'LKR';

                // Map qualifier to category label
                $category = match ($qualifier) {
                    'PEN' => 'Penalty',
                    'LTD' => 'Ticketing',
                    'SUR' => 'Surcharge',
                    'ADV' => 'Advance Purchase',
                    'MIN' => 'Minimum Stay',
                    'MAX' => 'Maximum Stay',
                    default => 'Info',
                };

                $fareRules['pricingMessages'][] = [
                    'category' => $category,
                    'qualifier' => $qualifier,
                    'infoType' => $infoType,
                    'description' => $description,
                    'amount' => $amount,
                    'currency' => $currency,
                ];

                // Collect penalty entries for analysis
                if ($qualifier === 'PEN') {
                    $penaltyEntries[] = [
                        'description' => strtoupper($description),
                        'amount' => $amount,
                        'currency' => $currency,
                        'infoType' => $infoType,
                    ];
                }

                if ($qualifier === 'LTD') {
                    $fareRules['services'] = $description ?: 'Valid until booking date';
                }
            }
        }

        // Process penalty entries to determine change and cancel fees
        $this->parsePenaltyEntries($fareRules, $penaltyEntries);

        return $fareRules;
    }

    /**
     * Parse penalty entries from pricingMessages to determine change and cancel fees
     *
     * Strategy:
     * 1. If multiple PEN entries exist, try to classify each by description keywords
     * 2. If a description mentions change/reissue/rebook → changeFee
     * 3. If a description mentions cancel/refund/no-show → cancelFee
     * 4. If description is generic (e.g., "PENALTIES APPLIES") → assign to BOTH
     * 5. If only one PEN entry with amount exists → assign to BOTH
     */
    private function parsePenaltyEntries(array &$fareRules, array $penaltyEntries): void
    {
        if (empty($penaltyEntries)) {
            return;
        }

        $changeKeywords = ['CHANGE', 'REISSUE', 'REBOOK', 'REBOOKING', 'MODIFICATION', 'AMEND', 'EXCHANGE'];
        $cancelKeywords = ['CANCEL', 'REFUND', 'NO SHOW', 'NO-SHOW', 'NOSHOW', 'CANCELLATION', 'VOID'];
        $nonRefundKeywords = ['NON REFUNDABLE', 'NON-REFUNDABLE', 'NONREFUNDABLE', 'NO REFUND'];

        $hasSpecificChange = false;
        $hasSpecificCancel = false;

        foreach ($penaltyEntries as $entry) {
            $desc = $entry['description'];
            $amountStr = $entry['amount'] ? ($entry['amount'] . ' ' . $entry['currency']) : null;

            // Check for non-refundable indicator
            foreach ($nonRefundKeywords as $keyword) {
                if (str_contains($desc, $keyword)) {
                    $fareRules['cancelFee'] = 'Non-refundable';
                    $hasSpecificCancel = true;
                    break;
                }
            }

            // Check if description specifically mentions change
            $isChange = false;
            foreach ($changeKeywords as $keyword) {
                if (str_contains($desc, $keyword)) {
                    $isChange = true;
                    break;
                }
            }

            // Check if description specifically mentions cancel
            $isCancel = false;
            foreach ($cancelKeywords as $keyword) {
                if (str_contains($desc, $keyword)) {
                    $isCancel = true;
                    break;
                }
            }

            if ($isChange && $amountStr) {
                $fareRules['changeFee'] = $amountStr;
                $hasSpecificChange = true;
            }

            if ($isCancel && $amountStr && $fareRules['cancelFee'] !== 'Non-refundable') {
                $fareRules['cancelFee'] = $amountStr;
                $hasSpecificCancel = true;
            }
        }

        // If no specific classification was found, assign generic penalty to both
        if (!$hasSpecificChange || !$hasSpecificCancel) {
            foreach ($penaltyEntries as $entry) {
                if ($entry['amount']) {
                    $amountStr = $entry['amount'] . ' ' . $entry['currency'];

                    if (!$hasSpecificChange && !$fareRules['changeFee']) {
                        $fareRules['changeFee'] = $amountStr;
                    }
                    if (!$hasSpecificCancel && !$fareRules['cancelFee']) {
                        $fareRules['cancelFee'] = $amountStr;
                    }
                    break; // Use the first penalty amount found
                }
            }
        }
    }

    /**
     * Filter flights by allowed airlines for the current user
     */
    private function filterFlightsByAirlines(array $data): array
    {
        $user = auth()->user();
        $allowedAirlineCodes = $user->getAllowedAirlineCodes();

        $flightsNewFiltered = [];
        $airlinesFiltered = [];

        foreach ($data['flights'] as $flightItem) {
            $allSegmentsAllowed = true;
            $filteredSegments = [];

            foreach ($flightItem['flightInfo'] as $segment) {
                $marketingCarrier = strtoupper(trim($segment['airlineCode'] ?? ''));

                if (in_array($marketingCarrier, $allowedAirlineCodes)) {
                    $filteredSegments[] = $segment;
                    $airlinesFiltered[] = $marketingCarrier;
                } else {
                    $allSegmentsAllowed = false;
                    break;
                }
            }

            if ($allSegmentsAllowed && !empty($filteredSegments)) {
                $flightItem['flightInfo'] = $filteredSegments;
                $flightsNewFiltered[] = $flightItem;
            }
        }

        return [
            'flights' => $flightsNewFiltered,
            'airlines' => array_values(array_unique($airlinesFiltered)),
            'minFinalPrice' => $data['minFinalPrice'],
            'maxFinalPrice' => $data['maxFinalPrice']
        ];
    }

    /**
     * Render view when no flights are found
     */
    private function renderNoFlightsView(Request $request, array $requestData)
    {
        $message = empty($data['flights'])
            ? 'No flights found for the selected criteria.'
            : 'No flights available from enabled airlines for your business.';

        return Inertia::render('Bookings/SubAgentFlightBooking', [
            'success' => false,
            'flights' => [],
            'message' => $message,
            'flightDate' => isset($requestData['date'])
                ? Carbon::createFromFormat('dmy', $requestData['date'])->format('d-M-Y')
                : 'Unknown',
            'departure' => $request->from ?? 'Unknown',
            'arrival' => $request->to ?? 'Unknown',
        ]);
    }

    /**
     * Prepare final response data
     */
    private function prepareResponseData(array $filteredData, Request $request, array $requestData): array
    {
        $date = isset($requestData['date'])
            ? Carbon::createFromFormat('dmy', $requestData['date'])
            : null;

        // Initial decoupled search implies no prices yet
        $sortedFlights = collect($filteredData['flights'])->values()->all();

        return [
            'success' => true,
            'flights' => $sortedFlights,
            'flightDate' => $date ? $date->format('d-M-Y') : 'Unknown',
            'departure' => $request->from ?? 'Unknown',
            'arrival' => $request->to ?? 'Unknown',
            'airlines' => $filteredData['airlines'],
            'minTicketPrice' => $filteredData['minFinalPrice'],
            'maxTicketPrice' => $filteredData['maxFinalPrice'],
            'adults' => (int)($requestData['passengers']['ADT'] ?? 1),
            'children' => (int)($requestData['passengers']['CHD'] ?? 0),
            'infants' => (int)($requestData['passengers']['INF'] ?? 0),
        ];
    }

    function calculateDuration($departureTime, $arrivalTime)
    {
        // Ensure both times are 4 digits
        if (!$departureTime || !$arrivalTime || strlen($departureTime) !== 4 || strlen($arrivalTime) !== 4) {
            return null;
        }

        // Convert HHMM to DateTime objects (assuming same day)
        $depHours = substr($departureTime, 0, 2);
        $depMinutes = substr($departureTime, 2, 2);

        $arrHours = substr($arrivalTime, 0, 2);
        $arrMinutes = substr($arrivalTime, 2, 2);

        $dep = new \DateTime("$depHours:$depMinutes");
        $arr = new \DateTime("$arrHours:$arrMinutes");

        // Handle overnight flights (arrival next day)
        if ($arr < $dep) {
            $arr->modify('+1 day');
        }

        $interval = $dep->diff($arr);
        log::info($interval->format('%h H %i Min'));
        return $interval->format('%h H %i Min');
    }

    public function bookingConfirm()
    {

        return Inertia::render('Bookings/BookingConfirm');
        // return Inertia::render(
        //     'Bookings/BookingConfirm',
        //     [
        //         'destination' => $request->destinaion,
        //         'selectedFare' => $request['selectedFare'],
        //         'flightInfo' => $request['flightInfo']
        //     ]
        // );
    }

    public function createPNR(Request $request)
    {
        Log::info($request->all());
        $bookingsData = $request->input('bookings', []);
        $passengersData = $request->input('passengers', []);
        $fares_data = $request->input('fares');

        // Get authenticated user and their business
        $user = auth()->user();
        $businessId = $user->business_id ?? $user->business->id ?? null;

        $this->logFlightBooking('info', 'Create PNR request received', [
            'user_id' => $user->id,
            'business_id' => $businessId,
            'request' => $request->all(),
        ]);

        $pnrResults = [];

        if (!$businessId) {
            $this->logFlightBooking('error', 'Create PNR failed - no business associated', [
                'user_id' => $user->id,
            ]);
            return Inertia::render('Bookings/BookingConfirm', [
                'success' => false,
                'error' => 'No business associated with user',
                'pnrData' => null,
            ]);
        }

        // Get fare from request (sent from frontend - indicative price from MasterPricer)
        $fare = $request->input('ticketPrice', 0);
        $currency = $request->input('currency', 'LKR');

        // Prepare payload using helper method to match Api_testing.http structure
        $data = $this->prepareAmadeusPayload($bookingsData, $passengersData, (float) $fare, $currency);

        // Determine which service method to call
        $isMultiSegment = isset($data['segments']) && !empty($data['segments']);

        $this->logFlightBooking('info', 'Calling AmadeusService for PNR creation', [
            'user_id' => $user->id,
            'is_multi_segment' => $isMultiSegment,
            'original_bookings' => $bookingsData,
            'original_passengers' => $passengersData,
            'prepared_payload' => $data,
        ]);

        try {


            if ($isMultiSegment) {
                Log::info("You are in multi segment PNR creation");
                $PNRData = $this->amadeusService->createMultiSegmentPnr($data);
            } else {
                Log::info("You are in single segment PNR creation");
                $PNRData = $this->amadeusService->createPnr($data);
            }


            $this->logFlightBooking('info', 'AmadeusService PNR response received', [
                'user_id' => $user->id,
                'response' => $PNRData,
            ]);

            // Check for errors in response
            if (isset($PNRData['error']) && !empty($PNRData['error'])) {
                $this->logFlightBooking('error', 'PNR creation failed', [
                    'user_id' => $user->id,
                    'error' => $PNRData['error'],
                ]);

                return Inertia::render('Bookings/BookingConfirm', [
                    'success' => false,
                    'pnrData' => null,
                    'error' => $PNRData['error'],
                ]);
            }

            if ($PNRData) {

                // Extract PNR locator
                $pnrLocator = $PNRData['soapenvBody']['PNR_Reply']['pnrHeader']['reservationInfo']['reservation']['controlNumber'] ?? null;
                $pnrGeneratedManually = false;

                if (!$pnrLocator) {
                    // Try to extract Amadeus error message
                    $errorMessage = $PNRData['error'] ?? null;

                    if (!$errorMessage && isset($PNRData['soapenvBody']['PNR_Reply']['generalErrorInfo'])) {
                        $errorInfo = $PNRData['soapenvBody']['PNR_Reply']['generalErrorInfo'];
                        // Handle single vs multiple errors
                        $errorDetail = $errorInfo['errorCondition'] ?? $errorInfo[0]['errorCondition'] ?? null;
                        if ($errorDetail) {
                            $errorMessage = $errorDetail['description']['freeText'] ?? 'Amadeus business error';
                        }
                    }

                    $errorMessage = $errorMessage ?: 'Failed to generate PNR. Amadeus response missing locator.';

                    $this->logFlightBooking('error', 'PNR generation failed', [
                        'user_id' => $user->id,
                        'error' => $errorMessage,
                        'amadeus_response' => $PNRData,
                    ]);

                    return Inertia::render('Bookings/BookingConfirm', [
                        'success' => false,
                        'pnrData' => null,
                        'error' => $errorMessage,
                    ]);
                }

                // Extract flight data
                $originDestinationDetails = $PNRData['soapenvBody']['PNR_Reply']['originDestinationDetails'] ?? [];
                $itineraryList = $originDestinationDetails['itineraryInfo'] ?? [];

                // Handle single itinerary item vs array of items
                if (isset($itineraryList['travelProduct'])) {
                    $itineraryList = [$itineraryList];
                }

                if (empty($itineraryList)) {
                    $this->logFlightBooking('error', 'No itinerary info found in PNR reply', ['pnr' => $pnrLocator]);
                    return Inertia::render('Bookings/BookingConfirm', [
                        'success' => false,
                        'pnrData' => null,
                        'error' => 'No itinerary information found in the booking response.',
                    ]);
                }

                if (!$isMultiSegment) {
                    // Single segment
                    $segment = $itineraryList[0];
                    $flightDta = [
                        'depDate' => $segment['travelProduct']['product']['depDate'] ?? null,
                        'depTime' => $segment['travelProduct']['product']['depTime'] ?? null,
                        'arrDate' => $segment['travelProduct']['product']['arrDate'] ?? null,
                        'arrTime' => $segment['travelProduct']['product']['arrTime'] ?? null,
                        'departure' => $segment['travelProduct']['boardpointDetail']['cityCode'] ?? null,
                        'destination' => $segment['travelProduct']['offpointDetail']['cityCode'] ?? null,
                        'flightCode' => $segment['travelProduct']['companyDetail']['identification'] ?? null,
                        'flightNumber' => $segment['travelProduct']['productDetails']['identification'] ?? null
                    ];
                } else {
                    // Multi-segment - take first for major info, or handle as needed
                    $firstSegment = $itineraryList[0];
                    $flightDta = [
                        'depDate' => $firstSegment['travelProduct']['product']['depDate'] ?? null,
                        'depTime' => $firstSegment['travelProduct']['product']['depTime'] ?? null,
                        'arrDate' => $firstSegment['travelProduct']['product']['arrDate'] ?? null,
                        'arrTime' => $firstSegment['travelProduct']['product']['arrTime'] ?? null,
                        'departure' => $firstSegment['travelProduct']['boardpointDetail']['cityCode'] ?? null,
                        'destination' => $firstSegment['travelProduct']['offpointDetail']['cityCode'] ?? null,
                        'flightCode' => $firstSegment['travelProduct']['companyDetail']['identification'] ?? null,
                        'flightNumber' => $firstSegment['travelProduct']['productDetails']['identification'] ?? null,
                    ];
                }

                // Extract passenger info
                $travellerInfo = $PNRData['soapenvBody']['PNR_Reply']['travellerInfo'] ?? [];
                $travellerList = (isset($travellerInfo['passengerData']) || isset($travellerInfo['elementManagementPassenger']))
                    ? [$travellerInfo]
                    : (isset($travellerInfo[0]) ? $travellerInfo : []);

                $passengers = [];
                foreach ($travellerList as $traveller) {
                    $paxData = $traveller['passengerData']['travellerInformation'] ?? [];
                    // Handle single passenger vs multiple (though usually travellerInfo is per passenger)
                    $paxInfo = $paxData['passenger'] ?? (isset($paxData[0]['passenger']) ? $paxData[0]['passenger'] : null);
                    $travellerMain = $paxData['traveller'] ?? (isset($paxData[0]['traveller']) ? $paxData[0]['traveller'] : null);

                    $firstName = $paxInfo['firstName'] ?? $travellerMain['givenName'] ?? null;
                    $surname = $travellerMain['surname'] ?? null;

                    if ($firstName || $surname) {
                        $passengers[] = [
                            'firstName' => $firstName,
                            'surname' => $surname,
                        ];
                    }
                }

                $primaryPassenger = $passengers[0] ?? [
                    'firstName' => null,
                    'surname' => null,
                ];

                // Extract contact info
                $contactData = $PNRData['soapenvBody']['PNR_Reply']['dataElementsMaster']['dataElementsIndiv'] ?? [];
                $contactList = (isset($contactData['elementManagementData']) || isset($contactData['otherDataFreetext']))
                    ? [$contactData]
                    : (isset($contactData[0]) ? $contactData : []);
                $email = $phone = null;

                foreach ($contactList as $element) {
                    $text = $element['otherDataFreetext']['longFreetext'] ?? null;
                    $freetextDetail = $element['otherDataFreetext']['freetextDetail'] ?? null;
                    $type = $freetextDetail['type'] ?? null;

                    if ($text) {
                        if ($type === 'P02' || str_contains($text, '@')) {
                            $email = $text;
                        } elseif ($type === '5' || str_starts_with($text, '+') || preg_match('/^\d{5,}$/', $text)) {
                            $phone = $text;
                        }
                    }
                }

                $contact = [
                    'email' => $email,
                    'phone' => $phone,
                ];

                $optionCode = $PNRData['soapenvBody']['PNR_Reply']['originDestinationDetails']['itineraryInfo']['selectionDetails']['selection']['option'] ?? '11';

                // Get airline from database
                $airline = AirLine::where('code', $flightDta['flightCode'])->first();

                // Prepare departure and arrival dates
                $departureAt = null;
                $arrivalAt = null;

                if ($flightDta['depDate'] && $flightDta['depTime']) {
                    $departureAt = \Carbon\Carbon::createFromFormat(
                        'dmy Hi',
                        $flightDta['depDate'] . ' ' . $flightDta['depTime']
                    );
                }

                if ($flightDta['arrDate'] && $flightDta['arrTime']) {
                    $arrivalAt = \Carbon\Carbon::createFromFormat(
                        'dmy Hi',
                        $flightDta['arrDate'] . ' ' . $flightDta['arrTime']
                    );
                }

                // Extract confirmed fare from Fare_PricePNRWithBookingClass response
                $confirmedFare = $fare; // Default to frontend price
                $confirmedPricing = $PNRData['confirmedPricing'] ?? null;
                if ($confirmedPricing) {
                    // Try to extract total fare from confirmed pricing response
                    $pricingReply = $confirmedPricing['soapenvBody']['Fare_PricePNRWithBookingClassReply'] ?? [];
                    $fareList = $pricingReply['fareList'] ?? [];
                    // Normalize to array
                    if (isset($fareList['fareDataInformation'])) {
                        $fareList = [$fareList];
                    }
                    $totalConfirmedFare = 0;
                    foreach ($fareList as $fareItem) {
                        $fareDataInfo = $fareItem['fareDataInformation']['fareDataSupInformation'] ?? [];
                        if (!isset($fareDataInfo[0])) {
                            $fareDataInfo = [$fareDataInfo];
                        }
                        foreach ($fareDataInfo as $supInfo) {
                            $fareDataQualifier = $supInfo['fareDataQualifier'] ?? '';
                            if ($fareDataQualifier === '712') { // 712 = Total fare
                                $totalConfirmedFare = (float) ($supInfo['fareAmount'] ?? 0);
                                $currency = $supInfo['fareCurrency'] ?? $currency;
                                break 2;
                            }
                        }
                    }
                    if ($totalConfirmedFare > 0) {
                        $confirmedFare = $totalConfirmedFare;
                        $this->logFlightBooking('info', 'Confirmed fare from Fare_PricePNRWithBookingClass', [
                            'original_fare' => $fare,
                            'confirmed_fare' => $confirmedFare,
                            'currency' => $currency,
                        ]);
                    }
                }

                // Save to database using confirmed fare
                $booking = Booking::create([
                    'business_id' => $businessId,
                    'user_id' => $user->id,
                    'pnr' => $pnrLocator,
                    'module' => 'Flight',
                    'flight_code' => $flightDta['flightCode'],
                    'flight_number' => $flightDta['flightNumber'],
                    'airline_code' => $flightDta['flightCode'],
                    'airline_id' => $airline->id ?? null,
                    'departure_airport' => $flightDta['departure'] ?? ($isMultiSegment ? ($data['segments'][0]['origin'] ?? null) : ($data['origin'] ?? null)),
                    'arrival_airport' => $flightDta['destination'] ?? ($isMultiSegment ? ($data['segments'][count($data['segments']) - 1]['destination'] ?? null) : ($data['destination'] ?? null)),
                    'departure_at' => $departureAt,
                    'arrival_at' => $arrivalAt,
                    // Primary contact info (stored for reference - full passenger details in passengers table)
                    'primary_passenger_name' => trim(($primaryPassenger['surname'] ?? '') . ' ' . ($primaryPassenger['firstName'] ?? '')),
                    'primary_email' => $contact['email'],
                    'primary_phone' => $contact['phone'],
                    'booking_status' => 'pending',
                    'payment_status' => 'unpaid',
                    'cost' => $confirmedFare,
                    'total_amount' => $confirmedFare,
                    'currency' => $currency,
                    'option_code' => $optionCode,
                    'manually_generated' => $pnrGeneratedManually,
                    // Fare details
                    'fare_type' => $fares_data['type'] ?? null,
                    'fare_price' => $fares_data['price'] ?? null,
                    'fare_rules' => array_merge(
                        is_array($fares_data['rules'] ?? null) ? $fares_data['rules'] : [],
                        ['parsedRules' => $fares_data['parsedRules'] ?? null]
                    ),
                    'baggage_details' => isset($fares_data['baggage']) ? $fares_data['baggage'] : null,
                    'price_breakdown' => $fares_data['breakdown'] ?? null,
                ]);

                // Store passengers from the request and link to booking
                $passengers_data = $request->input('passengers', []);
                foreach ($passengers_data as $passengerData) {
                    $passportNo = $passengerData['passportNumber'] ?? $passengerData['passport_number'] ?? null;
                    $genderMap = [
                        'M' => 'MALE',
                        'F' => 'FEMALE',
                        'O' => 'OTHER',
                    ];
                    $gender = strtoupper($passengerData['gender']);

                    if (!empty($passportNo)) {
                        // Create or find passenger by passport number and business
                        $passengerRecord = Passenger::updateOrCreate(
                            [
                                'business_id' => $businessId,
                                'passport_number' => $passportNo,
                            ],
                            [
                                'nationality' => $passengerData['nationality'] ?? '',
                                'title' => $passengerData['title'] ?? '',
                                'first_name' => $passengerData['firstName'] ?? $passengerData['first_name'] ?? '',
                                'last_name' => $passengerData['surname'] ?? $passengerData['last_name'] ?? '',
                                'date_of_birth' => $this->parseDate($passengerData['dateOfBirth'] ?? $passengerData['dob'] ?? $passengerData['date_of_birth'] ?? null),
                                'gender' => $genderMap[$gender] ?? 'M',
                                'passport_expiry' => $this->parseDate($passengerData['passportExpiryDate'] ?? $passengerData['passportExpiry'] ?? $passengerData['passport_expiry'] ?? null),
                                'email' => $passengerData['email'] ?? null,
                                'phone' => $passengerData['mobileNumber'] ?? $passengerData['phone'] ?? null,
                                'country_code' => $passengerData['countryCode'] ?? $passengerData['country_code'] ?? '+94',
                            ]
                        );
                    } else {
                        // Create a new passenger record if no passport number is provided
                        $passengerRecord = Passenger::create([
                            'business_id' => $businessId,
                            'passport_number' => null,
                            'nationality' => $passengerData['nationality'] ?? '',
                            'title' => $passengerData['title'] ?? '',
                            'first_name' => $passengerData['firstName'] ?? $passengerData['first_name'] ?? '',
                            'last_name' => $passengerData['surname'] ?? $passengerData['last_name'] ?? '',
                            'date_of_birth' => $this->parseDate($passengerData['dateOfBirth'] ?? $passengerData['dob'] ?? $passengerData['date_of_birth'] ?? null),
                            'gender' => $genderMap[$gender] ?? 'M',
                            'passport_expiry' => $this->parseDate($passengerData['passportExpiryDate'] ?? $passengerData['passportExpiry'] ?? $passengerData['passport_expiry'] ?? null),
                            'email' => $passengerData['email'] ?? null,
                            'phone' => $passengerData['mobileNumber'] ?? $passengerData['phone'] ?? null,
                            'country_code' => $passengerData['countryCode'] ?? $passengerData['country_code'] ?? '+94',
                        ]);
                    }

                    // Link passenger to booking via pivot table
                    $passengerType = strtoupper($passengerData['type'] ?? $passengerData['passengerType'] ?? $passengerData['passenger_type'] ?? 'ADULT');
                    $passengerTypeMap = [
                        'ADT' => 'ADULT',
                        'CNN' => 'CHILD',
                        'INF' => 'INFANT',
                        'ins' => 'INFANT',
                    ];
                    Log::info($passengerType);
                    $booking->passengers()->attach($passengerRecord->id, [
                        'passenger_type' => $passengerType,
                        'seat_number' => null,
                    ]);
                }

                $this->logFlightBooking('info', 'Passengers stored successfully', [
                    'booking_id' => $booking->id,
                    'passenger_count' => count($passengers_data),
                ]);
                $pnrResults = [
                    'pnr' => $pnrLocator,
                    'flightDta' => $flightDta,
                    'passenger' => $primaryPassenger,
                    'passengers' => $passengers,
                    'contact' => $contact,
                    'optionCode' => $optionCode,
                    'manuallySet' => $pnrGeneratedManually,
                    'booking_id' => $booking->id,
                    'confirmedFare' => $confirmedFare,
                    'originalFare' => $fare,
                    'currency' => $currency,
                ];

                $this->logFlightBooking('info', 'PNR created successfully', [
                    'user_id' => $user->id,
                    'pnr' => $pnrLocator,
                    'booking_id' => $booking->id,
                    'manually_generated' => $pnrGeneratedManually,
                ]);

                return Inertia::render('Bookings/BookingConfirm', [
                    'success' => true,
                    'pnrData' => $pnrResults,
                    'booking_id' => $booking->id,
                ]);
            }
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'PNR creation exception', [
                'user_id' => $user->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Inertia::render('Bookings/BookingConfirm', [
                'success' => false,
                'pnrData' => null,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Prepare payload for AmadeusService based on Api_testing.http specifications.
     * Transforms frontend booking data into the correct structure expected by AmadeusService.
     *
     * @param array $bookings The booking data from frontend
     * @param array $passengers The passengers array from frontend
     * @param float $ticketPrice The ticket price
     * @param string $currency The currency code
     * @return array The prepared payload for AmadeusService
     */
    private function prepareAmadeusPayload(array $bookings, array $passengers, float $ticketPrice = 0, string $currency = 'LKR'): array
    {
        $prepared = [];

        // Check if this is a multi-segment booking
        $isMultiSegment = isset($bookings['segments']) && !empty($bookings['segments']);

        if ($isMultiSegment) {
            // Multi-segment: Format segments array for createMultiSegmentPnr
            $prepared['segments'] = [];

            foreach ($bookings['segments'] as $index => $segment) {

                Log::info("Processing segment {$index}", [
                    'segment_data' => $segment
                ]);

                $prepared['segments'][] = [
                    'origin' => $segment['origin'] ?? null,
                    'destination' => $segment['destination'] ?? null,
                    'departureDate' => $segment['departureDate'] ?? null,
                    'departureTime' => $segment['departureTime'] ?? null,
                    'arrivalDate' => $segment['arrivalDate'] ?? null,
                    'arrivalTime' => $segment['arrivalTime'] ?? null,
                    'marketingCompany' => $segment['marketingCompany'] ?? null,
                    'operatingCompany' => $segment['operatingCompany'] ?? $segment['marketingCompany'] ?? null,
                    'flightNumber' => $segment['flightNumber'] ?? null,
                    'bookingClass' => $segment['bookingClass'] ?? 'Y',
                ];
            }

            Log::info("Prepared segments for PNR", ['prepared_segments' => $prepared['segments']]);
            Log::info("bookings bookings bookings", [$bookings]);


            $prepared['flightIndicator'] = $bookings['flightIndicator'] ?? 'ET';

            $prepared['passengerSurname'] = strtoupper(($bookings['passengerSurname'] ?? $bookings['lastName'] ?? ''));
            // $prepared['passengerSurname'] = $bookings['title'] . " " . $bookings['passengerSurname'] ?? null;
            $prepared['passengerFirstName'] = $bookings['passengerFirstName']. " " .$bookings['title'] ?? null;
            $prepared['passengerType'] = $bookings['passengerType'] ?? 'ADT';
            $prepared['email'] = $bookings['email'] ?? null;
            $prepared['phone'] = $bookings['phone'] ?? null;
            $prepared['ticketDate'] = $bookings['ticketDate'] ?? null;
            $prepared['passportNumber'] = $bookings['passportNumber'] ?? null;
            $prepared['passportNationality'] = $bookings['passportNationality'] ?? null;
            $prepared['passportExpiry'] = $bookings['passportExpiry'] ?? null;
            $prepared['dateOfBirth'] = $bookings['dateOfBirth'] ?? null;
            $prepared['gender'] = $bookings['gender'] ?? null;

            // $prepared['passengers'] = [
            //     [
            //         'surname' => $bookings['passengerSurname'] ?? null,
            //         'firstName' => $bookings['passengerFirstName'] ?? null,
            //         'type' => ($bookings['passengerType'] ?? 'ADT') === 'ADT' ? 'Adult' : $bookings['passengerType'],
            //         'email' => $bookings['email'] ?? null,
            //         'phone' => $bookings['phone'] ?? null,
            //         'passportNumber' => $bookings['passportNumber'] ?? null,
            //         'passportNationality' => $bookings['passportNationality'] ?? null,
            //         'passportExpiry' => $bookings['passportExpiry'] ?? null,
            //         'dateOfBirth' => $bookings['dateOfBirth'] ?? null,
            //         'gender' => ($bookings['gender'] ?? 'M') === 'M' ? 'Male' : 'Female',
            //     ]
            // ];

        } else {
            // Single segment: Flat structure for createPnr
            $prepared['origin'] = $bookings['origin'] ?? null;
            $prepared['destination'] = $bookings['destination'] ?? null;
            $prepared['departureDate'] = $bookings['departureDate'] ?? null;
            $prepared['departureTime'] = $bookings['departureTime'] ?? null;
            $prepared['arrivalDate'] = $bookings['arrivalDate'] ?? null;
            $prepared['arrivalTime'] = $bookings['arrivalTime'] ?? null;
            $prepared['marketingCompany'] = $bookings['marketingCompany'] ?? null;
            $prepared['operatingCompany'] = $bookings['operatingCompany'] ?? $bookings['marketingCompany'] ?? null;
            $prepared['flightNumber'] = $bookings['flightNumber'] ?? null;
            $prepared['bookingClass'] = $bookings['bookingClass'] ?? 'Y';
            $prepared['flightIndicator'] = $bookings['flightIndicator'] ?? 'ET';
        }

        // Transform passengers array to match Amadeus format
        $prepared['passengers'] = [];
        foreach ($passengers as $passenger) {
            $prepared['passengers'][] = [
                'surname' => strtoupper(($passenger['surname'] ?? $passenger['lastName'] ?? '')),
                'firstName' => strtoupper($passenger['firstName']. " " .$passenger['title'] ?? ''),
                'type' => $passenger['type'] ?? 'Adult',
                'email' => $passenger['email'] ?? null,
                'phone' => $this->formatPhoneNumber($passenger),
                'dateOfBirth' => $this->formatDateField($passenger['dateOfBirth'] ?? null, 'birthDate'),
                'passportNumber' => $this->formatPassportNumber($passenger['passportNumber'] ?? null),
                'passportNationality' => $passenger['nationality'] ?? null,
                'passportExpiry' => $this->formatDateField($passenger['passportExpiryDate'] ?? null, 'passportExpiry'),
                'gender' => $passenger['gender'] ?? 'M',
            ];
        }


        // Primary passenger info (for backward compatibility with single-passenger flow)
        $primaryPassenger = $passengers[0];
        $prepared['passengerSurname'] = strtoupper($primaryPassenger['surname'] ?? $primaryPassenger['lastName'] ?? '');
        $prepared['passengerFirstName'] = strtoupper($primaryPassenger['firstName']. " " .$primaryPassenger['title'] ?? '');
        $prepared['passportNumber'] = $this->formatPassportNumber($primaryPassenger['passportNumber'] ?? null);
        $prepared['passportNationality'] = $primaryPassenger['nationality'] ?? '';
        $prepared['passportExpiry'] = $this->formatDateField($primaryPassenger['passportExpiryDate'] ?? null, 'passportExpiry');
        $prepared['passengerType'] = $this->mapPassengerType($primaryPassenger['type'] ?? 'ADT');
        $prepared['email'] = $primaryPassenger['email'] ?? null;
        $prepared['phone'] = $this->formatPhoneNumber($primaryPassenger);
        $prepared['dateOfBirth'] = $this->formatDateField($primaryPassenger['dateOfBirth'] ?? null, 'birthDate');
        $prepared['gender'] = $primaryPassenger['gender'] ?? 'M';

        // Additional booking data
        $prepared['ticketDate'] = Carbon::now('Asia/Colombo')->format('dmy');
        // $prepared['reference'] = $bookings['reference'] ?? '';
        // $prepared['cost'] = $ticketPrice;
        // $prepared['currency'] = $currency;

        return $prepared;
    }

    /**
     * Map frontend passenger type to Amadeus passenger type code.
     *
     * @param string $type The frontend passenger type
     * @return string The Amadeus passenger type code
     */
    private function mapPassengerType(string $type): string
    {
        $typeMap = [
            'adult' => 'ADT',
            'child' => 'CNN',
            'infant' => 'INF',
            'infant_with_seat' => 'INS',
            'adt' => 'ADT',
            'cnn' => 'CNN',
            'inf' => 'INF',
            'ins' => 'INS',
        ];

        return $typeMap[strtolower($type)] ?? 'ADT';
    }

    /**
     * Format phone number from passenger data.
     *
     * @param array $passenger
     * @return string
     */
    private function formatPhoneNumber(array $passenger): string
    {
        $countryCode = $passenger['countryCode'] ?? '';
        $phone = $passenger['mobileNumber'] ?? $passenger['phone'] ?? '';

        if (empty($phone)) {
            return '+94000000000'; // Default fallback
        }

        // If phone already has country code, return as-is
        if (str_starts_with($phone, '+')) {
            return $phone;
        }

        return $countryCode . $phone;
    }

    /**
     * Format date field from passenger data to DDMMYY format with validation.
     *
     * @param string|null $date
     * @param string $fieldType 'birthDate', 'passportExpiry', or 'general'
     * @return string
     */
    private function formatDateField(?string $date, string $fieldType = 'general'): string
    {
        if (empty($date)) {
            return '';
        }

        try {
            $parsed = Carbon::parse($date)->setTimezone('Asia/Colombo');

            // Validate date based on field type
            if ($fieldType === 'birthDate') {
                // Birth date must be in the past (at least 1 year old)
                if ($parsed->isFuture() || $parsed->greaterThan(Carbon::now()->subYear())) {
                    Log::warning("Invalid birth date (future or too recent)", [
                        'date' => $date,
                        'parsed' => $parsed->toDateString()
                    ]);
                    return ''; // Return empty for invalid birth dates
                }

                // For dates that might be misinterpreted (year >= 2000 but should be 19xx)
                // If birth year makes person younger than 1 year, adjust to previous century
                if ($parsed->year >= 2000 && $parsed->greaterThan(Carbon::now()->subYear())) {
                    $parsed = $parsed->subYears(100);
                    Log::info("Adjusted birth year to previous century", [
                        'original' => $date,
                        'adjusted' => $parsed->toDateString()
                    ]);
                }
            }

            if ($fieldType === 'passportExpiry') {
                // Passport expiry must be in the future
                if ($parsed->isPast()) {
                    Log::warning("Expired passport", [
                        'expiry_date' => $date,
                        'parsed' => $parsed->toDateString()
                    ]);
                    // Allow expired passports but log warning
                    // Some systems might accept recently expired passports
                }
            }

            return $parsed->format('dmy');
        } catch (\Exception $e) {
            Log::error("Date formatting failed", [
                'date' => $date,
                'field_type' => $fieldType,
                'error' => $e->getMessage()
            ]);
            return '';
        }
    }

    /**
     * Format and validate passport number.
     *
     * @param string|null $passport
     * @return string
     */
    private function formatPassportNumber(?string $passport): string
    {
        if (empty($passport)) {
            return '';
        }

        // Remove spaces and special characters, keep only alphanumeric
        $cleaned = preg_replace('/[^A-Z0-9]/i', '', strtoupper($passport));

        // Passport should be 6-9 characters for most countries
        if (strlen($cleaned) < 6) {
            Log::warning("Passport number too short, padding", [
                'original' => $passport,
                'cleaned' => $cleaned,
                'length' => strlen($cleaned)
            ]);
            // Pad with zeros if needed (for testing purposes)
            $cleaned = str_pad($cleaned, 7, '0', STR_PAD_RIGHT);
        }

        // Limit to max 9 characters
        return substr($cleaned, 0, 9);
    }

    // public function createPNR(Request $request)
    // {
    //     Log::info($request->all());
    //     $data = $request->input('bookings');
    //     $fares_data = $request->input('fares');

    //     // Get authenticated user and their business
    //     $user = auth()->user();
    //     $businessId = $user->business_id ?? $user->business->id ?? null;

    //     $this->logFlightBooking('info', 'Create PNR request received', [
    //         'user_id' => $user->id,
    //         'business_id' => $businessId,
    //         'request' => $request->all(),
    //     ]);

    //     $pnrResults = [];

    //     if (!$businessId) {
    //         $this->logFlightBooking('error', 'Create PNR failed - no business associated', [
    //             'user_id' => $user->id,
    //         ]);
    //         return Inertia::render('Bookings/BookingConfirm', [
    //             'success' => false,
    //             'error' => 'No business associated with user',
    //             'pnrData' => null,
    //         ]);
    //     }

    //     // Get fare from request (send from frontend)
    //     $fare = $request->input('ticketPrice', 0);
    //     $currency = $request->input('currency', 'LKR');

    //     // Determine which service method to call
    //     $isMultiSegment = isset($data['segments']) && !empty($data['segments']);

    //     $this->logFlightBooking('info', 'Calling AmadeusService for PNR creation', [
    //         'user_id' => $user->id,
    //         'is_multi_segment' => $isMultiSegment,
    //         'request_data' => $data,
    //     ]);

    //     try {
    //         // Call AmadeusService directly instead of HTTP API
    //         if ($isMultiSegment) {
    //             $PNRData = $this->amadeusService->createMultiSegmentPnr($data);
    //         } else {
    //             $PNRData = $this->amadeusService->createPnr($data);
    //         }

    //         $this->logFlightBooking('info', 'AmadeusService PNR response received', [
    //             'user_id' => $user->id,
    //             'response' => $PNRData,
    //         ]);

    //         // Check for errors in response
    //         if (isset($PNRData['error'])) {
    //             $this->logFlightBooking('error', 'PNR creation failed', [
    //                 'user_id' => $user->id,
    //                 'error' => $PNRData['error'],
    //             ]);

    //             return Inertia::render('Bookings/BookingConfirm', [
    //                 'success' => false,
    //                 'pnrData' => null,
    //                 'error' => $PNRData['error'],
    //             ]);
    //         }

    //         if ($PNRData) {

    //             // Extract PNR locator
    //             $pnrLocator = $PNRData['soapenvBody']['PNR_Reply']['pnrHeader']['reservationInfo']['reservation']['controlNumber'] ?? null;
    //             $pnrGeneratedManually = false;

    //             if (!$pnrLocator) {
    //                 $this->logFlightBooking('error', 'PNR generation failed', [
    //                     'user_id' => $user->id,
    //                     'error' => $PNRData['error'] ?? 'No PNR locator found',
    //                 ]);

    //                 return Inertia::render('Bookings/BookingConfirm', [
    //                     'success' => false,
    //                     'pnrData' => null,
    //                     'error' => 'PNR generation failed',
    //                 ]);
    //             }

    //             // Extract flight data
    //             $originDestinationDetails = $PNRData['soapenvBody']['PNR_Reply']['originDestinationDetails'] ?? [];

    //             if (!isset($data['segments'])) {
    //                 // Single segment
    //                 $flightDta = [
    //                     'depDate' => $originDestinationDetails['itineraryInfo']['travelProduct']['product']['depDate'] ?? null,
    //                     'depTime' => $originDestinationDetails['itineraryInfo']['travelProduct']['product']['depTime'] ?? null,
    //                     'arrDate' => $originDestinationDetails['itineraryInfo']['travelProduct']['product']['arrDate'] ?? null,
    //                     'arrTime' => $originDestinationDetails['itineraryInfo']['travelProduct']['product']['arrTime'] ?? null,
    //                     'departure' => $originDestinationDetails['itineraryInfo']['travelProduct']['boardpointDetail']['cityCode'] ?? null,
    //                     'destination' => $originDestinationDetails['itineraryInfo']['travelProduct']['offpointDetail']['cityCode'] ?? null,
    //                     'flightCode' => $originDestinationDetails['itineraryInfo']['travelProduct']['companyDetail']['identification'] ?? null,
    //                     'flightNumber' => $originDestinationDetails['itineraryInfo']['travelProduct']['productDetails']['identification'] ?? null
    //                 ];
    //             } else {
    //                 // Multi-segment
    //                 $firstSegment = $originDestinationDetails['itineraryInfo'][0] ?? null;
    //                 $flightDta = [
    //                     'depDate' => $firstSegment['travelProduct']['product']['depDate'] ?? null,
    //                     'depTime' => $firstSegment['travelProduct']['product']['depTime'] ?? null,
    //                     'arrDate' => $firstSegment['travelProduct']['product']['arrDate'] ?? null,
    //                     'arrTime' => $firstSegment['travelProduct']['product']['arrTime'] ?? null,
    //                     'departure' => $firstSegment['travelProduct']['boardpointDetail']['cityCode'] ?? null,
    //                     'destination' => $firstSegment['travelProduct']['offpointDetail']['cityCode'] ?? null,
    //                     'flightCode' => $firstSegment['travelProduct']['companyDetail']['identification'] ?? null,
    //                     'flightNumber' => $firstSegment['travelProduct']['productDetails']['identification'] ?? null,
    //                 ];
    //             }

    //             // Extract ALL passengers from PNR response
    //             $passengersFromPNR = $this->extractPassengersFromPNR($PNRData);

    //             $this->logFlightBooking('info', 'Extracted passengers from PNR', [
    //                 'passenger_count' => count($passengersFromPNR),
    //                 'passengers' => $passengersFromPNR,
    //             ]);

    //             // Get primary passenger (first passenger)
    //             $primaryPassenger = $passengersFromPNR[0] ?? null;

    //             // Extract contact info from data elements
    //             $contactInfo = $this->extractContactInfo($PNRData);

    //             $contact = [
    //                 'email' => $contactInfo['email'],
    //                 'phone' => $contactInfo['phone'],
    //             ];

    //             $optionCode = $PNRData['soapenvBody']['PNR_Reply']['originDestinationDetails']['itineraryInfo']['selectionDetails']['selection']['option'] ?? '11';

    //             // Get airline from database
    //             $airline = AirLine::where('code', $flightDta['flightCode'])->first();

    //             // Prepare departure and arrival dates
    //             $departureAt = null;
    //             $arrivalAt = null;

    //             if ($flightDta['depDate'] && $flightDta['depTime']) {
    //                 $departureAt = \Carbon\Carbon::createFromFormat(
    //                     'dmy Hi',
    //                     $flightDta['depDate'] . ' ' . $flightDta['depTime']
    //                 );
    //             }

    //             if ($flightDta['arrDate'] && $flightDta['arrTime']) {
    //                 $arrivalAt = \Carbon\Carbon::createFromFormat(
    //                     'dmy Hi',
    //                     $flightDta['arrDate'] . ' ' . $flightDta['arrTime']
    //                 );
    //             }

    //             // Save to database
    //             $booking = Booking::create([
    //                 'business_id' => $businessId,
    //                 'user_id' => $user->id,
    //                 'pnr' => $pnrLocator,
    //                 'module' => 'Flight',
    //                 'flight_code' => $flightDta['flightCode'],
    //                 'flight_number' => $flightDta['flightNumber'],
    //                 'airline_code' => $flightDta['flightCode'],
    //                 'airline_id' => $airline->id ?? null,
    //                 'departure_airport' => $flightDta['departure'] ?? ($isMultiSegment ? ($data['segments'][0]['origin'] ?? null) : ($data['origin'] ?? null)),
    //                 'arrival_airport' => $flightDta['destination'] ?? ($isMultiSegment ? ($data['segments'][count($data['segments']) - 1]['destination'] ?? null) : ($data['destination'] ?? null)),
    //                 'departure_at' => $departureAt,
    //                 'arrival_at' => $arrivalAt,
    //                 // Primary contact info
    //                 'primary_passenger_name' => $primaryPassenger ? trim(($primaryPassenger['surname'] ?? '') . ' ' . ($primaryPassenger['firstName'] ?? '')) : null,
    //                 'primary_email' => $contact['email'],
    //                 'primary_phone' => $contact['phone'],
    //                 'booking_status' => 'pending',
    //                 'payment_status' => 'unpaid',
    //                 'cost' => $fare,
    //                 'total_amount' => $fare,




    public function sendOtp(Request $request)
    {
        $request->validate([
            'pnrNumber' => 'required|string',
            'amount' => 'required|string',
        ]);

        $user = auth()->user();
        $pnr = $request->pnrNumber;
        $amount = $request->amount;

        // Ensure booking exists and belongs to the user/business
        $booking = Booking::where('pnr', $pnr)
            ->where('business_id', $user->business_id)
            ->first();

        if (!$booking) {
            return response()->json(['success' => false, 'message' => 'Booking not found.'], 404);
        }

        // Generate 6-digit OTP
        $otp = sprintf("%06d", mt_rand(1, 999999));

        // Cache OTP for 10 minutes (TTL is in seconds for Cache::put in Laravel 5.8+, minutes in older, we use now()->addMinutes(10))
        $cacheKey = 'ticket_otp_' . $user->id . '_' . $pnr;
        Cache::put($cacheKey, $otp, now()->addMinutes(10));

        // Send Email
        try {
            Mail::to($user->email)->send(new TicketOTP($otp, $pnr, $amount));
            $this->logFlightBooking('info', 'OTP sent successfully', [
                'user_id' => $user->id,
                'pnr' => $pnr,
                'email' => $user->email,
                'amount' => $amount
            ]);
            // Mask email for frontend display
            $parts = explode('@', $user->email);
            $maskedEmail = $user->email;
            if (count($parts) == 2) {
                $localPart = $parts[0];
                $domainPart = $parts[1];
                $maskedLocal = substr($localPart, 0, 3) . str_repeat('*', max(strlen($localPart) - 3, 0));
                $maskedEmail = $maskedLocal . '@' . $domainPart;
            }

            return response()->json([
                'success' => true,
                'message' => 'OTP sent successfully to your email.',
                'email' => $maskedEmail,
                'amount' => $amount
            ]);
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'Failed to send OTP email', [
                'user_id' => $user->id,
                'error' => $e->getMessage()
            ]);
            return response()->json(['success' => false, 'message' => 'Failed to send OTP email. Please check SMTP configuration.'], 500);
        }
    }

    public function getTicket(Request $request)
    {
        $userId = auth()->id();
        $pnr = $request->pnrNumber;

        // Validate OTP
        $request->validate([
            'pnrNumber' => 'required|string',
            'otp' => 'required|string',
        ]);

        $cacheKey = 'ticket_otp_' . $userId . '_' . $pnr;
        $cachedOtp = Cache::get($cacheKey);

        if (!$cachedOtp || $cachedOtp !== $request->otp) {
            $this->logFlightBooking('warning', 'Invalid or expired OTP', [
                'user_id' => $userId,
                'pnr' => $pnr,
                'provided_otp' => $request->otp,
            ]);

            return Redirect::back()->withErrors([
                'otp' => 'Invalid or expired OTP. Please request a new one.'
            ]);
        }

        // Clear OTP after successful validation
        Cache::forget($cacheKey);

        // Proceed to wallet deduction and ticketing
        if ($request->pay_with_wallet) {
            Wallet::where('business_id', auth()->user()->business_id)
                ->where('balance', '>=', $request->final_price)
                ->decrement('balance', $request->final_price);
        }

        $this->logFlightBooking('info', 'Get ticket request received', [
            'user_id' => $userId,
            'request' => $request->all(),
        ]);

        try {
            // Prepare payload as an array
            $payload = [
                'pnrNumber' => $request->pnrNumber,
                'tstReferences' => $request->tstReferences ?? ['1'],
                'fopCode' => $request->fopCode ?? 'CASH',
                'commissionType' => $request->commissionType ?? 'P',
                'commissionValue' => $request->commissionValue ?? '0',
            ];

            $this->logFlightBooking('info', 'Calling AmadeusService.issueTicket (TST already exists from PNR creation)', [
                'user_id' => $userId,
                'payload' => $payload,
            ]);

            // TST was already created during PNR creation flow (steps 7-9)
            // issueTicket will: PNR_Retrieve → Ticket_DisplayTST → FOP → PNR_Commit → DocIssuance
            $apiData = $this->amadeusService->issueTicket($payload);

            $this->logFlightBooking('info', 'AmadeusService ticket response received', [
                'user_id' => $userId,
                'response' => $apiData,
            ]);

            // Check for errors in response
            $replyError = $apiData['DocIssuance_IssueTicketReply']['Body']['DocIssuance_IssueTicketReply']['errorGroup']['errorWarningDescription']['freeText'] ?? null;
            if (!$replyError) {
                // Try alternate path without Body/Header if xmlToJson stripped them differently
                $replyError = $apiData['DocIssuance_IssueTicketReply']['errorGroup']['errorWarningDescription']['freeText'] ?? null;
            }

            if (isset($apiData['error']) || $replyError) {
                $errorMessage = $apiData['error'] ?? $replyError;

                $this->logFlightBooking('error', 'Ticket creation failed', [
                    'user_id' => $userId,
                    'error' => $errorMessage,
                    'full_response' => $apiData
                ]);

                return Inertia::render('Bookings/IssuedTicket', [
                    'success' => false,
                    'ticketData' => [],
                    'error' => $errorMessage
                ]);
            }

            // Extract TST references from issueTicket response
            // issueTicket already performed Ticket_DisplayTST internally
            $tstReferencesUsed = $apiData['tstReferencesUsed'] ?? [];

            $bookingRef = $request->pnrNumber;

            $tstReferences = [];
            foreach ($tstReferencesUsed as $tstRef) {
                $tstReferences[] = [
                    'tstRef' => $tstRef,
                    'paxRef' => null // Pax ref not available from display TST, but not critical
                ];
            }

            $mainTstReference = $tstReferences[0]['tstRef'] ?? null;
            $mainTravelerRef = null;

            // Segments will be loaded from the booking data in the database
            // issueTicket used Ticket_DisplayTST internally for TST reference extraction
            $segments = [];

            $generalInfo = [
                'Carriage conditions apply, Please refer the carrier\'s website',
                'Data Protection Notice: Your personal data will be processed according to applicable carrier privacy policies.'
            ];

            $this->logFlightBooking('info', 'Ticket created successfully', [
                'user_id' => $userId,
                'booking_ref' => $bookingRef,
                'tst_references' => $tstReferences,
            ]);

            // Update booking status in database
            Booking::where('pnr', $request->pnrNumber)->update([
                'booking_status' => 'ticketed',
                'payment_status' => 'paid'
            ]);

            $bookingData = Booking::where('pnr', $request->pnrNumber)->get();

            return Inertia::render('Bookings/IssuedTicket', [
                'success' => true,
                'ticketData' => [
                    'agency' => [
                        'name' => 'Travel Data Tours & Travels PVT LTD',
                        'address' => ['No 09,', 'School Lane,', 'Colombo 03.'],
                        'telephone' => '+94 112 599 488',
                        'fax' => '+94 112 598 777',
                        'email' => 'info@traveldata.lk',
                        'website' => 'www.traveldata.lk',
                    ],
                    'bookingRef' => $bookingRef,
                    'issueDate' => now()->format('Y-m-d'),
                    'eTicket' => $mainTstReference,
                    'tstReferences' => $tstReferences,
                    'traveler' => $mainTravelerRef ? 'Passenger ' . $mainTravelerRef : 'Multiple Passengers',
                    'segments' => $segments,
                    'generalInfo' => $generalInfo,
                    'bookingData' => $bookingData,
                ],
            ]);
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'Ticket fetch exception', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            return Inertia::render('Bookings/IssuedTicket', [
                'success' => false,
                'ticketData' => [],
            ]);
        }
    }

    private function parseAmadeusDateTime($date, $time)
    {
        if (!$date || !$time)
            return null;
        $dt = \DateTime::createFromFormat('dmyHi', $date . $time);
        return $dt ? $dt->format('Y-m-d\TH:i:s') : null;
    }




    public function bookings(Request $request): Response
    {
        return Inertia::render(
            'Bookings/SubAgentBookings/SubAgentBookings',
            [
                'authUser' => Auth::user()
            ]
        );
    }

    public function bookedData(Request $request): Response
    {
        log::info($request->all());
        $bookingData = $request->all();

        // If we have a booking ID in the _original data, load the passengers from DB
        if (isset($bookingData['_original']['id'])) {
            $bookingId = $bookingData['_original']['id'];
            $booking = Booking::with('passengers')->find($bookingId);

            if ($booking) {
                // Load passengers if they exist
                if ($booking->passengers) {
                    // Map passengers to the expected format
                    $passengersArray = $booking->passengers->map(function ($passenger) {
                        return [
                            'title' => $passenger->title ?? '',
                            'firstName' => $passenger->first_name ?? '',
                            'surname' => $passenger->last_name ?? '',
                            'gender' => $passenger->gender ?? '',
                            'dob' => $passenger->date_of_birth ?? '',
                            'nationality' => $passenger->nationality ?? '',
                            'passportNumber' => $passenger->passport_number ?? '',
                            'passportExpiry' => $passenger->passport_expiry ?? '',
                            'email' => $passenger->email ?? '',
                            'phone' => $passenger->phone ?? '',
                            'countryCode' => $passenger->country_code ?? '',
                            'type' => $passenger->pivot->passenger_type ?? 'Adult',
                        ];
                    })->toArray();

                    // Add passengers to the booking data
                    $bookingData['_original']['passengers'] = $passengersArray;
                }

                // Ensure price_breakdown is loaded from the database (it's cast to array in model)
                if ($booking->price_breakdown) {
                    $bookingData['_original']['price_breakdown'] = $booking->price_breakdown;
                    Log::info('Price breakdown loaded from DB:', ['price_breakdown' => $booking->price_breakdown]);
                }
            }
        }

        return Inertia::render(
            'Bookings/SubAgentBookings/BookedData',
            [
                'tempData' => $bookingData
            ]
        );
    }

    /**
     * Parse date from various formats to Y-m-d
     * Handles ISO format (e.g., "1997-08-22T18:00:00.000Z") from frontend
     */
    private function parseDate(?string $date): ?string
    {
        if (!$date || empty($date)) {
            return null;
        }

        try {
            return \Carbon\Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Delete a booking
     *
     * @param string $pnr
     * @return RedirectResponse
     */
    public function delete($pnr): RedirectResponse
    {
        $user = Auth::user();

        // Find the booking by PNR and User ID to ensure ownership
        $booking = Booking::where('pnr', $pnr)
            // ->where('user_id', $user->id)
            ->first();

        // If not found by PNR, try by ID just in case
        if (!$booking) {
            $booking = Booking::where('id', $pnr)
                ->where('user_id', $user->id)
                ->first();
        }

        if (!$booking) {
            return Redirect::back()->with('error', 'Booking not found or access denied.');
        }

        try {
            // Delete related passengers (if cascade delete is not set in DB)
            // Assuming cascade or handling it here if needed.
            // For now, just delete the booking.
            $booking->delete();

            $this->logFlightBooking('info', 'Booking deleted by user', [
                'user_id' => $user->id,
                'pnr' => $pnr
            ]);

            return Redirect::back()->with('success', 'Booking deleted successfully.');
        } catch (\Exception $e) {
            $this->logFlightBooking('error', 'Failed to delete booking', [
                'user_id' => $user->id,
                'pnr' => $pnr,
                'error' => $e->getMessage()
            ]);

            return Redirect::back()->with('error', 'Failed to delete booking. Please try again.');
        }
    }


















    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse|Response|void
     * new search
     */
    public function newSearch(Request $request)
    {
        $userId = auth()->id();
        $this->logFlightBooking('info', 'Flight search request received', [
            'user_id' => $userId,
            'request' => $request->all(),
        ]);

        try {
            // Validate and prepare request data
            $requestData = $this->prepareRequestData($request);

            // Make API request
            $apiResponse = $this->callFlightSearchApi($requestData);
            $this->logFlightBooking('info', 'newSearch: API response received', ['success' => $apiResponse['success'] ?? false]);

            if (!$apiResponse['success']) {
                $this->logFlightBooking('error', 'Flight search API failed', [
                    'user_id' => $userId,
                    'status' => $apiResponse['status'],
                    'request_data' => $requestData,
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'API request failed',
                    'status' => $apiResponse['status'],
                    'body' => $apiResponse['body'],
                ], $apiResponse['status']);
            }

            $this->logFlightBooking('info', 'newSearch: parsing flight data');
            $parsedData = $this->parseFlightData($apiResponse['data'], $request->travelMode);
            $this->logFlightBooking('info', 'newSearch: flight data parsed', ['flightsCount' => count($parsedData['flights'] ?? [])]);

            $filteredData = $this->filterFlightsByAirlines($parsedData);

            if (empty($filteredData['flights'])) {
                $this->logFlightBooking('info', 'Flight search returned no flights', [
                    'user_id' => $userId,
                    'request_data' => $requestData,
                ]);
                return $this->renderNoFlightsView($request, $requestData);
            }

            $responseData = $this->prepareResponseData($filteredData, $request, $requestData);

            $this->logFlightBooking('info', 'Flight search completed successfully', [
                'user_id' => $userId,
                'flights_count' => count($responseData['flights']),
                'min_price' => $responseData['minTicketPrice'] ?? null,
                'max_price' => $responseData['maxTicketPrice'] ?? null,
                'response' => $responseData
            ]);

            return Inertia::render('Bookings/SubAgentFlightBooking', $responseData);
        } catch (\Throwable $e) {
            $this->logFlightBooking('error', 'Flight search exception', [
                'user_id' => $userId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            return Inertia::render('Bookings/SubAgentFlightBooking', [
                'success' => false,
                'flights' => [],
            ]);
        }
    }

    /**
     * Fetch pricing for a single flight (called from frontend)
     */
    public function fetchFlightPricing(Request $request)
    {
        try {
            $flight = $request->input('flight');
            $adults = $request->input('adults', 1);
            $children = $request->input('children', 0);
            $infants = $request->input('infants', 0);

            if (!$flight) {
                return response()->json(['error' => 'Flight data is required'], 400);
            }

            // Wrap in the structure expected by processPriceRules
            $responseData = [
                'flights' => [$flight],
                'passengers' => [
                    'adults' => $adults,
                    'children' => $children,
                    'infants' => $infants
                ]
            ];

            // Re-use existing parsing and API call logic
            $result = $this->processPriceRules($responseData);

            if ($result instanceof \Illuminate\Http\JsonResponse) {
                $data = $result->getData(true);

                // processPriceRules returns [{flightsearch, pricing_rules}, ...]
                // We return just the pricing_rules or the whole item
                if (isset($data[0]['pricing_rules'])) {
                    $data[0]['parsedRules'] = PricingRuleParser::parse($data[0]['pricing_rules'], [], []);
                }


                return response()->json($data[0] ?? ['error' => 'Pricing failed']);
            }


            return $result;
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * @param array $createjson_rules
     * @return \Illuminate\Http\JsonResponse
     * @throws \Throwable
     * call pricinrules
     */
    private function callrulesapi(array $createjson_rules)
    {
        $responses = [];

        foreach ($createjson_rules as $rule) {
            $refNumber = $rule['refNumber'] ?? 'unknown';
            // echo json_encode($rule); // optional debug

            if (!isset($rule['flights']) || !is_array($rule['flights'])) {
                // Skip if no flights
                continue;
            }

            // Take the first flight as-is
            $params = $rule['flights'][0];

            // Validate required fields
            $requiredFields = [
                'departureAirport',
                'arrivalAirport',
                'departureDate',
                'departureTime',
                'arrivalDate',
                'arrivalTime',
                'airlineCode',
                'flightNumber',
                'rbd'
            ];

            $missing = [];
            foreach ($requiredFields as $field) {
                if (empty($params[$field])) {
                    $missing[] = $field;
                }
            }

            if (!empty($missing)) {
                $responses[] = [
                    'refNumber' => $refNumber,
                    'error' => "Missing required fields: " . implode(', ', $missing)
                ];
                continue; // skip this flight
            }

            // Call Amadeus API
            try {
                $result = $this->amadeusService->getFarePricingWithRules($params);
                $pricingRules = $result['pricing']['soapenvBody']['Fare_InformativePricingWithoutPNRReply'] ?? null;
                $fareRulesTemp = $result['fareRules']['soapenvBody']['Fare_CheckRulesReply'] ?? null;
                $bsrRate = $pricingRules['mainGroup']['convertionRate']['conversionRateDetails']['pricingAmount'] ?? null;
                $responses[] = [
                    'flightsearch' => $rule,
                    'pricing_rules' => $pricingRules,
                    'parsedRules' => $pricingRules ? PricingRuleParser::parse($pricingRules, $fareRulesTemp, $bsrRate) : null
                ];
            } catch (\Exception $e) {
                $responses[] = [
                    'refNumber' => $refNumber,
                    'flightNumber' => $params['flightNumber'],
                    'error' => $e->getMessage()
                ];
            }
        }

        return response()->json($responses);

    }



    /**
     * @param $responseData
     * @return array
     * create json of rulesapi
     */
    private function pricerules($responseData)
    {
        $result = [];
        if (!empty($responseData['flights']) && is_array($responseData['flights'])) {
            foreach ($responseData['flights'] as $flight) {
                $segments = [];
                if (!empty($flight['flightInfo'])) {
                    foreach ($flight['flightInfo'] as $segment) {
                        // Split departure
                        $departureParts = explode(',', $segment['departureTime']);
                        $departureDate = $departureParts[0] ?? null;
                        $departureTime = isset($departureParts[1]) ? str_replace(':', '', $departureParts[1]) : null;

                        // Split arrival
                        $arrivalParts = explode(',', $segment['arrivalTime']);
                        $arrivalDate = $arrivalParts[0] ?? null;
                        $arrivalTime = isset($arrivalParts[1]) ? str_replace(':', '', $arrivalParts[1]) : null;

                        $segments[] = [
                            'departureAirport' => $segment['departureAirport'] ?? null,
                            'arrivalAirport' => $segment['arrivalAirport'] ?? null,
                            'departureDate' => $departureDate,
                            'departureTime' => $departureTime,
                            'arrivalDate' => $arrivalDate,
                            'arrivalTime' => $arrivalTime,
                            'airlineCode' => $segment['airlineCode'] ?? null,
                            'flightNumber' => $segment['flightNumber'] ?? null,
                            'rbd' => $segment['rbd'] ?? null,
                        ];
                    }
                }
                $result[] = [
                    'refNumber' => $flight['refNumber'] ?? null,
                    'flights' => $segments
                ];
            }
        }
        return $result;
    }



    /**
     * Detect whether an Amadeus pricing reply contains any error group.
     * Amadeus can place errorGroup at:
     *   - top level:            $reply['errorGroup']
     *   - inside mainGroup:     $reply['mainGroup']['errorGroup']
     *   - empty / null reply    (treat as error)
     *
     * Returns the freeText error string, or null if no error found.
     */
    private function detectAmadeusError(array $reply): ?string
    {
        // Empty reply — treat as error
        if (empty($reply)) {
            return 'Empty pricing reply';
        }

        // Top-level errorGroup
        if (isset($reply['errorGroup'])) {
            return $reply['errorGroup']['errorWarningDescription']['freeText']
                ?? 'Pricing not available';
        }

        // Nested inside mainGroup
        if (isset($reply['mainGroup']['errorGroup'])) {
            return $reply['mainGroup']['errorGroup']['errorWarningDescription']['freeText']
                ?? 'Pricing not available';
        }

        // pricingGroupLevelGroup missing entirely — also unusable
        if (!isset($reply['mainGroup']['pricingGroupLevelGroup'])) {
            return 'No pricing data in reply';
        }

        return null; // no error
    }

    private function processPriceRules($responseData)
    {
        $responses = [];

        if (empty($responseData['flights']) || !is_array($responseData['flights'])) {
            return response()->json([
                'error' => 'No flights found'
            ]);
        }

        foreach ($responseData['flights'] as $flight) {

            $refNumber = $flight['refNumber'] ?? 'unknown';
            $segments = [];

            if (!empty($flight['flightInfo']) && is_array($flight['flightInfo'])) {

                foreach ($flight['flightInfo'] as $segment) {

                    // Split departure
                    $departureParts = explode(',', $segment['departureTime'] ?? '');
                    $departureDate = $departureParts[0] ?? null;
                    $departureTime = isset($departureParts[1])
                        ? str_replace(':', '', $departureParts[1])
                        : null;

                    $arrivalParts = explode(',', $segment['arrivalTime'] ?? '');
                    $arrivalDate = $arrivalParts[0] ?? null;
                    $arrivalTime = isset($arrivalParts[1])
                        ? str_replace(':', '', $arrivalParts[1])
                        : null;

                    $segments[] = [
                        'departureAirport' => $segment['departureAirport'] ?? null,
                        'arrivalAirport'   => $segment['arrivalAirport'] ?? null,
                        'departureDate'    => $departureDate,
                        'departureTime'    => $departureTime,
                        'arrivalDate'      => $arrivalDate,
                        'arrivalTime'      => $arrivalTime,
                        'airlineCode'      => $segment['airlineCode'] ?? null,
                        'marketingCompany' => $segment['marketingCompany'] ?? $segment['airlineCode'] ?? null,
                        'operatingCompany' => $segment['operatingCompany'] ?? $segment['marketingCompany'] ?? $segment['airlineCode'] ?? null,
                        'flightNumber'     => $segment['flightNumber'] ?? null,
                        'rbd'              => $segment['rbd'] ?? null,
                    ];
                }
            }

            if (empty($segments)) {
                $responses[] = [
                    'refNumber' => $refNumber,
                    'error'     => 'No valid flight segments found'
                ];
                continue;
            }

            // Build passengers array for AmadeusService
            $passengersForApi = [];
            $searchAdults   = $responseData['passengers']['adults'] ?? 1;
            $searchChildren = $responseData['passengers']['children'] ?? 0;
            $searchInfants  = $responseData['passengers']['infants'] ?? 0;

            if ($searchAdults > 0) {
                $passengersForApi[] = ['type' => 'ADT', 'quantity' => (int) $searchAdults];
            }
            if ($searchChildren > 0) {
                $passengersForApi[] = ['type' => 'CHD', 'quantity' => (int) $searchChildren];
            }
            if ($searchInfants > 0) {
                $passengersForApi[] = ['type' => 'INF', 'quantity' => (int) $searchInfants];
            }

            // Fallback if no passengers provided
            if (empty($passengersForApi)) {
                $passengersForApi[] = ['type' => 'ADT', 'quantity' => 1];
            }

            // Get airline commission and business markup settings
            $airlineCode = $segments[0]['marketingCompany'] ?? null;
            $airlineCommissionPercent = 0;
            if ($airlineCode) {
                $airline = AirLine::where('code', $airlineCode)->first();
                if ($airline && $airline->commission > 0) {
                    $airlineCommissionPercent = $airline->commission;
                }
            }

            $businessMarkupPercent = 0;
            $businessMarkupFixed   = 0;
            $businessMarkupType    = null;
            $authUser = auth()->user();
            $business = Business::select('markup_type', 'markup_value')->where('id', $authUser->business_id)->first();

            if ($business && $business->markup_value) {
                $businessMarkupType = $business->markup_type;
                if ($business->markup_type == 'commission') {
                    $businessMarkupPercent = $business->markup_value;
                } else if ($business->markup_type == 'amount') {
                    $businessMarkupFixed = $business->markup_value;
                }
            }

            // ── RETRY LOOP ──
            // attempt 0 = original RBD, attempts 1–5 = override with S, K, V, M, Y
            $rbdOverrides     = ['S', 'K', 'V', 'M', 'Y'];
            $totalAttempts    = 1 + count($rbdOverrides); // 6 attempts total
            $priceUnavailable = false;
            $originalSegments = $segments; // keep original to reset on each attempt

            for ($rbdAttempt = 0; $rbdAttempt < $totalAttempts; $rbdAttempt++) {

                // On attempts 1–5, override all segment RBDs with the next value in the list
                if ($rbdAttempt === 0) {
                    $segments = $originalSegments;
                } else {
                    $rbdCode  = $rbdOverrides[$rbdAttempt - 1];
                    $segments = array_map(function ($seg) use ($rbdCode) {
                        $seg['rbd'] = $rbdCode;
                        return $seg;
                    }, $originalSegments);
                    $this->logFlightBooking('info', "Retrying with rbd={$rbdCode} for ref: {$refNumber}");
                }

                $params = [
                    'segments'   => $segments,
                    'passengers' => $passengersForApi,
                ];

                // Detect multi-carrier itinerary and set validating carrier
                $marketingCarriers = array_unique(array_column($segments, 'marketingCompany'));
                if (count($marketingCarriers) > 1) {
                    $params['validatingCarrier'] = $segments[0]['marketingCompany'];
                }

                $fareOptions      = [];
                $priceUnavailable = false;

                try {
                    $result = $this->amadeusService->getFarePricingWithRules($params);

                    // Log the raw result for debugging
                    $this->logFlightBooking('info', 'FETCH PRICING RESULT for ref: ' . $refNumber, [
                        'refNumber' => $refNumber,
                        'result'    => $result
                    ]);

                    $reply         = $result['pricing']['soapenvBody']['Fare_InformativePricingWithoutPNRReply'] ?? [];
                    $fareRulesTemp = $result['fareRules']['soapenvBody']['Fare_CheckRulesReply'] ?? [];
                    $bsrRate       = $reply['mainGroup']['convertionRate']['conversionRateDetails']['pricingAmount'] ?? null;

                    // Check if Amadeus returned an error in any known location
                    // (top-level errorGroup, mainGroup->errorGroup, or empty/missing pricing data)
                    $errorText = $this->detectAmadeusError($reply);
                    if ($errorText !== null) {
                        $this->logFlightBooking('warning', 'Amadeus combined pricing error for ref: ' . $refNumber . ', attempting per-segment fallback', [
                            'error'        => $errorText,
                            'segmentCount' => count($segments),
                        ]);

                        // ── FALLBACK: Price each segment individually and sum ──
                        if (count($segments) > 1) {
                            $fallbackTotalFare      = 0;
                            $fallbackEquivalentFare = 0;
                            $fallbackTotalTax       = 0;
                            $fallbackCurrency       = null;
                            $fallbackFareFamily     = null;
                            $fallbackFailed         = false;

                            foreach ($segments as $segIndex => $singleSeg) {
                                $segParams = [
                                    'segments'   => [$singleSeg],
                                    'passengers' => $passengersForApi,
                                ];

                                try {
                                    $segResult = $this->amadeusService->getFarePricingWithRules($segParams);
                                    $segReply  = $segResult['pricing']['soapenvBody']['Fare_InformativePricingWithoutPNRReply'] ?? [];

                                    $segErrorText = $this->detectAmadeusError($segReply);
                                    if ($segErrorText !== null) {
                                        $this->logFlightBooking('warning', "Fallback segment {$segIndex} also failed for ref: {$refNumber}", [
                                            'error'   => $segErrorText,
                                            'segment' => $singleSeg['departureAirport'] . '->' . $singleSeg['arrivalAirport'],
                                        ]);
                                        $fallbackFailed = true;
                                        break;
                                    }

                                    // Extract fare amounts from this segment's reply
                                    $segPGL = $segReply['mainGroup']['pricingGroupLevelGroup'] ?? null;
                                    if ($segPGL) {
                                        if (isset($segPGL['numberOfPax']))
                                            $segPGL = [$segPGL];
                                        foreach ($segPGL as $segPG) {
                                            $segFIG = $segPG['fareInfoGroup'] ?? null;
                                            if (!$segFIG)
                                                continue;
                                            if (isset($segFIG['fareAmount']))
                                                $segFIG = [$segFIG];

                                            foreach ($segFIG as $segFI) {
                                                $segFA    = $segFI['fareAmount'] ?? [];
                                                $segOther = $segFA['otherMonetaryDetails'] ?? [];
                                                if (!isset($segOther[0]))
                                                    $segOther = [$segOther];

                                                foreach ($segOther as $detail) {
                                                    $q = $detail['typeQualifier'] ?? '';
                                                    if ($q === 'E') {
                                                        $fallbackEquivalentFare += (float) ($detail['amount'] ?? 0);
                                                        $fallbackCurrency = $detail['currency'] ?? $fallbackCurrency;
                                                    } elseif ($q === '712') {
                                                        $fallbackTotalFare += (float) ($detail['amount'] ?? 0);
                                                        $fallbackCurrency = $detail['currency'] ?? $fallbackCurrency;
                                                    }
                                                }

                                                // Extract taxes
                                                $segSur = $segFI['surchargesGroup'] ?? null;
                                                if ($segSur) {
                                                    $segTaxes = $segSur['taxesAmount']['taxDetails'] ?? [];
                                                    if (!isset($segTaxes[0]))
                                                        $segTaxes = [$segTaxes];
                                                    foreach ($segTaxes as $tax) {
                                                        $fallbackTotalTax += (float) ($tax['rate'] ?? 0);
                                                    }
                                                }

                                                // Extract fare family
                                                if (!$fallbackFareFamily) {
                                                    $segFCG = $segFI['fareComponentDetailsGroup'] ?? null;
                                                    if ($segFCG) {
                                                        if (isset($segFCG['fareComponentID']))
                                                            $segFCG = [$segFCG];
                                                        foreach ($segFCG as $comp) {
                                                            if (isset($comp['fareFamilyDetails']['fareFamilyname'])) {
                                                                $fallbackFareFamily = $comp['fareFamilyDetails']['fareFamilyname'];
                                                                break;
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            break; // Only first pricing group (ADT)
                                        }
                                    }

                                    $this->logFlightBooking('info', "Fallback segment {$segIndex} priced for ref: {$refNumber}", [
                                        'segment'        => $singleSeg['departureAirport'] . '->' . $singleSeg['arrivalAirport'],
                                        'equivalentFare' => $fallbackEquivalentFare,
                                        'totalFare'      => $fallbackTotalFare,
                                    ]);

                                } catch (\Exception $segEx) {
                                    $this->logFlightBooking('error', "Fallback segment {$segIndex} exception for ref: {$refNumber}", [
                                        'error' => $segEx->getMessage(),
                                    ]);
                                    $fallbackFailed = true;
                                    break;
                                }
                            }

                            $fallbackPassengerDetails = [];

                            if (!$fallbackFailed && ($fallbackTotalFare > 0 || $fallbackEquivalentFare > 0)) {
                                $baseUnit = $fallbackEquivalentFare ?: ($fallbackTotalFare - $fallbackTotalTax);
                                $taxUnit  = $fallbackTotalTax;

                                if ($searchAdults > 0) {
                                    $comm   = $baseUnit * $airlineCommissionPercent / 100;
                                    $markup = 0;
                                    if ($businessMarkupType == 'commission') $markup = $baseUnit * $businessMarkupPercent / 100;
                                    else if ($businessMarkupType == 'amount') $markup = $businessMarkupFixed;

                                    $fallbackPassengerDetails[] = [
                                        'passengerType'            => 'Adult',
                                        'qty'                      => (int) $searchAdults,
                                        'netFareAmount'            => $baseUnit,
                                        'totalTaxAmount'           => $taxUnit,
                                        'airlineCommission'        => $comm,
                                        'airlineCommissionPercent' => $airlineCommissionPercent,
                                        'businessMarkup'           => $markup,
                                        'totalFareAmount'          => $baseUnit + $taxUnit,
                                        'finalPrice'               => ($baseUnit - $comm) + $markup + $taxUnit,
                                    ];
                                }

                                if ($searchChildren > 0) {
                                    $comm   = $baseUnit * $airlineCommissionPercent / 100;
                                    $markup = 0;
                                    if ($businessMarkupType == 'commission') $markup = $baseUnit * $businessMarkupPercent / 100;
                                    else if ($businessMarkupType == 'amount') $markup = $businessMarkupFixed;

                                    $fallbackPassengerDetails[] = [
                                        'passengerType'            => 'Child',
                                        'qty'                      => (int) $searchChildren,
                                        'netFareAmount'            => $baseUnit,
                                        'totalTaxAmount'           => $taxUnit,
                                        'airlineCommission'        => $comm,
                                        'airlineCommissionPercent' => $airlineCommissionPercent,
                                        'businessMarkup'           => $markup,
                                        'totalFareAmount'          => $baseUnit + $taxUnit,
                                        'finalPrice'               => ($baseUnit - $comm) + $markup + $taxUnit,
                                    ];
                                }

                                if ($searchInfants > 0) {
                                    $comm   = $baseUnit * $airlineCommissionPercent / 100;
                                    $markup = 0;
                                    if ($businessMarkupType == 'commission') $markup = $baseUnit * $businessMarkupPercent / 100;
                                    else if ($businessMarkupType == 'amount') $markup = $businessMarkupFixed;

                                    $fallbackPassengerDetails[] = [
                                        'passengerType'            => 'Infant',
                                        'qty'                      => (int) $searchInfants,
                                        'netFareAmount'            => $baseUnit,
                                        'totalTaxAmount'           => $taxUnit,
                                        'airlineCommission'        => $comm,
                                        'airlineCommissionPercent' => $airlineCommissionPercent,
                                        'businessMarkup'           => $markup,
                                        'totalFareAmount'          => $baseUnit + $taxUnit,
                                        'finalPrice'               => ($baseUnit - $comm) + $markup + $taxUnit,
                                    ];
                                }

                                $totalFinalFallback = 0;
                                $totalBasicFallback = 0;
                                $totalTaxFallback   = 0;
                                foreach ($fallbackPassengerDetails as $fpd) {
                                    $totalFinalFallback += $fpd['finalPrice'] * $fpd['qty'];
                                    $totalBasicFallback += $fpd['totalFareAmount'] * $fpd['qty'];
                                    $totalTaxFallback   += $fpd['totalTaxAmount'] * $fpd['qty'];
                                }

                                $fareOptions['1'] = [
                                    'optionIndex'      => '1',
                                    'passengerDetails' => $fallbackPassengerDetails,
                                    'fareFamily'       => $fallbackFareFamily,
                                    'currency'         => $fallbackCurrency,
                                    'totalFinalPrice'  => $totalFinalFallback,
                                    'totalBasicPrice'  => $totalBasicFallback,
                                    'totalTax'         => $totalTaxFallback,
                                ];
                                $this->logFlightBooking('info', 'Per-segment fallback pricing succeeded for ref: ' . $refNumber);

                                // Strip any errorGroup from the raw reply before exposing it —
                                // the per-segment fallback succeeded so the combined error is no longer relevant
                                $cleanReply = $reply;
                                unset($cleanReply['errorGroup']);
                                if (isset($cleanReply['mainGroup']['errorGroup'])) {
                                    unset($cleanReply['mainGroup']['errorGroup']);
                                }

                                $responses[] = [
                                    'refNumber'     => $refNumber,
                                    'pricing_rules' => $cleanReply,
                                    'fare_family'   => $fareOptions['1']['fareFamily'],
                                    'price'         => [
                                        'finalPrice'       => $fareOptions['1']['totalFinalPrice'],
                                        'basicPrice'       => $fareOptions['1']['totalBasicPrice'],
                                        'currency'         => $fareOptions['1']['currency'],
                                        'totalTaxAmount'   => $fareOptions['1']['totalTax'],
                                        'passengerDetails' => $fareOptions['1']['passengerDetails'],
                                        'fares'            => array_values($fareOptions)
                                    ]
                                ];
                                break; // success — exit the retry loop

                            } else {
                                // Multi-segment fallback also got no fares — try next RBD override
                                $priceUnavailable = true;
                                continue;
                            }

                        } else {
                            // Single segment — try next RBD override
                            $priceUnavailable = true;
                            continue;
                        }

                    } // end if errorGroup

                    // ── SUCCESS PATH: no errorGroup ──

                    $pricingGroupLevelGroup = $reply['mainGroup']['pricingGroupLevelGroup'] ?? null;
                    if ($pricingGroupLevelGroup) {
                        if (isset($pricingGroupLevelGroup['numberOfPax'])) {
                            $pricingGroupLevelGroup = [$pricingGroupLevelGroup];
                        }

                        foreach ($pricingGroupLevelGroup as $pricingGroup) {

                            $paxQty  = (int) ($pricingGroup['numberOfPax']['segmentControlDetails']['numberOfUnits'] ?? 1);
                            $paxType = 'ADT'; // Default

                            $fareInfoGroup = $pricingGroup['fareInfoGroup'] ?? null;
                            if (!$fareInfoGroup)
                                continue;

                            if (isset($fareInfoGroup['fareAmount'])) {
                                $fareInfoGroup = [$fareInfoGroup];
                            }

                            $groupFare         = 0;
                            $groupTax          = 0;
                            $groupEquivalent   = 0;
                            $groupTotal        = 0;
                            $groupPaxTypeLabel = 'Adult';

                            foreach ($fareInfoGroup as $fareInfo) {
                                $offerRef = $fareInfo['offerReferences']['offerIdentifier']['uniqueOfferReference'] ?? '1';
                                preg_match('/-(\d+)-OI/', $offerRef, $matches);
                                $optionIndex = $matches[1] ?? '1';

                                if (!isset($fareOptions[$optionIndex])) {
                                    $fareOptions[$optionIndex] = [
                                        'optionIndex'      => $optionIndex,
                                        'passengerDetails' => [],
                                        'fareFamily'       => null,
                                        'currency'         => null,
                                        'totalFinalPrice'  => 0,
                                        'totalBasicPrice'  => 0,
                                        'totalTax'         => 0,
                                    ];
                                }

                                $groupEquivalent   = 0;
                                $groupTotal        = 0;
                                $groupTax          = 0;
                                $groupPaxTypeLabel = 'Adult';

                                $fareAmount   = $fareInfo['fareAmount'] ?? [];
                                $otherDetails = $fareAmount['otherMonetaryDetails'] ?? [];
                                if (!isset($otherDetails[0])) $otherDetails = [$otherDetails];

                                foreach ($otherDetails as $detail) {
                                    $qualifier = $detail['typeQualifier'] ?? '';
                                    if ($qualifier === 'E') {
                                        $groupEquivalent = (float) ($detail['amount'] ?? 0);
                                        $fareOptions[$optionIndex]['currency'] = $detail['currency'] ?? $fareOptions[$optionIndex]['currency'];
                                    } elseif ($qualifier === '712') {
                                        $groupTotal = (float) ($detail['amount'] ?? 0);
                                        $fareOptions[$optionIndex]['currency'] = $detail['currency'] ?? $fareOptions[$optionIndex]['currency'];
                                    }
                                }

                                $surchargesGroup = $fareInfo['surchargesGroup'] ?? null;
                                if ($surchargesGroup) {
                                    $taxDetails = $surchargesGroup['taxesAmount']['taxDetails'] ?? [];
                                    if (!isset($taxDetails[0])) $taxDetails = [$taxDetails];
                                    foreach ($taxDetails as $tax) {
                                        $groupTax += (float) ($tax['rate'] ?? 0);
                                    }
                                }

                                if (isset($fareInfo['segmentLevelGroup'])) {
                                    $segLvl = $fareInfo['segmentLevelGroup'];
                                    if (isset($segLvl[0])) $segLvl = $segLvl[0];
                                    $ptc = $segLvl['ptcSegment']['quantityDetails']['unitQualifier'] ?? null;
                                    if ($ptc) {
                                        $ptc = strtoupper($ptc);
                                        if (in_array($ptc, ['CH', 'CHD', 'CNN'])) {
                                            $groupPaxTypeLabel = 'Child';
                                        } elseif (in_array($ptc, ['INF', 'INN', 'INS'])) {
                                            $groupPaxTypeLabel = 'Infant';
                                        } else {
                                            $groupPaxTypeLabel = 'Adult';
                                        }
                                    }
                                }

                                if (isset($fareInfo['fareComponentDetailsGroup'])) {
                                    $fcdg   = $fareInfo['fareComponentDetailsGroup'];
                                    if (isset($fcdg[0])) $fcdg = $fcdg[0];
                                    $ffName = $fcdg['fareFamilyDetails']['fareFamilyname'] ?? null;
                                    if ($ffName) $fareOptions[$optionIndex]['fareFamily'] = $ffName;
                                }

                                $baseFareForCalc       = $groupEquivalent > 0 ? $groupEquivalent : ($groupTotal - $groupTax);
                                $totalBaseFareForGroup = $groupTotal > 0 ? $groupTotal : ($groupEquivalent + $groupTax);

                                $groupAirlineCommission = $baseFareForCalc * $airlineCommissionPercent / 100;
                                $groupBusinessMarkup    = 0;
                                if ($businessMarkupType == 'commission') {
                                    $groupBusinessMarkup = $baseFareForCalc * $businessMarkupPercent / 100;
                                } else if ($businessMarkupType == 'amount') {
                                    $groupBusinessMarkup = $businessMarkupFixed;
                                }

                                $groupFinalPrice = ($baseFareForCalc - $groupAirlineCommission) + $groupBusinessMarkup + $groupTax;

                                $existingPaxIdx = -1;
                                foreach ($fareOptions[$optionIndex]['passengerDetails'] as $idx => $existing) {
                                    if ($existing['passengerType'] === $groupPaxTypeLabel) {
                                        $existingPaxIdx = $idx;
                                        break;
                                    }
                                }

                                if ($existingPaxIdx === -1) {
                                    $fareOptions[$optionIndex]['passengerDetails'][] = [
                                        'passengerType'            => $groupPaxTypeLabel,
                                        'qty'                      => $paxQty,
                                        'netFareAmount'            => $baseFareForCalc,
                                        'totalTaxAmount'           => $groupTax,
                                        'airlineCommission'        => $groupAirlineCommission,
                                        'airlineCommissionPercent' => $airlineCommissionPercent,
                                        'businessMarkup'           => $groupBusinessMarkup,
                                        'totalFareAmount'          => $totalBaseFareForGroup,
                                        'finalPrice'               => $groupFinalPrice,
                                    ];

                                    $fareOptions[$optionIndex]['totalFinalPrice'] += ($groupFinalPrice * $paxQty);
                                    $fareOptions[$optionIndex]['totalBasicPrice'] += ($totalBaseFareForGroup * $paxQty);
                                    $fareOptions[$optionIndex]['totalTax']        += ($groupTax * $paxQty);
                                }
                            }
                        }
                    } // Close if ($pricingGroupLevelGroup)

                    $outputFares = [];
                    foreach ($fareOptions as $opt) {
                        $outputFares[] = [
                            'type'             => $opt['fareFamily'] ?? 'Standard',
                            'price'            => $opt['totalFinalPrice'],
                            'basicPrice'       => $opt['totalBasicPrice'],
                            'currency'         => $opt['currency'] ?? 'USD',
                            'passengerDetails' => $opt['passengerDetails'],
                            'parsedRules'      => PricingRuleParser::parse($reply, $fareRulesTemp, $bsrRate)
                        ];
                    }

                    $firstOption = reset($fareOptions) ?: [
                        'totalFinalPrice'  => 0,
                        'totalBasicPrice'  => 0,
                        'currency'         => 'USD',
                        'totalTax'         => 0,
                        'passengerDetails' => [],
                        'fareFamily'       => null
                    ];

                    // Defensively strip errorGroup — Amadeus sometimes returns warnings
                    // alongside valid pricing data; we never expose an error on a success response
                    $cleanReply = $reply;
                    unset($cleanReply['errorGroup']);
                    if (isset($cleanReply['mainGroup']['errorGroup'])) {
                        unset($cleanReply['mainGroup']['errorGroup']);
                    }

                    $responses[] = [
                        'refNumber'     => $refNumber,
                        'pricing_rules' => $cleanReply,
                        'fare_family'   => $firstOption['fareFamily'],
                        'price'         => [
                            'finalPrice'       => $firstOption['totalFinalPrice'],
                            'basicPrice'       => $firstOption['totalBasicPrice'],
                            'currency'         => $firstOption['currency'],
                            'totalTaxAmount'   => $firstOption['totalTax'],
                            'passengerDetails' => $firstOption['passengerDetails'],
                            'fares'            => $outputFares
                        ]
                    ];

                    $this->logFlightBooking('info', 'Calculated pricing for ref: ' . $refNumber, [
                        'refNumber'  => $refNumber,
                        'finalPrice' => $firstOption['totalFinalPrice'],
                        'basicPrice' => $firstOption['totalBasicPrice'],
                        'taxes'      => $firstOption['totalTax']
                    ]);

                    break; // success — exit the retry loop

                } catch (\Exception $e) {
                    $this->logFlightBooking('error', 'Fetch pricing failed for ref: ' . $refNumber, [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    $responses[] = [
                        'refNumber' => $refNumber,
                        'error'     => $e->getMessage()
                    ];
                    break; // no point retrying on exception
                }

            } // end for ($rbdAttempt)

            // All attempts (original + S, K, V, M, Y) failed to get a price
            if ($priceUnavailable) {
                $responses[] = [
                    'refNumber' => $refNumber,
                    'error'     => 'Price unavailable for this route',
                ];
            }

        } // end foreach flights

        return response()->json($responses);
    }

}
