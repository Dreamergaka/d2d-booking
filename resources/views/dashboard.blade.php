@extends('layouts.app')

@section('title', 'Passenger Dashboard')

@section('content')
<div class="row">
    <!-- Welcome Header -->
    <div class="col-12">
        <div class="card mb-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h3 class="card-title mb-1">Welcome, {{ Auth::user()->name }}!</h3>
                        <p class="text-muted mb-0">You have successfully logged in as a passenger.</p>
                    </div>
                    <div class="col-md-4 text-end">
                        <button class="btn btn-primary btn-lg" data-bs-toggle="modal" data-bs-target="#bookingModal">
                            <i class="fas fa-car me-2"></i>Book a Ride
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Book & Ride Section -->
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-map-marked-alt me-2"></i>Book & Ride</h5>
            </div>
            <div class="card-body">
                <p class="card-text">Request a new door-to-door ride with real-time fare calculation.</p>
                
                <!-- Quick Booking Info -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="location-item">
                            <strong><i class="fas fa-map-marker-alt text-success me-2"></i>Pickup</strong>
                            <p class="mb-0 text-muted small">Your current location</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="location-item">
                            <strong><i class="fas fa-flag text-danger me-2"></i>Destination</strong>
                            <p class="mb-0 text-muted small">Select on map when booking</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="row mt-3">
                    <div class="col-4 text-center">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-primary">₱40</h6>
                            <small class="text-muted">Base Fare</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-success">₱10/km</h6>
                            <small class="text-muted">Distance Rate</small>
                        </div>
                    </div>
                    <div class="col-4 text-center">
                        <div class="border rounded p-2">
                            <h6 class="mb-0 text-info">₱1/min</h6>
                            <small class="text-muted">Time Rate</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ride History Section -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-history me-2"></i>Ride History</h5>
            </div>
            <div class="card-body">
                <div class="text-center py-4">
                    <i class="fas fa-clock fa-3x text-muted mb-3"></i>
                    <h6 class="text-muted">Coming Soon</h6>
                    <p class="text-muted small">Your ride history will appear here once you start booking rides.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Your Information Section -->
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0"><i class="fas fa-user-circle me-2"></i>Your Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Name</label>
                    <p class="mb-2 fw-bold">{{ Auth::user()->name }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Email</label>
                    <p class="mb-2">{{ Auth::user()->email }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Phone</label>
                    <p class="mb-2">{{ Auth::user()->phone ?? '09622786539' }}</p>
                </div>
                
                <div class="mb-3">
                    <label class="form-label small text-muted mb-1">Risk Level</label>
                    <p class="mb-0">
                        <span class="risk-medium">Medium</span>
                    </p>
                </div>

                <div class="mt-4">
                    <button class="btn btn-outline-primary btn-sm w-100">
                        <i class="fas fa-edit me-1"></i>Edit Profile
                    </button>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="card mt-4">
            <div class="card-header">
                <h6 class="card-title mb-0"><i class="fas fa-bolt me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <button class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#bookingModal">
                        <i class="fas fa-car me-1"></i>Book Now
                    </button>
                    <button class="btn btn-outline-info btn-sm">
                        <i class="fas fa-question-circle me-1"></i>Help Center
                    </button>
                    <button class="btn btn-outline-warning btn-sm">
                        <i class="fas fa-cog me-1"></i>Settings
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional JavaScript for Dashboard -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Additional dashboard functionality can be added here
    
    // Example: Refresh booking button state
    const bookButton = document.querySelector('[data-bs-target="#bookingModal"]');
    bookButton.addEventListener('click', function() {
        console.log('Opening booking modal...');
    });
});
</script>
@endsection