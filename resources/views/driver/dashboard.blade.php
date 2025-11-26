@extends('layouts.app')

@section('title', 'Driver Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-8">
        <h2 class="mb-1">
            <i class="fas fa-car-side me-2"></i>
            Welcome, {{ $driver->name }}
        </h2>
        <p class="text-muted mb-0">
            Here are the bookings assigned to you and their current status.
        </p>
    </div>

    {{-- ONLINE / OFFLINE STATUS + TOGGLE BUTTON --}}
    <div class="col-md-4 text-md-end mt-3 mt-md-0">
        <div class="d-inline-flex align-items-center gap-2">
            <span class="small text-muted">Status:</span>
            @if($driver->is_online)
                <span class="badge bg-success">
                    <i class="fas fa-circle me-1"></i> Online
                </span>
            @else
                <span class="badge bg-secondary">
                    <i class="fas fa-circle me-1"></i> Offline
                </span>
            @endif

            <form method="POST" action="{{ route('driver.update_availability') }}" class="d-inline">
                @csrf
                <input type="hidden" name="is_online" value="{{ $driver->is_online ? 0 : 1 }}">
                <button type="submit"
                        class="btn btn-sm {{ $driver->is_online ? 'btn-outline-danger' : 'btn-success' }}">
                    @if($driver->is_online)
                        <i class="fas fa-toggle-off me-1"></i> Go Offline
                    @else
                        <i class="fas fa-toggle-on me-1"></i> Go Online
                    @endif
                </button>
            </form>
        </div>
        <div class="small text-muted mt-1">
            You only receive new bookings when you're <strong>Online</strong>.
        </div>
    </div>
</div>

{{-- SUMMARY CARDS --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase mb-1">Pending Bookings</div>
                    <div class="h4 mb-0">{{ $pendingCount }}</div>
                    <small class="text-muted">Waiting for your action</small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-clock text-warning fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase mb-1">Completed Trips</div>
                    <div class="h4 mb-0">{{ $completedCount }}</div>
                    <small class="text-muted">All time</small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-flag-checkered text-success fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small text-uppercase mb-1">Total Earnings</div>
                    <div class="h4 mb-0">₱{{ number_format($totalEarnings, 2) }}</div>
                    <small class="text-muted">From completed trips</small>
                </div>
                <div class="rounded-circle bg-light p-3">
                    <i class="fas fa-wallet text-primary fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- AVAILABILITY SCHEDULE SECTION --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-calendar-alt me-1 text-info"></i> My Availability Schedule</strong>
            <span class="badge bg-info ms-2">{{ $availabilitySchedules->count() }}</span>
        </div>
        <div>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#availabilityModal">
                <i class="fas fa-plus me-1"></i> Add Schedule
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        @if ($availabilitySchedules->isEmpty())
            <div class="text-center py-4 text-muted">
                <i class="fas fa-calendar-plus fa-2x mb-2"></i>
                <div class="fw-semibold">No Availability Set</div>
                <div class="small">Set your availability schedule so passengers know when you're available.</div>
                <button class="btn btn-primary mt-2" data-bs-toggle="modal" data-bs-target="#availabilityModal">
                    <i class="fas fa-plus me-1"></i> Set Your First Schedule
                </button>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Type</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($availabilitySchedules as $schedule)
                            <tr class="{{ $schedule->is_active_now ? 'table-success' : '' }}">
                                <td>
                                    <div class="fw-semibold">{{ $schedule->available_date->format('M d, Y') }}</div>
                                    <div class="small text-muted">{{ $schedule->available_date->format('l') }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $schedule->time_range }}</div>
                                    @if($schedule->is_active_now)
                                        <span class="badge bg-success small">Active Now</span>
                                    @endif
                                </td>
                                <td>
                                    @if($schedule->is_recurring)
                                        <span class="badge bg-info">Recurring</span>
                                        <div class="small text-muted">{{ ucfirst($schedule->recurring_pattern) }}</div>
                                    @else
                                        <span class="badge bg-secondary">One-time</span>
                                    @endif
                                </td>
                                <td>
                                    @if($schedule->is_available)
                                        <span class="badge bg-success">Available</span>
                                    @else
                                        <span class="badge bg-danger">Unavailable</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm">
                                        <form action="{{ route('driver.availability.update-status', $schedule->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="is_available" value="{{ $schedule->is_available ? 0 : 1 }}">
                                            <button type="submit" class="btn btn-sm {{ $schedule->is_available ? 'btn-warning' : 'btn-success' }}">
                                                {{ $schedule->is_available ? 'Mark Unavailable' : 'Mark Available' }}
                                            </button>
                                        </form>
                                        <form action="{{ route('driver.availability.destroy', $schedule->id) }}" 
                                              method="POST" 
                                              class="d-inline ms-1"
                                              onsubmit="return confirm('Delete this availability schedule?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- PENDING BOOKINGS TABLE --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-clock me-1 text-warning"></i> Pending Bookings For You</strong>
            <span class="badge bg-warning text-dark ms-2">{{ $pendingBookings->count() }}</span>
        </div>
        <small class="text-muted d-none d-md-inline">Passengers who booked you and are waiting</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th class="text-center">Distance (km)</th>
                        <th class="text-end">Fare</th>
                        <th style="width:160px;" class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingBookings as $booking)
                        <tr>
                            <td class="text-muted">#{{ $booking->id }}</td>
                            <td>
                                {{ optional($booking->passenger)->name ?? 'Unknown' }}
                                <div class="small text-muted">
                                    {{ optional($booking->passenger)->phone }}
                                </div>
                            </td>
                            <td>{{ $booking->pickup_address ?? 'Current location' }}</td>
                            <td>{{ $booking->destination_address ?? '—' }}</td>
                            <td class="text-center">
                                {{ $booking->distance ? number_format($booking->distance, 1) : '—' }}
                            </td>
                            <td class="text-end">₱{{ number_format($booking->fare, 2) }}</td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <form action="{{ route('driver.confirm_ride', $booking->id) }}"
                                          method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check"></i> Accept
                                        </button>
                                    </form>
                                    <form action="{{ route('driver.decline_ride', $booking->id) }}"
                                          method="POST" class="d-inline ms-1"
                                          onsubmit="return confirm('Decline this booking?');">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-danger">
                                            <i class="fas fa-times"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No pending bookings assigned to you right now.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- ACTIVE BOOKINGS --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-route me-1 text-primary"></i> Active / In-Progress</strong>
        </div>
        <small class="text-muted d-none d-md-inline">Accepted or ongoing rides</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th class="text-end">Fare</th>
                        <th style="width:130px;" class="text-center">Status</th>
                        <th style="width:130px;" class="text-center">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeBookings as $booking)
                        <tr>
                            <td class="text-muted">#{{ $booking->id }}</td>
                            <td>{{ optional($booking->passenger)->name ?? 'Unknown' }}</td>
                            <td>{{ $booking->pickup_address ?? 'Current location' }}</td>
                            <td>{{ $booking->destination_address ?? '—' }}</td>
                            <td class="text-end">₱{{ number_format($booking->fare, 2) }}</td>
                            <td class="text-center">
                                @if($booking->status === 'accepted')
                                    <span class="badge bg-info text-dark">Accepted</span>
                                @elseif($booking->status === 'ongoing')
                                    <span class="badge bg-primary">On-going</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('driver.complete_ride', $booking->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Mark this ride as completed?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-flag-checkered"></i> Complete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No active rides at the moment.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- RECENT HISTORY --}}
<div class="card mb-4 shadow-sm border-0">
    <div class="card-header d-flex justify-content-between align-items-center">
        <div>
            <strong><i class="fas fa-history me-1 text-muted"></i> Recent Trips</strong>
        </div>
        <small class="text-muted d-none d-md-inline">Last 10 completed/cancelled rides</small>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:70px;">ID</th>
                        <th>Passenger</th>
                        <th>Pickup</th>
                        <th>Destination</th>
                        <th class="text-end">Fare</th>
                        <th style="width:130px;" class="text-center">Status</th>
                        <th style="width:170px;">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td class="text-muted">#{{ $booking->id }}</td>
                            <td>{{ optional($booking->passenger)->name ?? 'Unknown' }}</td>
                            <td>{{ $booking->pickup_address ?? 'Current location' }}</td>
                            <td>{{ $booking->destination_address ?? '—' }}</td>
                            <td class="text-end">₱{{ number_format($booking->fare, 2) }}</td>
                            <td class="text-center">
                                @if($booking->status === 'completed')
                                    <span class="badge bg-success">Completed</span>
                                @elseif($booking->status === 'cancelled')
                                    <span class="badge bg-danger">Cancelled</span>
                                @else
                                    <span class="badge bg-secondary">{{ ucfirst($booking->status) }}</span>
                                @endif
                            </td>
                            <td>{{ $booking->created_at->format('M d, Y h:i A') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No recent trips yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- AVAILABILITY MODAL --}}
<div class="modal fade" id="availabilityModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-calendar-plus me-2"></i>Set Your Availability Schedule
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('driver.availability.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <p class="text-muted small mb-3">Set when you're available to accept rides. Passengers will see this information.</p>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Date <span class="text-danger">*</span></label>
                                <input type="date" class="form-control" name="available_date" 
                                       min="{{ now()->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Time Range <span class="text-danger">*</span></label>
                                <div class="row">
                                    <div class="col-6">
                                        <input type="time" class="form-control" name="start_time" required>
                                    </div>
                                    <div class="col-6">
                                        <input type="time" class="form-control" name="end_time" required>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label">Schedule Type</label>
                                <select class="form-select" name="is_recurring" id="scheduleType">
                                    <option value="0">One-time</option>
                                    <option value="1">Recurring</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3" id="recurringPattern" style="display: none;">
                                <label class="form-label">Recurring Pattern</label>
                                <select class="form-select" name="recurring_pattern">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Notes (Optional)</label>
                        <textarea class="form-control" name="notes" rows="2" 
                                  placeholder="E.g.: Morning shift, Evening availability, Weekend hours..."></textarea>
                    </div>
                    
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_available" value="1" checked>
                        <label class="form-check-label">Mark as available (passengers can see this schedule)</label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide recurring pattern based on schedule type
    const scheduleType = document.getElementById('scheduleType');
    const recurringPattern = document.getElementById('recurringPattern');
    
    if (scheduleType && recurringPattern) {
        scheduleType.addEventListener('change', function() {
            if (this.value === '1') {
                recurringPattern.style.display = 'block';
            } else {
                recurringPattern.style.display = 'none';
            }
        });
    }
    
    // Set default times
    const now = new Date();
    const startTime = document.querySelector('input[name="start_time"]');
    const endTime = document.querySelector('input[name="end_time"]');
    
    if (startTime && endTime) {
        // Set default start time to next hour
        const nextHour = new Date(now.getTime() + 60 * 60 * 1000);
        startTime.value = nextHour.toTimeString().substring(0, 5);
        
        // Set default end time to 2 hours after start
        const endHour = new Date(nextHour.getTime() + 2 * 60 * 60 * 1000);
        endTime.value = endHour.toTimeString().substring(0, 5);
    }
});
</script>
@endpush