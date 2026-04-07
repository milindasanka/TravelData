<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AmadeusService;

class AmadeusTestController extends Controller
{
    public function testConnection(AmadeusService $amadeus)
    {
        try {
            $client = $amadeus->getClient();

            // Just check the object initializes — no real request yet
            return response()->json([
                'status' => 'success',
                'message' => 'Amadeus client initialized',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }
}
