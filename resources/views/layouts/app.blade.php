<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Door-to-Door Booking System')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
    <!-- CSRF Token for AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- PayPal JS SDK (real) --}}
    <script src="https://www.paypal.com/sdk/js?client-id={{ config('paypal.client_id') }}&currency=PHP"></script>
    
    <style>
        :root {
            --brand-primary: #0065ff;
            --brand-primary-dark: #0048c4;
            --brand-secondary: #00c853;
            --brand-bg: #f4f7fb;
            --brand-card-border: #e3e9f2;
            --brand-text-muted: #6b7280;
        }

        * {
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            margin: 0;
            background:
                radial-gradient(circle at top left, #e3f2ff 0, transparent 60%),
                radial-gradient(circle at bottom right, #e1f6ed 0, transparent 55%),
                var(--brand-bg);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #111827;
        }

        /* ---------- NAVBAR / HEADER ---------- */
        .navbar {
            padding-left: 0;
            padding-right: 0;
            background: linear-gradient(90deg, var(--brand-primary) 0%, #0084ff 40%, #00b4ff 100%);
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.15);
        }

        .navbar .container-fluid {
            padding-left: 1.75rem;
            padding-right: 1.75rem;
        }

        .navbar-brand {
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            font-size: 1.05rem;
            color: #e5f0ff !important;
        }

        .navbar-logo {
            height: 72px;
            width: auto;
            margin-right: 12px;
            border-radius: 16px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            border: 2px solid rgba(255,255,255,0.4);
            background: #fff;
        }

        .navbar-nav .nav-link {
            font-weight: 500;
            font-size: 0.95rem;
        }

        .navbar-nav .nav-link i {
            margin-right: 4px;
        }

        .navbar-toggler {
            border-color: rgba(255,255,255,0.7);
        }

        .navbar-toggler-icon {
            filter: brightness(100);
        }

        /* ---------- PAGE WRAPPER ---------- */
        main {
            padding-top: 1.5rem;
            padding-bottom: 2rem;
        }

        .app-shell {
            max-width: 1200px;
            margin: 0 auto;
        }

        .page-title-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.25rem;
        }

        .page-title-bar h1,
        .page-title-bar h2,
        .page-title-bar h3 {
            margin: 0;
            font-size: 1.35rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: .45rem;
        }

        .page-title-bar h1 i,
        .page-title-bar h2 i {
            color: var(--brand-primary);
        }

        /* ---------- CARDS / PANELS ---------- */
        .card {
            box-shadow: 0 14px 35px rgba(15, 23, 42, 0.08);
            border-radius: 18px;
            border: 1px solid var(--brand-card-border);
            overflow: hidden;
            background-color: #ffffff;
        }

        .card-header {
            background: linear-gradient(90deg, #f9fafb 0%, #f3f4ff 100%);
            border-bottom: 1px solid rgba(148, 163, 184, 0.25);
            font-weight: 600;
            font-size: 0.95rem;
            padding-top: .8rem;
            padding-bottom: .8rem;
            display: flex;
            align-items: center;
            gap: .4rem;
        }

        .card-header i {
            color: var(--brand-primary);
        }

        .card-body {
            padding: 1.25rem 1.5rem 1.5rem 1.5rem;
        }

        /* ---------- AUTH LAYOUT ---------- */
        .auth-container {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 32px 0;
        }

        .auth-card {
            max-width: 480px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.9rem;
        }

        .form-control,
        .form-select {
            border-radius: 999px;
            border-color: #d1d5db;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 0.15rem rgba(37, 99, 235, 0.25);
        }

        .auth-link {
            color: var(--brand-primary);
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }

        .auth-link:hover {
            text-decoration: underline;
            color: var(--brand-primary-dark);
        }

        .driver-fields {
            transition: all 0.3s ease-in-out;
        }

        /* ---------- BOOKING MODAL / MAP ---------- */
        .booking-modal .modal-dialog {
            max-width: 980px;
        }

        .booking-modal .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 24px 55px rgba(15,23,42,0.35);
            overflow: hidden;
        }

        .booking-modal .modal-header {
            border-bottom: none;
            padding-bottom: .25rem;
        }

        .booking-modal .modal-title {
            font-weight: 700;
            font-size: 1.05rem;
        }

        .booking-steps {
            font-size: 0.8rem;
            color: var(--brand-text-muted);
        }

        .booking-field {
            margin-bottom: 14px;
        }

        .map-wrapper {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid #d4dbe8;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.20);
            margin-top: 6px;
            background: #f1f5f9;
        }

        .map-container {
            height: 360px;
            width: 100%;
        }

        #map {
            height: 100%;
            width: 100%;
        }

        .map-search {
            position: absolute;
            top: 12px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 600;
            width: 92%;
            max-width: 440px;
        }

        .map-search .input-group {
            border-radius: 999px;
            overflow: hidden;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.3);
        }

        .map-toolbar {
            position: absolute;
            top: 80px;
            left: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 500;
        }

        .map-toolbar button,
        .map-fab {
            border-radius: 999px;
            font-size: 0.8rem;
            padding: 4px 10px;
        }

        .map-fab {
            position: absolute;
            bottom: 12px;
            right: 12px;
            z-index: 500;
        }

        .map-hint {
            position: absolute;
            bottom: 12px;
            left: 12px;
            background: rgba(15, 23, 42, 0.92);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
            color: #e5e7eb;
            display: flex;
            align-items: center;
            gap: 6px;
            z-index: 500;
        }

        .map-hint i {
            color: #facc15;
        }

        .fare-summary {
            background: linear-gradient(180deg, #f9fafb 0%, #eef2ff 100%);
            padding: 15px;
            border-radius: 16px;
            margin-top: 10px;
            border: 1px solid #d1d5f0;
        }

        .fare-summary h6 {
            font-weight: 700;
            margin-bottom: 10px;
        }

        .fare-item {
            font-size: 0.85rem;
            margin-bottom: 4px;
            color: #111827;
        }

        .fare-total {
            border-top: 2px dashed rgba(55, 65, 81, 0.25);
            padding-top: 8px;
            margin-top: 10px;
            font-weight: 700;
            font-size: 0.95rem;
        }

        /* ---------- TOAST ALERTS ---------- */
        .alert-stack {
            position: fixed;
            top: 80px;
            right: 24px;
            z-index: 1080;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .alert-toast {
            min-width: 280px;
            max-width: 420px;
            border-radius: 14px;
            padding: 0.75rem 0.95rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            box-shadow: 0 16px 38px rgba(15, 23, 42, 0.35);
            color: #fff;
            animation: slideIn 0.25s ease-out;
        }

        .alert-toast .alert-icon {
            font-size: 1.35rem;
            margin-top: 2px;
        }

        .alert-toast .alert-body {
            flex: 1;
        }

        .alert-toast .alert-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }

        .alert-toast .alert-text {
            font-size: 0.85rem;
            margin: 0;
        }

        .alert-toast .btn-close {
            filter: invert(1);
            opacity: 0.9;
        }

        .alert-success-toast {
            background: linear-gradient(135deg, #16a34a, #22c55e);
        }

        .alert-error-toast {
            background: linear-gradient(135deg, #b91c1c, #ef4444);
        }

        .alert-warning-toast {
            background: linear-gradient(135deg, #f97316, #facc15);
            color: #111827;
        }

        .alert-warning-toast .btn-close {
            filter: none;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* ---------- PAYMENT MODAL ---------- */
        .paypal-badge {
            background-color: #003087;
            color: #fff;
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .paypal-badge i {
            font-size: 1rem;
        }

        #paypal-button-container {
            margin-top: 8px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-primary-dark) 100%);
            border-color: var(--brand-primary-dark);
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, var(--brand-primary-dark) 0%, #002f9e 100%);
            border-color: #002f9e;
        }

        .btn-outline-secondary {
            border-radius: 999px;
        }

        @media (max-width: 768px) {
            .map-container {
                height: 280px;
            }
        }

        /* ---------- DRIVER LIST (cards, no dropdown) ---------- */
        .driver-list {
            max-height: 245px;
            overflow-y: auto;
            border-radius: 16px;
            border: 1px solid #e5e7eb;
            padding: 6px;
            background: #f9fafb;
        }

        .driver-empty {
            padding: 10px 8px;
            font-size: 0.85rem;
            color: #6b7280;
        }

        .driver-card {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            padding: 8px 10px;
            margin-bottom: 6px;
            border-radius: 12px;
            background: #ffffff;
            border: 1px solid transparent;
            cursor: pointer;
            transition: all 0.16s ease-in-out;
        }

        .driver-card:last-child {
            margin-bottom: 2px;
        }

        .driver-card:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.18);
            transform: translateY(-1px);
        }

        .driver-card.selected {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 2px rgba(37,99,235,0.4);
            background: #eef2ff;
        }

        .driver-avatar {
            width: 36px;
            height: 36px;
            border-radius: 999px;
            background: linear-gradient(135deg,#2563eb,#22c55e);
            color:#fff;
            display:flex;
            align-items:center;
            justify-content:center;
            font-weight:600;
            font-size:0.9rem;
            flex-shrink:0;
        }

        .driver-main {
            flex: 1;
        }

        .driver-name {
            font-size: 0.9rem;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .driver-meta {
            font-size: 0.78rem;
            color: #4b5563;
        }

        .driver-meta span + span::before {
            content: "•";
            margin: 0 4px;
            color: #9ca3af;
        }

        .driver-rating {
            font-size: 0.8rem;
            color: #f59e0b;
        }

        .driver-rating i {
            margin-right: 2px;
        }
    </style>
    
    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="RIDOVA Logo" class="navbar-logo">
                <span>RIDOVA Transport</span>
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle pe-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                                <span class="badge bg-light text-dark ms-1">{{ ucfirst(Auth::user()->role) }}</span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li>
                                    <form method="POST" action="/logout" id="logout-form">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt"></i> Logout
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li class="nav-item">
                            <a class="nav-link pe-3" href="/login">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link pe-3" href="/register">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container app-shell">

            {{-- Fancy stacked toast-style alerts --}}
            @if(session('success') || session('error') || session('warning') || $errors->any())
                <div class="alert-stack">
                    @if(session('success'))
                        <div class="alert-toast alert-success-toast alert-dismissible fade show" role="alert">
                            <div class="alert-icon">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="alert-body">
                                <div class="alert-title">Success</div>
                                <p class="alert-text mb-0">
                                    {{ session('success') }}
                                </p>
                            </div>
                            <button type="button" class="btn-close" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert-toast alert-error-toast alert-dismissible fade show" role="alert">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-circle"></i>
                            </div>
                            <div class="alert-body">
                                <div class="alert-title">Error</div>
                                <p class="alert-text mb-0">
                                    {{ session('error') }}
                                </p>
                            </div>
                            <button type="button" class="btn-close" aria-label="Close"></button>
                        </div>
                    @endif

                    @if(session('warning'))
                        <div class="alert-toast alert-warning-toast alert-dismissible fade show" role="alert">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="alert-body">
                                <div class="alert-title">Warning</div>
                                <p class="alert-text mb-0">
                                    {{ session('warning') }}
                                </p>
                            </div>
                            <button type="button" class="btn-close" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert-toast alert-error-toast alert-dismissible fade show" role="alert">
                            <div class="alert-icon">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="alert-body">
                                <div class="alert-title">Form errors</div>
                                <ul class="alert-text mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Booking Modal Structure - IMPROVED MAP UI + DRIVER CARDS -->
    <div class="modal fade booking-modal" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="bookingModalLabel">
                            <i class="fas fa-route"></i> Book a Ride
                        </h5>
                        <div class="booking-steps">
                            <span class="fw-semibold">Step 1:</span> Search or tap on the map to pick your destination.
                            <span class="fw-semibold ms-2">Step 2:</span> Choose a driver and confirm.
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <form id="bookingForm">
                        <div class="row g-3">
                            <div class="col-12 col-md-4">
                                <div class="booking-field">
                                    <label for="pickupLocation" class="form-label">Pickup Location</label>
                                    <input type="text" class="form-control" id="pickupLocation" value="Your Current Location" readonly>
                                </div>
                                
                                <div class="booking-field">
                                    <label for="destination" class="form-label">Destination</label>
                                    <input type="text" class="form-control" id="destination" placeholder="Search or click on map" readonly>
                                </div>

                                <div class="fare-summary">
                                    <h6><i class="fas fa-receipt"></i> Fare Estimate</h6>

                                    <div class="fare-item d-flex justify-content-between">
                                        <span>Base Fare</span>
                                        <span id="baseFare">₱40.00</span>
                                    </div>

                                    <div class="fare-item d-flex justify-content-between">
                                        <span id="distanceLabel">Distance (0 km)</span>
                                        <span id="distanceFare">₱0.00</span>
                                    </div>

                                    <div class="fare-item d-flex justify-content-between">
                                        <span id="timeLabel">Time (0 min)</span>
                                        <span id="timeFare">₱0.00</span>
                                    </div>

                                    <div class="fare-item d-flex justify-content-between">
                                        <span>Service Fee</span>
                                        <span id="serviceFee">₱10.00</span>
                                    </div>

                                    <div class="fare-total d-flex justify-content-between align-items-center">
                                        <span>Total Estimate</span>
                                        <span id="totalFare">₱50.00</span>
                                    </div>
                                </div>

                                {{-- DRIVER CARD LIST --}}
                                <div class="booking-field mt-3">
                                    <label class="form-label">Choose Driver</label>
                                    <input type="hidden" id="driverId">
                                    <div id="driverList" class="driver-list">
                                        <div id="driverListEmpty" class="driver-empty">
                                            Select destination first to load drivers...
                                        </div>
                                    </div>
                                    <small id="driverListInfo" class="text-muted small d-block mt-1">
                                        Available drivers near you will appear here.
                                    </small>
                                </div>
                            </div>

                            <div class="col-12 col-md-8">
                                <div class="map-wrapper">
                                    <div class="map-search">
                                        <div class="input-group">
                                            <span class="input-group-text">
                                                <i class="fas fa-search"></i>
                                            </span>
                                            <input type="text" id="mapSearch" class="form-control" placeholder="Search place, street, or landmark">
                                            <button class="btn btn-primary" type="button" id="btnSearchPlace">
                                                Go
                                            </button>
                                        </div>
                                    </div>

                                    <div class="map-toolbar">
                                        <button type="button" class="btn btn-sm btn-light" id="btnZoomIn">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-light" id="btnZoomOut">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnMyLocation">
                                            <i class="fas fa-location-arrow"></i>
                                        </button>
                                    </div>

                                    <div class="map-container">
                                        <div id="map"></div>
                                    </div>

                                    <div class="map-hint">
                                        <i class="fas fa-hand-pointer"></i>
                                        <span>Tap or drag the pin to adjust your destination</span>
                                    </div>

                                    <button type="button" class="btn btn-primary map-fab" id="btnUseSelected">
                                        <i class="fas fa-check"></i> Use This Point
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="confirmBooking">
                        <i class="fas fa-check"></i> Confirm Booking
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- PAYMENT MODAL (REAL PAYPAL) --}}
    <div class="modal fade" id="paymentModal" tabindex="-1" aria-labelledby="paymentModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentModalLabel">
                        <i class="fas fa-credit-card"></i> Payment Method
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Please complete your payment via PayPal to finish the booking.</p>

                    <div class="border rounded p-3 mb-3 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="paypal-badge mb-1">
                                <i class="fab fa-paypal"></i>
                                <span>Pay with PayPal</span>
                            </div>
                            <div class="small text-muted">
                                You will be charged the estimated total fare using your PayPal account.
                            </div>
                        </div>
                        <div class="text-end fw-bold" id="paymentTotalLabel">
                            ₱0.00
                        </div>
                    </div>

                    <input type="hidden" id="paymentMethod" value="paypal">
                    <div id="paypal-button-container"></div>

                    <div class="alert alert-info small mt-3 mb-0">
                        This integration uses the official PayPal JavaScript SDK.
                        Use your live Client ID instead of sandbox for production.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <script>
        // CSRF Token setup for AJAX
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        
        // Global map variables
        let map = null;
        let userMarker = null;
        let destinationMarker = null;
        let selectedLatLng = null;
        let userLat = 14.5995; // Default Manila coordinates
        let userLng = 120.9842;
        let mapInitialized = false;

        // Driver selection (cards)
        let selectedDriverId = null;

        // PayPal vars
        let currentTotalFare = 0;
        let paypalButtonsInstance = null;

        function parsePeso(text) {
            return parseFloat(String(text).replace(/[^\d.]/g, "") || "0");
        }

        // Initialize map function
        function initMap(containerId = 'map') {
            if (mapInitialized && map) {
                map.setView([userLat, userLng], 14);
                setTimeout(() => map.invalidateSize(), 200);
                return;
            }

            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        userLat = position.coords.latitude;
                        userLng = position.coords.longitude;
                        setupMap(userLat, userLng, containerId);
                    },
                    function(error) {
                        console.error('Geolocation error:', error);
                        setupMap(userLat, userLng, containerId);
                    }
                );
            } else {
                setupMap(userLat, userLng, containerId);
            }
        }

        function setupMap(lat, lng, containerId) {
            map = L.map(containerId).setView([lat, lng], 14);
            
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);
            
            userMarker = L.marker([lat, lng], { title: 'Your current location' })
                .addTo(map)
                .bindPopup('Your Current Location')
                .openPopup();

            map.on('click', function(e) {
                setDestination(e.latlng, true);
            });

            bindMapButtons();

            mapInitialized = true;
        }

        function bindMapButtons() {
            const zoomInBtn = document.getElementById('btnZoomIn');
            const zoomOutBtn = document.getElementById('btnZoomOut');
            const myLocBtn  = document.getElementById('btnMyLocation');
            const useSelBtn = document.getElementById('btnUseSelected');
            const searchBtn = document.getElementById('btnSearchPlace');
            const searchInput = document.getElementById('mapSearch');

            if (zoomInBtn) zoomInBtn.onclick = () => map.zoomIn();
            if (zoomOutBtn) zoomOutBtn.onclick = () => map.zoomOut();
            if (myLocBtn) myLocBtn.onclick = () => {
                map.setView([userLat, userLng], 15);
                if (userMarker) userMarker.openPopup();
            };
            if (useSelBtn) useSelBtn.onclick = () => {
                if (!selectedLatLng) {
                    alert('Please select a destination on the map.');
                    return;
                }
                alert('Destination set! You can now confirm your booking.');
            };
            if (searchBtn) searchBtn.onclick = () => searchPlace();
            if (searchInput) {
                searchInput.onkeydown = (e) => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        searchPlace();
                    }
                };
            }
        }

        async function searchPlace() {
            const query = document.getElementById('mapSearch').value.trim();
            if (!query) return;

            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}&limit=1`;
                const res = await fetch(url, { headers: { 'Accept-Language': 'en' } });
                const data = await res.json();

                if (!data || !data.length) {
                    alert('No results found. Try a more specific place name.');
                    return;
                }

                const place = data[0];
                const lat = parseFloat(place.lat);
                const lon = parseFloat(place.lon);

                map.setView([lat, lon], 16);
                setDestination({ lat: lat, lng: lon }, false, place.display_name);
            } catch (e) {
                console.error(e);
                alert('Unable to search location right now. Please try again.');
            }
        }

        function setDestination(latlng, fromClick = false, label = null) {
            if (!map) return;

            if (destinationMarker) {
                map.removeLayer(destinationMarker);
            }
            
            destinationMarker = L.marker(latlng, {
                title: 'Destination',
                draggable: true
            }).addTo(map)
              .bindPopup('Selected Destination')
              .openPopup();
            
            destinationMarker.on('dragend', function(e) {
                const pos = e.target.getLatLng();
                updateDestinationInput(pos, null);
                calculateFare(pos);
                selectedLatLng = pos;
                loadAvailableDrivers();
            });

            selectedLatLng = latlng;
            updateDestinationInput(latlng, label);
            calculateFare(latlng);
            loadAvailableDrivers();
        }

        function updateDestinationInput(latlng, label) {
            const destInput = document.getElementById('destination');
            if (!destInput) return;

            if (label) {
                destInput.value = label;
            } else {
                destInput.value = `Lat ${latlng.lat.toFixed(4)}, Lng ${latlng.lng.toFixed(4)}`;
            }
        }

        function calculateFare(destination) {
            const distance = calculateDistance(userLat, userLng, destination.lat, destination.lng);
            const time = distance * 3; // Estimated time in minutes
            
            const baseFare = 40;
            const distanceFare = Math.max(distance * 10, 5);
            const timeFare = Math.max(time * 1, 1);
            const serviceFee = 10;
            const totalFare = baseFare + distanceFare + timeFare + serviceFee;

            currentTotalFare = totalFare;
            
            document.getElementById('baseFare').textContent = `₱${baseFare.toFixed(2)}`;
            document.getElementById('distanceFare').textContent = `₱${distanceFare.toFixed(2)}`;
            document.getElementById('timeFare').textContent = `₱${timeFare.toFixed(2)}`;
            document.getElementById('serviceFee').textContent = `₱${serviceFee.toFixed(2)}`;
            document.getElementById('totalFare').textContent = `₱${totalFare.toFixed(2)}`;
            document.getElementById('distanceLabel').textContent = `Distance (${distance.toFixed(1)} km)`;
            document.getElementById('timeLabel').textContent = `Time (${Math.round(time)} min)`;

            const paymentTotalLabel = document.getElementById('paymentTotalLabel');
            if (paymentTotalLabel) {
                paymentTotalLabel.textContent = `₱${totalFare.toFixed(2)}`;
            }
        }

        function calculateDistance(lat1, lng1, lat2, lng2) {
            return Math.sqrt(Math.pow(lat2 - lat1, 2) + Math.pow(lng2 - lng1, 2)) * 111;
        }

        // === DRIVER CARD LIST ===
        function clearDriverSelection() {
            selectedDriverId = null;
            const hiddenInput = document.getElementById('driverId');
            if (hiddenInput) hiddenInput.value = '';

            document.querySelectorAll('.driver-card.selected').forEach(card => {
                card.classList.remove('selected');
            });
        }

        function attachDriverCardClick(card, driver) {
            card.addEventListener('click', () => {
                clearDriverSelection();
                card.classList.add('selected');
                selectedDriverId = driver.id;
                const hiddenInput = document.getElementById('driverId');
                if (hiddenInput) hiddenInput.value = driver.id;
            });
        }

        // === LOAD AVAILABLE DRIVERS AFTER DESTINATION IS SET ===
        async function loadAvailableDrivers() {
            const list = document.getElementById('driverList');
            const info = document.getElementById('driverListInfo');

            if (!list) return;

            clearDriverSelection();

            if (!selectedLatLng) {
                list.innerHTML = '<div class="driver-empty">Select destination first to load drivers...</div>';
                if (info) info.textContent = 'Choose a destination to see nearby drivers.';
                return;
            }

            list.innerHTML = '<div class="driver-empty">Searching for available drivers near you...</div>';
            if (info) {
                info.textContent = 'Searching for available drivers near you...';
            }

            try {
                const url = "{{ route('drivers.available') }}" +
                    `?lat=${encodeURIComponent(userLat)}&lng=${encodeURIComponent(userLng)}`;

                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();
                const drivers = data.drivers || [];

                if (!drivers.length) {
                    list.innerHTML = '<div class="driver-empty">No available drivers right now.</div>';
                    if (info) {
                        info.textContent = 'No drivers are currently online. Please try again later.';
                    }
                    return;
                }

                list.innerHTML = '';

                drivers.forEach(d => {
                    const name = d.name || 'Driver';
                    const initials = name.split(' ').map(p => p[0]).join('').substring(0, 2).toUpperCase();
                    const vehicle = d.vehicle_type || 'Unknown vehicle';
                    const plate = d.plate_number ? `Plate: ${d.plate_number}` : null;
                    const distance = (d.distance_km !== null && d.distance_km !== undefined)
                        ? `${parseFloat(d.distance_km).toFixed(1)} km away`
                        : null;
                    const ratingValue = (d.rating ?? d.average_rating ?? null);
                    const ratingText = ratingValue ? `${parseFloat(ratingValue).toFixed(1)} / 5` : 'No rating';

                    const card = document.createElement('div');
                    card.className = 'driver-card';

                    card.innerHTML = `
                        <div class="driver-avatar">${initials}</div>
                        <div class="driver-main">
                            <div class="driver-name">${name}</div>
                            <div class="driver-meta">
                                <span>${vehicle}</span>
                                ${plate ? `<span>${plate}</span>` : ''}
                                ${distance ? `<span>${distance}</span>` : ''}
                            </div>
                            <div class="driver-rating mt-1">
                                <i class="fas fa-star"></i> ${ratingText}
                            </div>
                        </div>
                    `;

                    list.appendChild(card);
                    attachDriverCardClick(card, d);
                });

                if (info) {
                    info.textContent = `Found ${drivers.length} available driver(s). Tap a card to select.`;
                }
            } catch (e) {
                console.error(e);
                list.innerHTML = '<div class="driver-empty">Unable to load drivers. Please try again.</div>';
                if (info) {
                    info.textContent = 'Unable to load drivers. Please try again.';
                }
            }
        }

        async function createBooking() {
            if (!selectedLatLng) {
                alert('Please select a destination on the map');
                return;
            }

            if (!selectedDriverId) {
                alert('Please choose a driver before confirming your booking.');
                return;
            }

            const distanceLabel = document.getElementById('distanceLabel').textContent;
            const timeLabel     = document.getElementById('timeLabel').textContent;
            const destinationInput = document.getElementById('destination');
            const paymentMethodInput = document.getElementById('paymentMethod');

            const distanceMatch = distanceLabel.match(/([\d.]+)/);
            const timeMatch     = timeLabel.match(/([\d.]+)/);

            const payload = {
                pickup_lat:        userLat,
                pickup_lng:        userLng,
                destination_lat:   selectedLatLng.lat,
                destination_lng:   selectedLatLng.lng,
                distance_km:       distanceMatch ? parseFloat(distanceMatch[1]) : null,
                duration_min:      timeMatch ? parseFloat(timeMatch[1]) : null,
                destination_address: destinationInput ? destinationInput.value : '',
                base_fare:         parsePeso(document.getElementById('baseFare').textContent),
                distance_fare:     parsePeso(document.getElementById('distanceFare').textContent),
                time_fare:         parsePeso(document.getElementById('timeFare').textContent),
                service_fee:       parsePeso(document.getElementById('serviceFee').textContent),
                total_fare:        parsePeso(document.getElementById('totalFare').textContent),
                driver_id:         selectedDriverId,
                payment_method:    paymentMethodInput ? paymentMethodInput.value : 'paypal',
            };

            try {
                const res = await fetch("{{ route('bookings.store') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                let data = null;
                try {
                    data = await res.json();
                } catch (e) {
                    // ignore JSON parse error
                }

                if (!res.ok || !data) {
                    console.error('Booking error response:', res.status, data);
                    alert((data && data.message)
                        ? data.message
                        : 'Something went wrong while creating booking. Please try again.');
                    return;
                }

                if (data.success) {
                    alert('Booking created successfully!');

                    const bookingModal = document.getElementById('bookingModal');
                    const bookingInstance = bootstrap.Modal.getInstance(bookingModal);
                    if (bookingInstance) bookingInstance.hide();

                    const paymentModalEl = document.getElementById('paymentModal');
                    const paymentInstance = bootstrap.Modal.getInstance(paymentModalEl);
                    if (paymentInstance) paymentInstance.hide();

                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to create booking.');
                }
            } catch (e) {
                console.error(e);
                alert('Something went wrong while creating booking. Please try again.');
            }
        }

        function renderPaypalButtons() {
            const container = document.getElementById('paypal-button-container');
            if (!container || !window.paypal) {
                console.error('PayPal SDK not loaded or container missing');
                return;
            }

            container.innerHTML = '';

            const amount = currentTotalFare || parsePeso(document.getElementById('totalFare')?.textContent || '0');
            const valueStr = amount.toFixed(2);

            paypalButtonsInstance = paypal.Buttons({
                createOrder: function (data, actions) {
                    return actions.order.create({
                        purchase_units: [{
                            amount: {
                                value: valueStr,
                                currency_code: 'PHP',
                            }
                        }]
                    });
                },
                onApprove: function (data, actions) {
                    return actions.order.capture().then(function (details) {
                        console.log('PayPal payment approved by', details.payer.name.given_name);
                        createBooking();
                    });
                },
                onError: function (err) {
                    console.error('PayPal error', err);
                    alert('PayPal payment failed. Please try again.');
                }
            });

            paypalButtonsInstance.render('#paypal-button-container');
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Close toast alerts manually
            document.querySelectorAll('.alert-toast .btn-close').forEach(btn => {
                btn.addEventListener('click', () => {
                    const parent = btn.closest('.alert-toast');
                    if (parent) parent.remove();
                });
            });

            const bookingModal = document.getElementById('bookingModal');
            if (bookingModal) {
                bookingModal.addEventListener('shown.bs.modal', function () {
                    initMap('map');
                    setTimeout(() => {
                        if (map) map.invalidateSize();
                    }, 200);
                });
            }

            const confirmBtn = document.getElementById('confirmBooking');
            if (confirmBtn) {
                confirmBtn.addEventListener('click', function() {
                    if (!selectedLatLng) {
                        alert('Please select a destination on the map');
                        return;
                    }
                    if (!selectedDriverId) {
                        alert('Please choose a driver before continuing.');
                        return;
                    }

                    const totalFareText = document.getElementById('totalFare')?.textContent || '₱0.00';
                    const paymentTotalLabel = document.getElementById('paymentTotalLabel');
                    if (paymentTotalLabel) paymentTotalLabel.textContent = totalFareText;

                    const paymentModalEl = document.getElementById('paymentModal');
                    const paymentModal = new bootstrap.Modal(paymentModalEl);
                    paymentModal.show();

                    renderPaypalButtons();
                });
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
