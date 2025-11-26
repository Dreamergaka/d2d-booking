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
    
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .navbar-logo {
            height: 100px;
            width: auto;
            margin-right: 10px;
            border-radius: 15px;
        }
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: 1px solid rgba(0, 0, 0, 0.125);
            border-radius: 10px;
        }
        .card-header {
            background-color: #f8f9fa;
            border-bottom: 1px solid rgba(0, 0, 0, 0.125);
            font-weight: 600;
        }
        
        /* Auth Form Styles */
        .auth-container {
            min-height: 80vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }
        .auth-card {
            max-width: 500px;
            width: 100%;
            margin: 0 auto;
            display: flex;
            flex-direction:column;
        }
        
        .form-hidden {
            display: none !important;
        }
        
        .auth-link {
            color: #0d6efd;
            text-decoration: none;
            font-weight: 500;
            cursor: pointer;
        }
        .auth-link:hover {
            text-decoration: underline;
            color: #0b5ed7;
        }

        .driver-fields {
            transition: all 0.3s ease-in-out;
        }
        
        /* ==== BOOKING MODAL & MAP (improved UI) ==== */
        .booking-modal .modal-dialog {
            max-width: 900px;
        }

        .booking-modal .modal-content {
            border-radius: 16px;
            border: none;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.18);
        }

        .booking-modal .modal-header {
            border-bottom: none;
            padding-bottom: 0;
        }

        .booking-modal .modal-title {
            font-weight: 600;
        }

        .booking-steps {
            font-size: 0.85rem;
            color: #6c757d;
        }

        .booking-field {
            margin-bottom: 14px;
        }

        .map-wrapper {
            position: relative;
            border-radius: 14px;
            overflow: hidden;
            border: 1px solid #dee2e6;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            margin-top: 10px;
            background: #f1f3f5;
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
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 600;
            width: 90%;
            max-width: 420px;
        }

        .map-search .input-group {
            border-radius: 50px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .map-toolbar {
            position: absolute;
            top: 70px;
            left: 10px;
            display: flex;
            flex-direction: column;
            gap: 6px;
            z-index: 500;
        }

        .map-toolbar button,
        .map-fab {
            border-radius: 50px;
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
            background: rgba(255,255,255,0.9);
            padding: 4px 10px;
            border-radius: 50px;
            font-size: 0.8rem;
            color: #495057;
            display: flex;
            align-items: center;
            gap: 6px;
            z-index: 500;
        }

        .fare-summary {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid #e5e7eb;
        }

        .fare-summary h6 {
            font-weight: 600;
            margin-bottom: 10px;
        }

        .fare-item {
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        .fare-total {
            border-top: 2px solid #0d6efd;
            padding-top: 8px;
            margin-top: 8px;
            font-weight: 600;
            font-size: 1rem;
        }

        @media (max-width: 768px) {
            .map-container {
                height: 280px;
            }
        }

        /* ---------- Fancy Alerts / Toasts ---------- */
        .alert-stack {
            position: fixed;
            top: 90px;
            right: 20px;
            z-index: 1080;
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .alert-toast {
            min-width: 280px;
            max-width: 420px;
            border-radius: 12px;
            padding: 0.75rem 1rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            color: #fff;
            animation: slideIn 0.25s ease-out;
        }

        .alert-toast .alert-icon {
            font-size: 1.3rem;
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
            background: linear-gradient(135deg, #198754, #1fb06b);
        }

        .alert-error-toast {
            background: linear-gradient(135deg, #dc3545, #f15b6c);
        }

        .alert-warning-toast {
            background: linear-gradient(135deg, #ffc107, #ffb100);
            color: #4a3b00;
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
    </style>
    
    @yield('styles')
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="RIDOVA Logo" class="navbar-logo">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    @auth
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user"></i> {{ Auth::user()->name }}
                                <span class="badge bg-light text-dark">{{ ucfirst(Auth::user()->role) }}</span>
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
                            <a class="nav-link" href="/login">
                                <i class="fas fa-sign-in-alt"></i> Login
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="/register">
                                <i class="fas fa-user-plus"></i> Register
                            </a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container">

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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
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
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Booking Modal Structure - IMPROVED MAP UI + DRIVER SELECT -->
    <div class="modal fade booking-modal" id="bookingModal" tabindex="-1" aria-labelledby="bookingModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title" id="bookingModalLabel">
                            <i class="fas fa-map-marker-alt"></i> Book a Ride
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

                                {{-- DRIVER SELECTION --}}
                                <div class="booking-field mt-3">
                                    <label for="driverSelect" class="form-label">Choose Driver</label>
                                    <select id="driverSelect" class="form-select">
                                        <option value="">Select destination first to load drivers...</option>
                                    </select>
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

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Leaflet JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    
    <!-- Custom JavaScript -->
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
            
            document.getElementById('baseFare').textContent = `₱${baseFare.toFixed(2)}`;
            document.getElementById('distanceFare').textContent = `₱${distanceFare.toFixed(2)}`;
            document.getElementById('timeFare').textContent = `₱${timeFare.toFixed(2)}`;
            document.getElementById('serviceFee').textContent = `₱${serviceFee.toFixed(2)}`;
            document.getElementById('totalFare').textContent = `₱${totalFare.toFixed(2)}`;
            document.getElementById('distanceLabel').textContent = `Distance (${distance.toFixed(1)} km)`;
            document.getElementById('timeLabel').textContent = `Time (${Math.round(time)} min)`;
        }

        function calculateDistance(lat1, lng1, lat2, lng2) {
            return Math.sqrt(Math.pow(lat2 - lat1, 2) + Math.pow(lng2 - lng1, 2)) * 111;
        }

        // === LOAD AVAILABLE DRIVERS AFTER DESTINATION IS SET ===
        async function loadAvailableDrivers() {
            const driverSelect = document.getElementById('driverSelect');
            const driverInfo   = document.getElementById('driverListInfo');

            if (!driverSelect) return;

            if (!selectedLatLng) {
                driverSelect.innerHTML = '<option value="">Select destination first...</option>';
                driverSelect.disabled = true;
                if (driverInfo) driverInfo.textContent = 'Choose a destination to see nearby drivers.';
                return;
            }

            driverSelect.innerHTML = '<option value="">Loading drivers...</option>';
            driverSelect.disabled = true;
            if (driverInfo) {
                driverInfo.textContent = 'Searching for available drivers near you...';
            }

            try {
                const url = "{{ route('drivers.available') }}" +
                    `?lat=${encodeURIComponent(userLat)}&lng=${encodeURIComponent(userLng)}`;

                const res = await fetch(url, { headers: { 'Accept': 'application/json' } });

                if (!res.ok) throw new Error('HTTP ' + res.status);

                const data = await res.json();
                const drivers = data.drivers || [];

                if (!drivers.length) {
                    driverSelect.innerHTML = '<option value="">No available drivers right now</option>';
                    driverSelect.disabled = true;
                    if (driverInfo) {
                        driverInfo.textContent = 'No drivers are currently online. Please try again later.';
                    }
                    return;
                }

                driverSelect.innerHTML = '<option value="">Select a driver</option>';

                drivers.forEach(d => {
                    const opt = document.createElement('option');
                    let label = d.name || 'Driver';

                    if (d.vehicle_type) {
                        label += ` - ${d.vehicle_type}`;
                    }
                    if (d.plate_number) {
                        label += ` (${d.plate_number})`;
                    }
                    if (d.distance_km !== null && d.distance_km !== undefined) {
                        label += ` • ~${parseFloat(d.distance_km).toFixed(1)} km away`;
                    }

                    opt.value = d.id;
                    opt.textContent = label;
                    driverSelect.appendChild(opt);
                });

                driverSelect.disabled = false;
                if (driverInfo) {
                    driverInfo.textContent = `Found ${drivers.length} available driver(s).`;
                }
            } catch (e) {
                console.error(e);
                driverSelect.innerHTML = '<option value="">Error loading drivers</option>';
                driverSelect.disabled = true;
                if (driverInfo) {
                    driverInfo.textContent = 'Unable to load drivers. Please try again.';
                }
            }
        }

        async function createBooking() {
            if (!selectedLatLng) {
                alert('Please select a destination on the map');
                return;
            }

            const driverSelect = document.getElementById('driverSelect');
            if (!driverSelect || !driverSelect.value) {
                alert('Please choose a driver before confirming your booking.');
                return;
            }

            const distanceLabel = document.getElementById('distanceLabel').textContent;
            const timeLabel     = document.getElementById('timeLabel').textContent;

            const distanceMatch = distanceLabel.match(/([\d.]+)/);
            const timeMatch     = timeLabel.match(/([\d.]+)/);

            const payload = {
                pickup_lat:     userLat,
                pickup_lng:     userLng,
                destination_lat: selectedLatLng.lat,
                destination_lng: selectedLatLng.lng,
                distance_km:    distanceMatch ? parseFloat(distanceMatch[1]) : null,
                duration_min:   timeMatch ? parseFloat(timeMatch[1]) : null,
                base_fare:      parsePeso(document.getElementById('baseFare').textContent),
                distance_fare:  parsePeso(document.getElementById('distanceFare').textContent),
                time_fare:      parsePeso(document.getElementById('timeFare').textContent),
                service_fee:    parsePeso(document.getElementById('serviceFee').textContent),
                total_fare:     parsePeso(document.getElementById('totalFare').textContent),
                driver_id:      driverSelect.value,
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

                if (!res.ok) {
                    throw new Error('HTTP error ' + res.status);
                }

                const data = await res.json();

                if (data.success) {
                    alert('Booking created successfully!');

                    const bookingModal = document.getElementById('bookingModal');
                    const modalInstance = bootstrap.Modal.getInstance(bookingModal);
                    if (modalInstance) modalInstance.hide();

                    window.location.reload();
                } else {
                    alert(data.message || 'Failed to create booking.');
                }
            } catch (e) {
                console.error(e);
                alert('Something went wrong while creating booking. Please try again.');
            }
        }

        // Event listeners for booking modal
        document.addEventListener('DOMContentLoaded', function() {
            const bookingModal = document.getElementById('bookingModal');
            if (bookingModal) {
                bookingModal.addEventListener('shown.bs.modal', function () {
                    initMap('map');
                    setTimeout(() => {
                        if (map) map.invalidateSize();
                    }, 200);
                });
                
                const confirmBtn = document.getElementById('confirmBooking');
                if (confirmBtn) {
                    confirmBtn.addEventListener('click', function() {
                        createBooking();
                    });
                }
            }
        });
    </script>

    @yield('scripts')
</body>
</html>
