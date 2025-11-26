<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\User;
use App\Models\AvailabilitySchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    /**
     * Driver dashboard – show bookings assigned to this driver.
     */
    public function dashboard()
    {
        $driver = Auth::user();

        // Pending bookings na naka-assign sa driver na ito
        $pendingBookings = Booking::with('passenger')
            ->where('driver_id', $driver->id)
            ->where('status', 'pending')
            ->orderByDesc('created_at')
            ->get();

        // Accepted / ongoing rides
        $activeBookings = Booking::with('passenger')
            ->where('driver_id', $driver->id)
            ->whereIn('status', ['accepted', 'ongoing'])
            ->orderByDesc('created_at')
            ->get();

        // Recent completed/cancelled (history)
        $recentBookings = Booking::with('passenger')
            ->where('driver_id', $driver->id)
            ->whereIn('status', ['completed', 'cancelled'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        // Simple stats
        $completedCount = Booking::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->count();

        $pendingCount = $pendingBookings->count();

        $totalEarnings = Booking::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->sum('fare');

        // Availability schedules
        $availabilitySchedules = AvailabilitySchedule::where('user_id', $driver->id)
            ->where('available_date', '>=', now()->toDateString())
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get();

        return view('driver.dashboard', [
            'driver'          => $driver,
            'pendingBookings' => $pendingBookings,
            'activeBookings'  => $activeBookings,
            'recentBookings'  => $recentBookings,
            'completedCount'  => $completedCount,
            'pendingCount'    => $pendingCount,
            'totalEarnings'   => $totalEarnings,
            'availabilitySchedules' => $availabilitySchedules,
        ]);
    }

    /**
     * Store driver availability schedule
     */
    public function storeAvailability(Request $request)
    {
        $driver = Auth::user();

        // Siguraduhin na driver lang ang makakapag-set ng availability
        if (!$driver || $driver->role !== 'driver') {
            return redirect()->back()->with('error', 'Only drivers can set availability schedules.');
        }

        $request->validate([
            'available_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_time' => 'required|after:start_time',
            'is_recurring' => 'boolean',
            'recurring_pattern' => 'required_if:is_recurring,1',
            'notes' => 'nullable|string|max:500',
        ]);

        try {
            AvailabilitySchedule::create([
                'user_id' => $driver->id,
                'available_date' => $request->available_date,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
                'is_recurring' => $request->is_recurring ?? false,
                'recurring_pattern' => $request->recurring_pattern,
                'notes' => $request->notes,
                'is_available' => $request->has('is_available'),
            ]);

            return redirect()->back()->with('success', 'Availability schedule added successfully! Passengers can now see when you\'re available.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to add availability schedule: ' . $e->getMessage());
        }
    }

    /**
     * Delete driver availability schedule
     */
    public function destroyAvailability($id)
    {
        $driver = Auth::user();

        try {
            $schedule = AvailabilitySchedule::where('user_id', $driver->id)->findOrFail($id);
            $schedule->delete();

            return redirect()->back()->with('success', 'Availability schedule deleted successfully!');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to delete availability schedule: ' . $e->getMessage());
        }
    }

    /**
     * Update driver availability status
     */
    public function updateAvailabilityStatus(Request $request, $id)
    {
        $driver = Auth::user();

        try {
            $schedule = AvailabilitySchedule::where('user_id', $driver->id)->findOrFail($id);
            
            $request->validate([
                'is_available' => 'required|boolean',
            ]);

            $schedule->update([
                'is_available' => $request->is_available,
            ]);

            $status = $request->is_available ? 'available' : 'unavailable';

            return redirect()->back()->with('success', "Schedule marked as {$status}!");

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update schedule status: ' . $e->getMessage());
        }
    }

    public function updateLocation(Request $request)
    {
        // TODO: implement actual logic
        return response()->json(['success' => true]);
    }

    /**
     * ONLINE / OFFLINE TOGGLE NG DRIVER
     */
    public function updateAvailability(Request $request)
    {
        $request->validate([
            'is_online' => 'required|boolean',
        ]);

        $driver = Auth::user();
        $driver->is_online = $request->boolean('is_online');
        $driver->save();

        if ($request->expectsJson()) {
            return response()->json([
                'success'   => true,
                'is_online' => $driver->is_online,
            ]);
        }

        return back()->with(
            'success',
            'Status updated to ' . ($driver->is_online ? 'Online' : 'Offline') . '.'
        );
    }

    public function confirmRide($id)
    {
        $booking = Booking::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        $booking->status = 'accepted';
        $booking->save();

        return back()->with('success', 'Ride accepted.');
    }

    public function declineRide($id)
    {
        $booking = Booking::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        $booking->status = 'declined';
        $booking->save();

        return back()->with('success', 'Ride declined.');
    }

    public function completeRide($id)
    {
        $booking = Booking::where('id', $id)
            ->where('driver_id', Auth::id())
            ->firstOrFail();

        $booking->status = 'completed';
        $booking->save();

        return back()->with('success', 'Ride marked as completed.');
    }

    public function rideRequests()
    {
        return $this->dashboard();
    }

    public function earnings()
    {
        $driver = Auth::user();

        $completed = Booking::where('driver_id', $driver->id)
            ->where('status', 'completed')
            ->orderByDesc('created_at')
            ->get();

        $totalEarnings = $completed->sum('fare');

        return view('driver.earnings', compact('driver', 'completed', 'totalEarnings'));
    }

    /**
     * Ginagamit ng passenger side para kunin listahan ng available drivers.
     * Only drivers na ONLINE ang ibabalik.
     */
    public function availableDrivers(Request $request)
    {
        $drivers = User::where('role', 'driver')
            ->where('is_online', true)
            ->with(['availabilitySchedules' => function($query) {
                $query->where('available_date', '>=', now()->toDateString())
                      ->where('is_available', true)
                      ->orderBy('available_date')
                      ->orderBy('start_time');
            }])
            ->get()
            ->map(function($driver) {
                return [
                    'id' => $driver->id,
                    'name' => $driver->name,
                    'phone' => $driver->phone,
                    'vehicle_type' => $driver->vehicle_type,
                    'plate_number' => $driver->plate_number,
                    'current_lat' => $driver->current_lat,
                    'current_lng' => $driver->current_lng,
                    'availability_schedules' => $driver->availabilitySchedules->take(3),
                    'has_availability' => $driver->availabilitySchedules->count() > 0,
                ];
            });

        return response()->json([
            'drivers' => $drivers,
        ]);
    }

    /**
     * Get driver availability schedules for API
     */
    public function getAvailabilitySchedules()
    {
        $driver = Auth::user();

        $schedules = AvailabilitySchedule::where('user_id', $driver->id)
            ->where('available_date', '>=', now()->toDateString())
            ->orderBy('available_date')
            ->orderBy('start_time')
            ->get()
            ->map(function ($schedule) {
                return [
                    'id' => $schedule->id,
                    'date' => $schedule->available_date->format('Y-m-d'),
                    'date_display' => $schedule->available_date->format('M d, Y'),
                    'day' => $schedule->available_date->format('l'),
                    'start_time' => $schedule->start_time,
                    'end_time' => $schedule->end_time,
                    'time_range' => $schedule->time_range,
                    'is_recurring' => $schedule->is_recurring,
                    'recurring_pattern' => $schedule->recurring_pattern,
                    'is_available' => $schedule->is_available,
                    'is_active_now' => $schedule->is_active_now,
                    'notes' => $schedule->notes,
                ];
            });

        return response()->json([
            'success' => true,
            'schedules' => $schedules,
        ]);
    }
}