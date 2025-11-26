@extends('layouts.app')

@section('title', 'Driver Earnings')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <div>
                    <h5 class="card-title mb-0">
                        <i class="fas fa-wallet me-2"></i> Driver Earnings
                    </h5>
                    <small class="text-muted">
                        {{ $driver->name ?? 'Driver' }} &middot; Total completed trips: {{ $bookings->count() }}
                    </small>
                </div>
                <a href="{{ route('driver.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-arrow-left me-1"></i> Back to Dashboard
                </a>
            </div>

            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="border rounded p-3 bg-light">
                            <div class="text-muted small">Total Earnings</div>
                            <h4 class="mb-0 text-success">₱{{ number_format($totalEarnings, 2) }}</h4>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3 mb-md-0">
                        <div class="border rounded p-3">
                            <div class="text-muted small">Completed Rides</div>
                            <h5 class="mb-0">{{ $bookings->count() }}</h5>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="border rounded p-3">
                            <div class="text-muted small">Average Fare</div>
                            <h5 class="mb-0">
                                @if($bookings->count() > 0)
                                    ₱{{ number_format($totalEarnings / $bookings->count(), 2) }}
                                @else
                                    ₱0.00
                                @endif
                            </h5>
                        </div>
                    </div>
                </div>

                @if($bookings->isEmpty())
                    <div class="text-center py-5">
                        <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No completed rides yet</h6>
                        <p class="text-muted small mb-0">
                            Once you complete rides, they will show up here with their corresponding earnings.
                        </p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-striped align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Passenger</th>
                                    <th>Pickup</th>
                                    <th>Destination</th>
                                    <th class="text-end">Distance (km)</th>
                                    <th class="text-end">Fare (₱)</th>
                                    <th>Completed At</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bookings as $index => $booking)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $booking->passenger->name ?? 'Passenger' }}</td>
                                        <td>{{ $booking->pickup_address ?? 'N/A' }}</td>
                                        <td>{{ $booking->destination_address ?? 'N/A' }}</td>
                                        <td class="text-end">
                                            {{ $booking->distance_km ? number_format($booking->distance_km, 1) : '—' }}
                                        </td>
                                        <td class="text-end">
                                            ₱{{ number_format($booking->total_fare, 2) }}
                                        </td>
                                        <td>
                                            {{ optional($booking->updated_at ?? $booking->created_at)->format('Y-m-d H:i') }}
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
