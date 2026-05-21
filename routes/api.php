<?php
// routes/api.php
// All API routes used by the frontend JS (Fetch/Axios calls)
// Prefix: /api

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FlightController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\AircraftController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\UserController;

// ── Public ──────────────────────────────────────────────────
Route::post('/login',    [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/flights',   [FlightController::class, 'index']);     // trending / search
Route::get('/flights/{id}',    [FlightController::class, 'show']);  // get flight details (for booking)
Route::post('/flights/search', [FlightController::class, 'search']); // public search
Route::post('/bookings', [BookingController::class, 'store']); // allow guest bookings

// ── Authenticated (session or Sanctum token) ────────────────
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);
    Route::post('/change-password', [AuthController::class, 'changePassword']);

    // Bookings (customer)
    Route::get('/bookings/my',              [BookingController::class, 'myBookings']);
    Route::get('/my-transactions',          [BookingController::class, 'myTransactions']);
    Route::post('/bookings/{booking}/cancel',    [BookingController::class, 'cancel']);
    Route::post('/bookings/{booking}/modify',    [BookingController::class, 'modify']);

    // Payment
    Route::post('/bookings/{booking}/pay',       [BookingController::class, 'pay']);

    // E-Tickets
    Route::get('/bookings/{booking}/eticket',    [BookingController::class, 'eTicket']);

    // ── Admin & Staff only ────────────────────────────────────
    Route::middleware('role:admin,staff')->group(function () {
        Route::get('/bookings',                     [BookingController::class, 'index']);
        Route::post('/bookings/{booking}/assign-seats',  [BookingController::class, 'assignSeats']);
        Route::post('/bookings/{booking}/checkin',       [BookingController::class, 'checkIn']);
        Route::post('/bookings/{booking}/mark-paid',     [BookingController::class, 'markPaid']);

        Route::get('/schedules',  [ScheduleController::class, 'index']);
        Route::post('/schedules', [ScheduleController::class, 'store']);

        Route::get('/transactions',  [TransactionController::class, 'index']);
    });

    // ── Admin only ────────────────────────────────────────────
    Route::middleware('role:admin')->group(function () {
        Route::apiResource('/flights',  FlightController::class)->except(['index','show']);
        Route::apiResource('/aircraft', AircraftController::class);

        // Aircraft Maintenance
        Route::post('/aircraft/{aircraft}/maintenance/start', [AircraftController::class, 'startMaintenance']);
        Route::post('/aircraft/{aircraft}/maintenance/end', [AircraftController::class, 'endMaintenance']);

        Route::get('/users/staff', [UserController::class, 'getStaff']);
        Route::post('/users/staff', [UserController::class, 'createStaff']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);

        Route::post('/bookings/{booking}/confirm', [BookingController::class, 'confirm']);
        Route::post('/bookings/{booking}/refund',  [BookingController::class, 'refund']);
        Route::delete('/bookings/{booking}',       [BookingController::class, 'destroy']);

        Route::post('/flights/bulk-price', [FlightController::class, 'bulkPriceIncrease']);

        Route::get('/reports/summary', [TransactionController::class, 'summary']);
    });
});