<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingControllers\FlightBookingController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AirLineController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\BusinessController;
use App\Http\Controllers\SettingsControllers\SettingsController;
use App\Http\Controllers\ModuleControllers\ModuleController;
use App\Http\Controllers\WalletControllers\WalletController;
use App\Http\Controllers\AdminControllers\SubAgentProfileController;
use App\Http\Controllers\BookmarkedFlightController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

Route::get('/', function () {
    // return Inertia::render('Welcome', [
    //     'canLogin' => Route::has('login'),
    //     'canRegister' => Route::has('register'),
    //     'laravelVersion' => Application::VERSION,
    //     'phpVersion' => PHP_VERSION,
    // ]);
    return Auth::check()
        ? redirect()->route('dashboard.view')
        : redirect()->route('login');
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard', [
        'authUser' => Auth::user(),
    ]);
})->name('dashboard.view');

Route::middleware('auth')->group(function () {

    // Flight Bookmark Routes
    Route::get('/bookmarks', [BookmarkedFlightController::class, 'index'])->name('bookmarks.index');
    Route::post('/bookmarks', [BookmarkedFlightController::class, 'store'])->name('bookmarks.store');
    Route::delete('/bookmarks/{id}', [BookmarkedFlightController::class, 'destroy'])->name('bookmarks.destroy');

    //Flights tab routes
    Route::get('/flights', [FlightBookingController::class, 'index'])
        ->name('flights.search');

    Route::get('/flights/airports/search', [FlightBookingController::class, 'airportsSearch'])
        ->name('airports.search');

    Route::get('/flights/search', [FlightBookingController::class, 'index'])
        ->name('flights.search');

//        Route::post('/flights/search', [FlightBookingController::class, 'searchFlights'])
//        ->name('search.flights');

    Route::post('/flights/search', [FlightBookingController::class, 'newSearch'])
        ->name('search.flights');

    Route::get('/flights/booking/confirm', [FlightBookingController::class, 'bookingConfirm'])
        ->name('booking.confirm');

    Route::post('/flights/booking/create/pnr', [FlightBookingController::class, 'createPNR'])
        ->name('booking.create.pnr');

    Route::post('/flights/fetch-pricing', [FlightBookingController::class, 'fetchFlightPricing'])
        ->name('flights.fetch-pricing');

    Route::post('/flights/booking/send-otp', [FlightBookingController::class, 'sendOtp'])
        ->name('booking.send.otp');

    Route::post('/flights/booking/get/ticket', [FlightBookingController::class, 'getTicket'])
        ->name('booking.get.ticket');

    Route::get('/flights/booking/get/ticket', [FlightBookingController::class, 'getTicket'])
        ->name('booking.get.ticket');

    Route::delete('/flights/booking/{pnr}', [FlightBookingController::class, 'delete'])
        ->name('flight.booking.delete');

    //Bookings tab routes
    Route::get('/bookings/sub-agent-booking', [BookingController::class, 'index'])
        ->name('booking.list');

    Route::delete('/bookings/{pnr}', [BookingController::class, 'destroy'])
        ->name('booking.destroy');

    Route::post('/bookings/booked-data', [FlightBookingController::class, 'bookedData'])
        ->name('booking.view');

    Route::get('/bookings/process/payment/{id}', [BookingController::class, 'processToPayments'])->name('process.payment');

    //Roles tab routes
    Route::get('/roles', [RoleController::class, 'index'])
        ->name('roles.list');

    Route::get('/roles/create', [RoleController::class, 'create'])
        ->name('role.create');

    Route::post('/roles/store', [RoleController::class, 'store'])
        ->name('role.store');

    Route::get('/roles/{role}', [RoleController::class, 'edit'])
        ->name('role.edit');

    Route::put('/roles/{role}/edit', [RoleController::class, 'update'])
        ->name('role.update');

    Route::delete('/settings/role/{id}', [RoleController::class, 'destroy'])
        ->name('role.delete');

    //Users tab routes
    Route::get('/users', [SettingsController::class, 'getUsers'])
        ->name('user.list');

    Route::get('/users/create', [SettingsController::class, 'addUser'])
        ->name('user.create');

    Route::post('/users/store', [RegisteredUserController::class, 'store'])
        ->name('user.store');

    //Profile tab routes
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

    //Settings tab routes
    Route::get('/settings', [SettingsController::class, 'viewSettings'])
        ->name('settings.show');

    Route::get('/wallets/wallet-balance', [WalletController::class, 'walletBalance'])
        ->name('wallet.transactions');

    Route::get('/wallets/upload-reciept', [WalletController::class, 'uploadReciept'])
        ->name('wallet.create');

    Route::post('/wallet/submit-receipt', [WalletController::class, 'submitReceipt'])
        ->name('wallet.store');

    Route::get('/wallets/acknowledge-payment', [WalletController::class, 'acknowledgePayment'])
        ->name('wallet.payments');

    Route::post('/wallets/acknowledge-payment/approve', [WalletController::class, 'acknowledgePaymentApprove'])
        ->name('wallet.approve');

    //Modules tab routes
    Route::get('/modules', [ModuleController::class, 'index'])
        ->name('modules.list');

    //Airlines tab
    Route::get('/airlines/export', [AirLineController::class, 'index'])
        ->name('airlines.list');

    Route::get('/airlines/{airline}/edit', [AirLineController::class, 'edit'])
        ->name('airlines.edit');

    Route::put('/airlines/{airline}', [AirLineController::class, 'update'])
        ->name('airlines.update');

    Route::post('/airlines', [AirLineController::class, 'store'])
        ->name('airlines.store');

    Route::delete('/airlines/{airline}', [AirLineController::class, 'destroy'])
        ->middleware('permission:airlines,destroy')
        ->name('airlines.destroy');

    //Agents tab
    Route::resource('agents', BusinessController::class);

    Route::get('/sub-agent/create', [BusinessController::class, 'addSubAgent'])
        ->name('sub-agent.create');

    Route::post('/sub-agent/store', [BusinessController::class, 'storeSubAgent'])
        ->name('sub-agent.store');

    Route::post('/update-agent-markup', [BusinessController::class, 'updateAgentMarkup'])
        ->name('sub-agent.markup');

    //Sub Agents
    Route::post('/sub-agent/profile', [SubAgentProfileController::class, 'index'])->name('sub-agent.profile.view');
    Route::get('/sub-agents/{id}/users', [SubAgentProfileController::class, 'users'])->name('sub-agents.users');
    Route::post('/sub-agent-profile/user/store', [SubAgentProfileController::class, 'store'])->name('sub-agent.profile.user.store');
    Route::post('/sub-agent-profile/markup', [SubAgentProfileController::class, 'update'])->name('sub-agent-profile.markup');


    //Show privet folder images
    Route::get('/get-image/{filePath}', [WalletController::class, 'getImage'])
        ->where('filePath', '.*')
        ->name('image.payment.slip');

    // Passenger Routes
    Route::get('/passengers/search', [App\Http\Controllers\PassengerController::class, 'search'])
        ->name('passengers.search');

    // Quotation PDF
    Route::post('/flights/quotation/pdf', [App\Http\Controllers\BookingControllers\QuotationController::class, 'generatePdf'])
        ->name('flights.quotation.pdf');



});


require __DIR__ . '/auth.php';

use App\Http\Controllers\AmadeusTestController;

Route::get('/test-amadeus', [AmadeusTestController::class, 'testConnection']);
