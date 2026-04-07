<?php

use App\Http\Controllers\AmadeusController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Health check endpoint
Route::get('/health', function () {
    return response()->json([
        'status' => 'healthy',
        'timestamp' => now()->toISOString(),
        'version' => '1.0.0'
    ]);
});

Route::post('/amadeus/mini-rules', [AmadeusController::class, 'miniRules']);
Route::post('/amadeus/cancel_pnr', [AmadeusController::class, 'cancel_pnr']);

Route::prefix('flights')->group(function () {
    Route::post('/search', [AmadeusController::class, 'search']);
    Route::get('/search', [AmadeusController::class, 'search']);
    Route::post('/pricing_rules', [AmadeusController::class, 'getFarePricingWithRules']);
    Route::get('/pricing_rules', [AmadeusController::class, 'getFarePricingWithRules']);
    Route::post('/createpnr', [AmadeusController::class, 'createPnr']);
    Route::post('/create-multi-segment-pnr', [AmadeusController::class, 'createMultiSegmentPnr']);
    Route::post('/pnr_retrieve', [AmadeusController::class, 'pnrRetrieve']);
    Route::post('/pnr_details', [AmadeusController::class, 'pnrDetails']);
    Route::post('/fare_price', [AmadeusController::class, 'Fare_PricePNRWithBookingClass']);
    Route::post('/createFormOfPayment', [AmadeusController::class, 'FOP_CreateFormOfPayment']);
    Route::post('/ticket_CreateTSTFromPricing', [AmadeusController::class, 'Ticket_CreateTSTFromPricing']);
    Route::post('/pnr_save', [AmadeusController::class, 'pnrSave']);

    Route::post('/issue_ticket', [AmadeusController::class, 'issueTicket']);


});

