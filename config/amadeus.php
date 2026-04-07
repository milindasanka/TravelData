<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Amadeus SOAP API Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the Amadeus SOAP/XML API integration used by the
    | Flight Booking module. All values are read from environment variables.
    |
    */

    'endpoint' => env('AMADEUS_SOAP_ENDPOINT', env('AMADEUS_ENDPOINT', 'https://noded1.test.webservices.amadeus.com/1ASIWTRAZDT')),
    'office_id' => env('AMADEUS_SOAP_OFFICE_ID', env('AMADEUS_OFFICE', '')),
    'user_id' => env('AMADEUS_SOAP_USER_ID', env('AMADEUS_USER', '')),
    'password' => env('AMADEUS_SOAP_PASSWORD', env('AMADEUS_PASS', '')),
    'duty_code' => env('AMADEUS_SOAP_DUTY_CODE', 'SU'),
    'org_id' => env('AMADEUS_SOAP_ORG_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | SOAP Request Settings
    |--------------------------------------------------------------------------
    */

    'timeout' => env('AMADEUS_SOAP_TIMEOUT', 60),
    'connect_timeout' => env('AMADEUS_SOAP_CONNECT_TIMEOUT', 30),

    /*
    |--------------------------------------------------------------------------
    | Search Defaults
    |--------------------------------------------------------------------------
    */

    'max_recommendations' => 50,
    'default_currency' => 'LKR',
];
