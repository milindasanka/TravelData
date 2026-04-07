<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AirportDetailsSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | AIRPORT DETAILS (MANUALLY FROM CSV)
        |--------------------------------------------------------------------------
        | iata_code => city, continent, is_main_airport
        */
        $airportDetails = [
            'YVR' => ['city' => 'Vancouver', 'continent' => 'North America', 'is_main_airport' => 1],
            'YYZ' => ['city' => 'Toronto', 'continent' => 'North America', 'is_main_airport' => 1],
            'TUN' => ['city' => 'Tunis', 'continent' => 'Africa', 'is_main_airport' => 1],
            'LHR' => ['city' => 'London', 'continent' => 'Europe', 'is_main_airport' => 1],
            'MAN' => ['city' => 'Manchester', 'continent' => 'Europe', 'is_main_airport' => 0],
            'CDG' => ['city' => 'Paris', 'continent' => 'Europe', 'is_main_airport' => 1],
            'ORY' => ['city' => 'Paris', 'continent' => 'Europe', 'is_main_airport' => 0],
            'FRA' => ['city' => 'Frankfurt', 'continent' => 'Europe', 'is_main_airport' => 1],
            'MUC' => ['city' => 'Munich', 'continent' => 'Europe', 'is_main_airport' => 0],
            'AMS' => ['city' => 'Amsterdam', 'continent' => 'Europe', 'is_main_airport' => 1],
            'MAD' => ['city' => 'Madrid', 'continent' => 'Europe', 'is_main_airport' => 1],
            'BCN' => ['city' => 'Barcelona', 'continent' => 'Europe', 'is_main_airport' => 0],
            'FCO' => ['city' => 'Rome', 'continent' => 'Europe', 'is_main_airport' => 1],
            'MXP' => ['city' => 'Milan', 'continent' => 'Europe', 'is_main_airport' => 1],
            'ZRH' => ['city' => 'Zurich', 'continent' => 'Europe', 'is_main_airport' => 1],
            'VIE' => ['city' => 'Vienna', 'continent' => 'Europe', 'is_main_airport' => 1],
            'CPH' => ['city' => 'Copenhagen', 'continent' => 'Europe', 'is_main_airport' => 1],
            'ARN' => ['city' => 'Stockholm', 'continent' => 'Europe', 'is_main_airport' => 1],
            'OSL' => ['city' => 'Oslo', 'continent' => 'Europe', 'is_main_airport' => 1],
            'HEL' => ['city' => 'Helsinki', 'continent' => 'Europe', 'is_main_airport' => 1],
            'IST' => ['city' => 'Istanbul', 'continent' => 'Europe', 'is_main_airport' => 1],
            'DXB' => ['city' => 'Dubai', 'continent' => 'Asia', 'is_main_airport' => 1],
            'AUH' => ['city' => 'Abu Dhabi', 'continent' => 'Asia', 'is_main_airport' => 1],
            'DOH' => ['city' => 'Doha', 'continent' => 'Asia', 'is_main_airport' => 1],
            'RUH' => ['city' => 'Riyadh', 'continent' => 'Asia', 'is_main_airport' => 1],
            'JED' => ['city' => 'Jeddah', 'continent' => 'Asia', 'is_main_airport' => 0],
            'DEL' => ['city' => 'Delhi', 'continent' => 'Asia', 'is_main_airport' => 1],
            'BOM' => ['city' => 'Mumbai', 'continent' => 'Asia', 'is_main_airport' => 1],
            'BLR' => ['city' => 'Bangalore', 'continent' => 'Asia', 'is_main_airport' => 0],
            'MAA' => ['city' => 'Chennai', 'continent' => 'Asia', 'is_main_airport' => 0],
            'CMB' => ['city' => 'Colombo', 'continent' => 'Asia', 'is_main_airport' => 1],
            'SIN' => ['city' => 'Singapore', 'continent' => 'Asia', 'is_main_airport' => 1],
            'KUL' => ['city' => 'Kuala Lumpur', 'continent' => 'Asia', 'is_main_airport' => 1],
            'BKK' => ['city' => 'Bangkok', 'continent' => 'Asia', 'is_main_airport' => 1],
            'HKG' => ['city' => 'Hong Kong', 'continent' => 'Asia', 'is_main_airport' => 1],
            'NRT' => ['city' => 'Tokyo', 'continent' => 'Asia', 'is_main_airport' => 1],
            'HND' => ['city' => 'Tokyo', 'continent' => 'Asia', 'is_main_airport' => 0],
            'ICN' => ['city' => 'Seoul', 'continent' => 'Asia', 'is_main_airport' => 1],
            'PEK' => ['city' => 'Beijing', 'continent' => 'Asia', 'is_main_airport' => 1],
            'SHA' => ['city' => 'Shanghai', 'continent' => 'Asia', 'is_main_airport' => 1],
            'JFK' => ['city' => 'New York', 'continent' => 'North America', 'is_main_airport' => 1],
            'LAX' => ['city' => 'Los Angeles', 'continent' => 'North America', 'is_main_airport' => 1],
            'ORD' => ['city' => 'Chicago', 'continent' => 'North America', 'is_main_airport' => 1],
            'DFW' => ['city' => 'Dallas', 'continent' => 'North America', 'is_main_airport' => 1],
            'MIA' => ['city' => 'Miami', 'continent' => 'North America', 'is_main_airport' => 1],
            'SFO' => ['city' => 'San Francisco', 'continent' => 'North America', 'is_main_airport' => 1],
            'GRU' => ['city' => 'São Paulo', 'continent' => 'South America', 'is_main_airport' => 1],
            'EZE' => ['city' => 'Buenos Aires', 'continent' => 'South America', 'is_main_airport' => 1],
            'JNB' => ['city' => 'Johannesburg', 'continent' => 'Africa', 'is_main_airport' => 1],
            'CPT' => ['city' => 'Cape Town', 'continent' => 'Africa', 'is_main_airport' => 0],
            'SYD' => ['city' => 'Sydney', 'continent' => 'Australia', 'is_main_airport' => 1],
            'MEL' => ['city' => 'Melbourne', 'continent' => 'Australia', 'is_main_airport' => 1],
            'PER' => ['city' => 'Perth', 'continent' => 'Australia', 'is_main_airport' => 1],
        ];

        foreach ($airportDetails as $iataCode => $details) {

            $airport = DB::table('airports')
                ->where('iata_code', $iataCode)
                ->first();

            if (!$airport) {
                continue;
            }

            DB::table('airports')->updateOrInsert(
                ['id' => $airport->id],
                [
                    'city'            => $details['city'],
                    'continent'       => $details['continent'],
                    'is_main_airport' => $details['is_main_airport'],
                    'created_at'      => now(),
                    'updated_at'      => now(),
                ]
            );
        }
    }
}
