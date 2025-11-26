<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PassengerController extends Controller
{
    /**
     * Passenger dashboard – summary + ride history.
     */
    public function dashboard()
    {
        $user = Auth::user();

        // siguraduhin na passenger ang role
        if (!$user || $user->role !== 'passenger') {
            return redirect()->route('dashboard');
        }

        // ilan ang active / pending na rides niya
        $pendingCount = Booking::where('passenger_id', $user->id)
            ->whereIn('status', ['pending', 'accepted', 'in_progress'])
            ->count();

        // ilan ang completed rides niya
        $completedCount = Booking::where('passenger_id', $user->id)
            ->where('status', 'completed')
            ->count();

        // huling 10 rides (kahit anong status)
        $recentBookings = Booking::with('driver')
            ->where('passenger_id', $user->id)
            ->orderByDesc('created_at')
            ->take(10)
            ->get();

        return view('passenger.dashboard', [
            'user'           => $user,
            'pendingCount'   => $pendingCount,
            'completedCount' => $completedCount,
            'recentBookings' => $recentBookings,
        ]);
    }

    /**
     * Optional: simple fare calculator API (kung magamit mo pa sa AJAX).
     */
    public function calculateFare(Request $request)
    {
        $distanceKm  = (float) $request->input('distance_km', 0);
        $durationMin = (float) $request->input('duration_min', 0);

        $baseFare     = 40;
        $distanceFare = max($distanceKm * 10, 5);
        $timeFare     = max($durationMin * 1, 1);
        $serviceFee   = 10;
        $totalFare    = $baseFare + $distanceFare + $timeFare + $serviceFee;

        return response()->json([
            'success'       => true,
            'base_fare'     => $baseFare,
            'distance_fare' => $distanceFare,
            'time_fare'     => $timeFare,
            'service_fee'   => $serviceFee,
            'total_fare'    => $totalFare,
        ]);
    }

    /**
     * Legacy endpoint – pwede nang hindi gamitin
     * (gumagamit na tayo ng BookingController::store sa modal).
     */
    public function requestRide(Request $request)
    {
        return response()->json([
            'success' => false,
            'message' => 'Please use the booking modal to create rides.',
        ], 400);
    }

    /**
     * Ride status endpoint para sa polling (kung gagamitin mo).
     */
    public function rideStatus($id)
    {
        $booking = Booking::with('driver')
            ->where('passenger_id', Auth::id())
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'status'  => $booking->status,
            'driver'  => $booking->driver ? [
                'id'           => $booking->driver->id,
                'name'         => $booking->driver->name,
                'vehicle_type' => $booking->driver->vehicle_type,
                'plate_number' => $booking->driver->plate_number,
            ] : null,
        ]);
    }
}