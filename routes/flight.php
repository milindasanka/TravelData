<?php

use App\Http\Controllers\Flight\FlightBookingController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Flight Booking Routes
|--------------------------------------------------------------------------
|
| Routes for the isolated Flight Booking module.
| All routes are prefixed with /flight-booking and require auth.
|
*/

Route::middleware(['web', 'auth'])->prefix('flight-booking')->group(function () {

    // Pages
    Route::get('/', [FlightBookingController::class, 'index'])->name('flt.search');
    Route::get('/search', [FlightBookingController::class, 'index'])->name('flt.search.page');
    Route::post('/search', [FlightBookingController::class, 'search'])->name('flt.search.submit');

    Route::get('/passengers', [FlightBookingController::class, 'passengerDetails'])->name('flt.passengers');
    Route::post('/create-pnr', [FlightBookingController::class, 'createPNR'])->name('flt.create.pnr');

    Route::get('/booking/confirm', [FlightBookingController::class, 'bookingConfirm'])->name('flt.booking.confirm');
    Route::get('/pnr/manage', [FlightBookingController::class, 'pnrManage'])->name('flt.pnr.manage');
    Route::get('/bookings', [FlightBookingController::class, 'bookingHistory'])->name('flt.bookings');
    Route::get('/tickets', [FlightBookingController::class, 'ticketList'])->name('flt.tickets');

    // API-style JSON endpoints
    Route::post('/api/pricing-rules', [FlightBookingController::class, 'getPricingRules'])->name('flt.api.pricing');
    Route::post('/api/mini-rules', [FlightBookingController::class, 'getMiniRules'])->name('flt.api.minirules');
    Route::post('/api/retrieve-pnr', [FlightBookingController::class, 'retrievePNR'])->name('flt.api.retrieve');
    Route::post('/api/fare-price', [FlightBookingController::class, 'farePricePNR'])->name('flt.api.fareprice');
    Route::post('/api/issue-ticket', [FlightBookingController::class, 'issueTicket'])->name('flt.api.ticket');
    Route::post('/api/cancel-pnr', [FlightBookingController::class, 'cancelPNR'])->name('flt.api.cancel');
});
