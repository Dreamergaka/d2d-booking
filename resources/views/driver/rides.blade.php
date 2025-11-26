{{-- resources/views/driver/rides.blade.php --}}
@extends('layouts.app')

@section('title', 'Driver Ride Requests')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h3 class="card-title mb-0">
                        <i class="fas fa-route me-2"></i> Ride Requests
                    </h3>
                    <p class="text-muted mb-0 small">
                        All bookings assigned to you (pending, accepted, completed).
                    </p>
                </div>

                <a href="{{ route('driver.dashboard') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-tachometer-alt me-1"></i> Back to Dashboard
                </a>
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i> Bookings
                </h5>
            </div>

            <div class="card-body p-0">
                @if($bookings->isEmpty())
                    <div class="p-4 text-center text-muted">
                        <i class="fas fa-info-circle fa-2x mb-2"></i>
                        <p class="mb-0">No bookings yet.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Passenger</th>
                                    <th>Pickup</th>
                                    <th>Destination</th>
                                    <th>Fare</th>
                                    <th>Status</th>
                                    <th>Created</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $index => $booking)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            {{ $booking->passenger->name ?? 'N/A' }}<br>
                                            <small class="text-muted">
                                                {{ $booking->passenger->phone ?? $booking->passenger->email ?? '' }}
                                            </small>
                                        </td>
                                        <td>
                                            <small>
                                                Lat: {{ number_format($booking->pickup_lat, 4) }}<br>
                                                Lng: {{ number_format($booking->pickup_lng, 4) }}
                                            </small>
                                        </td>
                                        <td>
                                            <small>
                                                Lat: {{ number_format($booking->destination_lat, 4) }}<br>
                                                Lng: {{ number_format($booking->destination_lng, 4) }}
                                            </small>
                                        </td>
                                        <td>
                                            ₱{{ number_format($booking->total_fare, 2) }}<br>
                                            <small class="text-muted">
                                                {{ $booking->distance_km ? number_format($booking->distance_km, 1) . ' km' : '' }}
                                            </small>
                                        </td>
                                        <td>
                                            @php
                                                $status = $booking->status;
                                                $badge  = match($status) {
                                                    'pending'   => 'warning',
                                                    'accepted'  => 'primary',
                                                    'completed' => 'success',
                                                    'declined'  => 'danger',
                                                    default     => 'secondary',
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $badge }}">
                                                {{ ucfirst($status) }}
                                            </span>
                                        </td>
                                        <td>
                                            <small class="text-muted">
                                                {{ $booking->created_at->format('Y-m-d H:i') }}
                                            </small>
                                        </td>
                                        <td class="text-center">
                                            {{-- ACTION BUTTONS DEPEND ON STATUS --}}
                                            @if($booking->status === 'pending')
                                                <div class="d-flex justify-content-center gap-1">
                                                    <form action="{{ route('driver.confirm_ride', $booking) }}"
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-success">
                                                            <i class="fas fa-check"></i>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('driver.decline_ride', $booking) }}"
                                                          method="POST" class="d-inline">
                                                        @csrf
                                                        <button class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-times"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            @elseif($booking->status === 'accepted')
                                                <form action="{{ route('driver.complete_ride', $booking) }}"
                                                      method="POST" class="d-inline">
                                                    @csrf
                                                    <button class="btn btn-sm btn-primary">
                                                        <i class="fas fa-flag-checkered me-1"></i> Complete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-muted small">No actions</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
