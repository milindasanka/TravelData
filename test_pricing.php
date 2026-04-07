<?php
// Test per-segment fallback pricing for EK+FZ multi-carrier itinerary
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Simulate the exact frontend payload for EK+FZ
$request = Illuminate\Http\Request::create('/api/flights/pricing_rules', 'POST', [
    'segments' => [
        [
            'departureAirport' => 'CMB',
            'arrivalAirport' => 'DXB',
            'departureDate' => '280326',
            'departureTime' => '0240',
            'arrivalDate' => '280326',
            'arrivalTime' => '0545',
            'marketingCompany' => 'EK',
            'operatingCompany' => 'EK',
            'flightNumber' => '649',
            'bookingClass' => 'O'
        ],
        [
            'departureAirport' => 'DXB',
            'arrivalAirport' => 'DOH',
            'departureDate' => '280326',
            'departureTime' => '0850',
            'arrivalDate' => '280326',
            'arrivalTime' => '0905',
            'marketingCompany' => 'FZ',
            'operatingCompany' => 'FZ',
            'flightNumber' => '1',
            'bookingClass' => 'O'
        ]
    ]
]);

$controller = app(\App\Http\Controllers\AmadeusController::class);
$response = $controller->getFarePricingWithRules($request);
$data = json_decode($response->getContent(), true);

if (isset($data['error'])) {
    echo "ERROR: " . $data['error'] . "\n";
} elseif (isset($data['success'])) {
    $reply = $data['pricing']['soapenvBody']['Fare_InformativePricingWithoutPNRReply'] ?? [];
    if (isset($reply['errorGroup'])) {
        echo "Amadeus Error: " . ($reply['errorGroup']['errorWarningDescription']['freeText'] ?? 'unknown') . "\n";
        echo "(This is expected — combined pricing fails, but the frontend uses processPriceRules which has the fallback)\n";
    } else {
        echo "SUCCESS: Combined pricing worked\n";
    }
}

echo "\n--- Now testing processPriceRules (which has the fallback) ---\n";

// Simulate the fetch-pricing flow through FlightBookingController
$flightData = [
    'flight' => [
        'refNumber' => '10',
        'flightInfo' => [
            [
                'flightCode' => 'EK 649',
                'airlineCode' => 'EK',
                'marketingCompany' => 'EK',
                'operatingCompany' => 'EK',
                'flightNumber' => '649',
                'departureTime' => '280326,02:40',
                'departureAirport' => 'CMB',
                'arrivalTime' => '280326,05:45',
                'arrivalAirport' => 'DXB',
                'rbd' => 'O',
            ],
            [
                'flightCode' => 'FZ 1',
                'airlineCode' => 'FZ',
                'marketingCompany' => 'FZ',
                'operatingCompany' => 'FZ',
                'flightNumber' => '1',
                'departureTime' => '280326,08:50',
                'departureAirport' => 'DXB',
                'arrivalTime' => '280326,09:05',
                'arrivalAirport' => 'DOH',
                'rbd' => 'O',
            ],
        ],
        'price' => ['finalPrice' => null, 'basicPrice' => null, 'currency' => null, 'fares' => []],
    ]
];

$fetchRequest = Illuminate\Http\Request::create('/flights/fetch-pricing', 'POST', $flightData);

// Need to auth
$user = \App\Models\User::first();
if ($user) {
    auth()->login($user);
    echo "Authenticated as: " . $user->name . "\n";
}

$flightController = app(\App\Http\Controllers\BookingControllers\FlightBookingController::class);
$fetchResponse = $flightController->fetchFlightPricing($fetchRequest);
$fetchData = json_decode($fetchResponse->getContent(), true);

echo "\nProcessPriceRules Result:\n";
echo json_encode($fetchData, JSON_PRETTY_PRINT) . "\n";
