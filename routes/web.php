<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PassengerController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\ArchiveController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/archive/{id}', [ArchiveController::class, 'show'])->name('archive.show'); 
Route::get('/', function () {
    return view('welcome');
});

// Driver availability routes
Route::prefix('driver')->name('driver.')->group(function () {
    // ... your existing driver routes ...
    
    // Availability routes
    Route::post('/availability', [DriverController::class, 'storeAvailability'])->name('availability.store');
    Route::delete('/availability/{id}', [DriverController::class, 'destroyAvailability'])->name('availability.destroy');
    Route::put('/availability/{id}/status', [DriverController::class, 'updateAvailabilityStatus'])->name('availability.update-status');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Additional auth routes
Route::post('/login-auth', [LoginController::class, 'login'])->name('login.auth');
Route::post('/register-auth', [RegisterController::class, 'register'])->name('register.auth');
Route::post('/booking', [BookingController::class, 'storeBooking'])->name('booking.store');
Route::get('/booking/history', [BookingController::class, 'bookingHistory'])->name('booking.history');

Route::get('/payment', [PaymentController::class, 'createPayment'])->name('payment.create');
Route::post('/payment/capture', [PaymentController::class, 'captureOrder'])->name('payment.capture');

/*
|--------------------------------------------------------------------------
| PAYPAL PAYMENT ROUTES - ADD THESE
|--------------------------------------------------------------------------
*/
Route::post('/paypal/create-order', [PaymentController::class, 'createOrder'])->name('paypal.create-order');
Route::post('/paypal/capture-order', [PaymentController::class, 'captureOrder'])->name('paypal.capture-order');
Route::get('/payment/status/{orderId}', [PaymentController::class, 'paymentStatus'])->name('payment.status');
Route::post('/paypal/webhook', [PaymentController::class, 'webhook'])->name('paypal.webhook');

// Success and Cancel Pages
Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/payment/cancel', [PaymentController::class, 'cancel'])->name('payment.cancel');

// Test Route for PayPal
Route::get('/payment-test', function() {
    return view('payment.test');
});

/*
|--------------------------------------------------------------------------
| Routes that require authentication
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {

    // MAIN DASHBOARD – redirect by role
    Route::get('/dashboard', function () {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'driver') {
            return redirect()->route('driver.dashboard');
        }

        // default passenger
        return redirect()->route('passenger.dashboard');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | PASSENGER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('passenger')
        ->name('passenger.')
        ->group(function () {
            Route::get('/dashboard', [PassengerController::class, 'dashboard'])->name('dashboard');
            Route::post('/calculate-fare', [PassengerController::class, 'calculateFare'])->name('calculate_fare');
            Route::post('/request-ride', [PassengerController::class, 'requestRide'])->name('request_ride');
            Route::get('/ride-status/{rideId}', [PassengerController::class, 'rideStatus'])->name('ride_status');

            Route::get('/booking', function () {
                return view('passenger.booking');
            })->name('booking');
        });

    /*
    |--------------------------------------------------------------------------
    | DRIVER ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('driver')
        ->name('driver.')
        ->group(function () {
            Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('dashboard');
            Route::post('/update-location', [DriverController::class, 'updateLocation'])->name('update_location');
            Route::post('/update-availability', [DriverController::class, 'updateAvailability'])->name('update_availability');
            Route::post('/confirm-ride/{rideId}', [DriverController::class, 'confirmRide'])->name('confirm_ride');
            Route::post('/decline-ride/{rideId}', [DriverController::class, 'declineRide'])->name('decline_ride');
            Route::post('/complete-ride/{rideId}', [DriverController::class, 'completeRide'])->name('complete_ride');
            Route::get('/rides', [DriverController::class, 'rideRequests'])->name('rides');
            Route::get('/earnings', [DriverController::class, 'earnings'])->name('earnings');
        });

    /*
    |--------------------------------------------------------------------------
    | ADMIN ROUTES
    |--------------------------------------------------------------------------
    */
    // In your admin routes group - keep as is, they're correct
    Route::prefix('admin')
        ->name('admin.')
        ->group(function () {
            // Dashboard
            Route::get('/dashboard', [UserManagementController::class, 'index'])->name('dashboard');
            
            // User Management
            Route::get('/users/{user}/edit', [UserManagementController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [UserManagementController::class, 'update'])->name('users.update');
            
            // Archive System Routes
            Route::post('/users/{user}/archive', [UserManagementController::class, 'archiveUser'])->name('users.archive');
            Route::delete('/users/{user}', [UserManagementController::class, 'destroy'])->name('users.destroy');
            
            // Archive Management
            Route::prefix('archive')->name('archive.')->group(function () {
                Route::get('/', [ArchiveController::class, 'index'])->name('index');
                Route::post('/{id}/restore', [ArchiveController::class, 'restore'])->name('restore');
                Route::delete('/{id}', [ArchiveController::class, 'permanentDelete'])->name('permanent-delete');
                Route::post('/cleanup', [ArchiveController::class, 'cleanupOldArchives'])->name('cleanup');
                
                // Bulk Actions
                Route::post('/bulk-restore', [ArchiveController::class, 'bulkRestore'])->name('bulk-restore');
                Route::delete('/bulk-delete', [ArchiveController::class, 'bulkDelete'])->name('bulk-delete');
            });
            
            // Bulk Archive for users
            Route::post('/users/bulk-archive', [UserManagementController::class, 'bulkArchive'])->name('users.bulk-archive');
        });

    /*
    |--------------------------------------------------------------------------
    | BOOKING ROUTES
    |--------------------------------------------------------------------------
    */
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::post('/booking-store', [BookingController::class, 'storeBooking'])->name('booking.store.alt');
    Route::get('/bookings/history', [BookingController::class, 'history'])->name('bookings.history');

    /*
    |--------------------------------------------------------------------------
    | ROUTE PARA SA PAGKUHA NG AVAILABLE DRIVERS
    |--------------------------------------------------------------------------
    */
    Route::get('/drivers/available', [DriverController::class, 'availableDrivers'])->name('drivers.available');

    /*
    |--------------------------------------------------------------------------
    | PAYMENT ROUTES (OLD)
    |--------------------------------------------------------------------------
    */
    Route::prefix('payment')->group(function () {
        Route::post('/process', [PaymentController::class, 'processPayment'])->name('payment.process');
        Route::get('/history', [PaymentController::class, 'paymentHistory'])->name('payment.history');
    });

    /*
    |--------------------------------------------------------------------------
    | PROFILE ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('profile')
        ->name('profile.')
        ->group(function () {
            Route::get('/', function () {
                return view('profile.edit');
            })->name('edit');

            Route::post('/update', function () {
                // profile update logic mo dito
            })->name('update');
        });
});

/*
|--------------------------------------------------------------------------
| FALLBACK 404 PAGE
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});