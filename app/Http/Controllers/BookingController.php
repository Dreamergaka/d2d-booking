<?php

namespace App\Http\Controllers;

use App\Services\FirebaseAuthService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    protected $firebaseAuthService;

    public function __construct(FirebaseAuthService $firebaseAuthService)
    {
        $this->firebaseAuthService = $firebaseAuthService;
    }

    // Store booking data in Firestore
    public function storeBooking(Request $request)
    {
        $request->validate([
            'pickup_location' => 'required|string',
            'dropoff_location' => 'required|string',
            'amount' => 'required|numeric',
        ]);

        $user = session('user');  // Assuming user ID is stored in session

        // Prepare booking data
        $bookingData = [
            'pickup_location' => $request->pickup_location,
            'dropoff_location' => $request->dropoff_location,
            'amount' => $request->amount,
            'status' => 'pending',
            'created_at' => now(),
        ];

        // Store booking data in Firestore
        $this->firebaseAuthService->storeBookingData($user, $bookingData);

        return redirect()->route('booking.history');
    }

    // Retrieve booking history from Firestore
    public function bookingHistory(Request $request)
    {
        $user = session('user'); // Get logged-in user ID from session

        // Fetch filter parameters (if any)
        $filters = $request->all();

        // Fetch the bookings from Firestore based on filters
        $bookings = $this->firebaseAuthService->getBookingHistory($user);

        // Apply any filters (e.g., status, date range)
        if (isset($filters['status']) && $filters['status'] !== 'all') {
            $bookings = $bookings->where('status', $filters['status']);
        }

        if (isset($filters['date_from'])) {
            $bookings = $bookings->where('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $bookings = $bookings->where('created_at', '<=', $filters['date_to']);
        }

        // Return the view with the filtered bookings and filters
        return view('booking.history', compact('bookings', 'filters'));
    }
}
