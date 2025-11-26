@extends('layouts.app')

@section('title', 'Ride History')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="mb-3 d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-0">
                    <i class="fas fa-history"></i> Ride History
                </h3>
                <small class="text-muted">
                    View and filter all your past door-to-door bookings.
                </small>
            </div>

            <a href="{{ route('passenger.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Back to Dashboard
            </a>
        </div>

        {{-- FILTERS --}}
        <div class="card mb-3">
            <div class="card-body">
                <form action="{{ route('bookings.history') }}" method="GET" class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small mb-1">Status</label>
                        @php $currentStatus = $filters['status'] ?? 'all'; @endphp
                        <select name="status" class="form-select form-select-sm">
                            <option value="all" {{ $currentStatus === 'all' ? 'selected' : '' }}>All</option>
                            <option value="pending" {{ $currentStatus === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ $currentStatus === 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="completed" {{ $currentStatus === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $currentStatus === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small mb-1">From date</label>
                        <input type="date"
                               name="date_from"
                               value="{{ $filters['date_from'] ?? '' }}"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small mb-1">To date</label>
                        <input type="date"
                               name="date_to"
                               value="{{ $filters['date_to'] ?? '' }}"
                               class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3 text-md-end">
                        <button type="submit" class="btn btn-primary btn-sm me-1">
                            <i class="fas fa-filter me-1"></i>Filter
                        </button>
                        <a href="{{ route('bookings.history') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="fas fa-undo me-1"></i>Clear
                        </a>
                    </div>
                </form>
            </div>
        </div>

        {{-- HISTORY TABLE --}}
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="fas fa-list"></i> Your Bookings</span>
                <small class="text-muted">
                    Showing {{ $bookings->count() }} record(s)
                </small>
            </div>

            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Pickup</th>
                            <th>Destination</th>
                            <th>Distance</th>
                            <th>Fare</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($bookings as $index => $booking)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    {{ $booking->created_at->format('M d, Y') }}<br>
                                    <small class="text-muted">
                                        {{ $booking->created_at->format('h:i A') }}
                                    </small>
                                </td>
                                <td>
                                    @if($booking->pickup_lat && $booking->pickup_lng)
                                        <small class="text-muted">
                                            Lat {{ number_format($booking->pickup_lat, 4) }},
                                            Lng {{ number_format($booking->pickup_lng, 4) }}
                                        </small>
                                    @else
                                        <small class="text-muted">Current location</small>
                                    @endif
                                </td>
                                <td>
                                    <small class="text-muted">
                                        Lat {{ number_format($booking->destination_lat, 4) }},
                                        Lng {{ number_format($booking->destination_lng, 4) }}
                                    </small>
                                </td>
                                <td>
                                    @if($booking->distance_km)
                                        {{ number_format($booking->distance_km, 1) }} km<br>
                                        <small class="text-muted">
                                            {{ $booking->duration_min }} min
                                        </small>
                                    @else
                                        <small class="text-muted">N/A</small>
                                    @endif
                                </td>
                                <td>
                                    ₱{{ number_format($booking->total_fare, 2) }}<br>
                                    <small class="text-muted">
                                        Base: ₱{{ number_format($booking->base_fare, 0) }}
                                    </small>
                                </td>
                                <td>
                                    @php $status = strtolower($booking->status); @endphp

                                    @if($status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @elseif($status === 'accepted')
                                        <span class="badge bg-primary">Accepted</span>
                                    @elseif($status === 'cancelled')
                                        <span class="badge bg-danger">Cancelled</span>
                                    @elseif($status === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @else
                                        <span class="badge bg-secondary text-light">{{ ucfirst($status) }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">
                                    <i class="fas fa-info-circle text-muted mb-2" style="font-size: 1.5rem;"></i>
                                    <p class="mb-1">You don’t have any rides that match the selected filters.</p>
                                    <small class="text-muted">Try clearing the filters or book a new ride.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($bookings->count())
                <div class="card-footer text-end">
                    <small class="text-muted">
                        Filter: 
                        Status = <strong>{{ ucfirst($filters['status'] ?? 'all') }}</strong>
                        @if(!empty($filters['date_from']) || !empty($filters['date_to']))
                            &middot;
                            Date 
                            @if(!empty($filters['date_from']))
                                from <strong>{{ $filters['date_from'] }}</strong>
                            @endif
                            @if(!empty($filters['date_to']))
                                to <strong>{{ $filters['date_to'] }}</strong>
                            @endif
                        @endif
                    </small>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
