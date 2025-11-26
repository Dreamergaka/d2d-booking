<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Passenger Dashboard - Door-to-Door Booking System</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    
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
            max-width: 95vw;
            width: 1200px;
            max-height: 90vh;
        }

        .booking-modal .modal-content {
            border-radius: 24px;
            border: none;
            box-shadow: 0 24px 55px rgba(15,23,42,0.35);
            overflow: hidden;
            height: 90vh;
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
            height: 100%;
        }

        .map-container {
            height: 100%;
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

        /* ---------- ENHANCED DRIVER PROFILES ---------- */
        .driver-profile-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            padding: 16px;
            margin-bottom: 12px;
            background: white;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        .driver-profile-card:hover {
            border-color: var(--brand-primary);
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.18);
            transform: translateY(-2px);
        }

        .driver-profile-card.selected {
            border-color: var(--brand-primary);
            box-shadow: 0 0 0 2px rgba(37,99,235,0.4);
            background: #eef2ff;
        }

        .driver-profile-header {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 12px;
        }

        .driver-profile-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: linear-gradient(135deg, #2563eb, #22c55e);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .driver-profile-info {
            flex: 1;
        }

        .driver-profile-name {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .driver-profile-rating {
            display: flex;
            align-items: center;
            gap: 4px;
            margin-bottom: 6px;
        }

        .driver-profile-rating-stars {
            color: #f59e0b;
        }

        .driver-profile-rating-value {
            font-weight: 600;
            font-size: 0.9rem;
        }

        .driver-profile-rating-count {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .driver-profile-vehicle {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .driver-profile-vehicle-type {
            font-weight: 600;
            color: #111827;
        }

        .driver-profile-vehicle-plate {
            background: #f3f4f6;
            padding: 2px 6px;
            border-radius: 6px;
            font-size: 0.8rem;
            color: #4b5563;
        }

        .driver-profile-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            font-size: 0.85rem;
        }

        .driver-profile-detail {
            display: flex;
            align-items: center;
            gap: 6px;
            color: #4b5563;
        }

        .driver-profile-detail i {
            width: 16px;
            color: var(--brand-primary);
        }

        .driver-profile-actions {
            margin-top: 12px;
            display: flex;
            gap: 8px;
        }

        .driver-profile-select-btn {
            flex: 1;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .driver-profile-view-btn {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        /* ---------- MODAL BODY SCROLLING ---------- */
        .modal-body-scroll {
            overflow-y: auto;
            max-height: calc(90vh - 140px);
        }

        /* ---------- DRIVER SELECTION SECTION ---------- */
        .driver-selection-section {
            margin-top: 16px;
        }

        .driver-selection-title {
            font-weight: 600;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .driver-selection-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 12px;
            max-height: 400px;
            overflow-y: auto;
            padding: 4px;
        }

        @media (max-width: 992px) {
            .driver-selection-grid {
                grid-template-columns: 1fr;
            }
        }

        /* ---------- DRIVER PROFILE MODAL ---------- */
        .driver-profile-modal .modal-dialog {
            max-width: 700px;
        }

        .driver-profile-modal .modal-content {
            border-radius: 20px;
            overflow: hidden;
        }

        .driver-profile-header-modal {
            background: linear-gradient(135deg, var(--brand-primary) 0%, var(--brand-primary-dark) 100%);
            color: white;
            padding: 24px;
            position: relative;
        }

        .driver-profile-header-modal::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 Z" fill="rgba(255,255,255,0.1)"/></svg>');
            background-size: cover;
        }

        .driver-profile-content-modal {
            position: relative;
            z-index: 2;
        }

        .driver-avatar-modal {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            border: 3px solid rgba(255,255,255,0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.8rem;
            margin-bottom: 16px;
        }

        .driver-name-modal {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .driver-rating-modal {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
        }

        .driver-rating-stars-modal {
            color: #facc15;
            font-size: 1.1rem;
        }

        .driver-rating-value-modal {
            font-weight: 600;
            font-size: 1rem;
        }

        .driver-rating-count-modal {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .driver-vehicle-modal {
            background: rgba(255,255,255,0.2);
            padding: 8px 16px;
            border-radius: 20px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .driver-profile-body {
            padding: 24px;
        }

        .driver-profile-section {
            margin-bottom: 24px;
        }

        .driver-profile-section-title {
            font-weight: 600;
            font-size: 1.1rem;
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--brand-primary);
        }

        .driver-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 16px;
        }

        .driver-detail-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 0;
        }

        .driver-detail-icon {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            background: #eef2ff;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--brand-primary);
            flex-shrink: 0;
        }

        .driver-detail-content {
            flex: 1;
        }

        .driver-detail-label {
            font-size: 0.8rem;
            color: #6b7280;
            margin-bottom: 2px;
        }

        .driver-detail-value {
            font-weight: 500;
            font-size: 0.9rem;
        }

        .availability-schedule {
            margin-top: 16px;
        }

        .availability-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            margin-bottom: 8px;
            background: #f9fafb;
        }

        .availability-date {
            font-weight: 600;
            color: #111827;
        }

        .availability-time {
            color: #6b7280;
            font-size: 0.9rem;
        }

        .availability-status {
            font-size: 0.8rem;
            padding: 4px 8px;
            border-radius: 6px;
        }

        .availability-available {
            background: #dcfce7;
            color: #166534;
        }

        .availability-unavailable {
            background: #fef2f2;
            color: #991b1b;
        }

        .availability-active {
            border-color: var(--brand-primary);
            background: #eef2ff;
        }

        .no-availability {
            text-align: center;
            padding: 20px;
            color: #6b7280;
        }

        .no-availability i {
            font-size: 2rem;
            margin-bottom: 8px;
            opacity: 0.5;
        }
    </style>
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
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle pe-3" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> Ron Rey Lubos
                            <span class="badge bg-light text-dark ms-1">Passenger</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                            <li>
                                <form method="POST" action="/logout" id="logout-form">
                                    <button type="submit" class="dropdown-item">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <div class="container app-shell">
            <div class="row">
                {{-- Welcome header --}}
                <div class="col-12">
                    <div class="card mb-4">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h3 class="card-title mb-1">Welcome, Ron Rey Lubos!</h3>
                                    <p class="text-muted mb-0">
                                        You have successfully logged in as a passenger.
                                    </p>
                                </div>
                                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                        <i class="fas fa-taxi me-1"></i> Book a Ride
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- LEFT COLUMN: Book & Ride + Ride History --}}
                <div class="col-lg-8">
                    {{-- Book & Ride card --}}
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-car-side me-1"></i>
                                <strong>Book &amp; Ride</strong>
                            </div>
                            <span class="text-muted small">
                                Real-time fare calculation when you book.
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row text-center">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="fw-semibold text-muted">Pickup</div>
                                    <div class="small text-secondary">Your current location</div>
                                </div>
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <div class="fw-semibold text-muted">Destination</div>
                                    <div class="small text-secondary">Select on map when booking</div>
                                </div>
                                <div class="col-md-4">
                                    <div class="fw-semibold text-muted">Sample Rates</div>
                                    <div class="small text-secondary">
                                        ₱40 base • ₱10/km • ₱1/min
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Ride History card --}}
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div>
                                <i class="fas fa-history me-1"></i>
                                <strong>Ride History</strong>
                            </div>
                            <span class="badge bg-secondary">
                                0 trips
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="text-center py-4 text-muted">
                                <i class="fas fa-clock fa-2x mb-2"></i>
                                <div class="fw-semibold">Coming Soon</div>
                                <div class="small">Your ride history will appear here once you start booking rides.</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- RIGHT COLUMN: Your Information + Quick Actions --}}
                <div class="col-lg-4 mt-4 mt-lg-0">
                    {{-- Your Information --}}
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-user-circle me-1"></i>
                            <strong>Your Information</strong>
                        </div>
                        <div class="card-body">
                            <div class="mb-2">
                                <div class="text-muted small">Name</div>
                                <div>Ron Rey Lubos</div>
                            </div>
                            <div class="mb-2">
                                <div class="text-muted small">Email</div>
                                <div>yerey@gmail.com</div>
                            </div>
                            <div class="mb-2">
                                <div class="text-muted small">Phone</div>
                                <div>09660341223</div>
                            </div>
                            <div class="mb-3">
                                <div class="text-muted small">Role</div>
                                <span class="badge bg-primary">Passenger</span>
                            </div>

                            <button class="btn btn-outline-primary w-100">
                                <i class="fas fa-user-edit me-1"></i> Edit Profile
                            </button>
                        </div>
                    </div>

                    {{-- Quick Actions --}}
                    <div class="card">
                        <div class="card-header">
                            <i class="fas fa-bolt me-1"></i>
                            <strong>Quick Actions</strong>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#bookingModal">
                                    <i class="fas fa-taxi me-1"></i> Book Now
                                </button>
                                <button class="btn btn-outline-info">
                                    <i class="fas fa-life-ring me-1"></i> Help Center
                                </button>
                                <button class="btn btn-outline-secondary">
                                    <i class="fas fa-cog me-1"></i> Settings
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Booking Modal Structure - IMPROVED MAP UI + DRIVER PROFILES -->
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

                <div class="modal-body modal-body-scroll">
                    <form id="bookingForm">
                        <div class="row g-3">
                            <div class="col-12 col-md-5">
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

                                {{-- DRIVER SELECTION SECTION --}}
                                <div class="driver-selection-section">
                                    <div class="driver-selection-title">
                                        <i class="fas fa-user-friends"></i>
                                        <span>Choose Your Driver</span>
                                    </div>
                                    <input type="hidden" id="driverId">
                                    
                                    <div id="driverSelectionGrid" class="driver-selection-grid">
                                        <!-- Driver profiles will be loaded here -->
                                        <div class="driver-empty text-center py-4">
                                            <i class="fas fa-search-location fa-2x mb-2 text-muted"></i>
                                            <div class="text-muted">Select destination first to load drivers...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-7">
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

    {{-- DRIVER PROFILE MODAL --}}
    <div class="modal fade driver-profile-modal" id="driverProfileModal" tabindex="-1" aria-labelledby="driverProfileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="driver-profile-header-modal">
                    <div class="driver-profile-content-modal">
                        <div class="driver-avatar-modal" id="driverProfileAvatar">JD</div>
                        <div class="driver-name-modal" id="driverProfileName">Juan Dela Cruz</div>
                        <div class="driver-rating-modal">
                            <div class="driver-rating-stars-modal" id="driverProfileStars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star-half-alt"></i>
                            </div>
                            <div class="driver-rating-value-modal" id="driverProfileRating">4.8</div>
                            <div class="driver-rating-count-modal" id="driverProfileRatingCount">(127 reviews)</div>
                        </div>
                        <div class="driver-vehicle-modal" id="driverProfileVehicle">
                            <i class="fas fa-car"></i>
                            <span>Toyota Vios • ABC 123</span>
                        </div>
                    </div>
                </div>
                <div class="driver-profile-body">
                    <div class="driver-profile-section">
                        <div class="driver-profile-section-title">
                            <i class="fas fa-info-circle"></i>
                            <span>Driver Information</span>
                        </div>
                        <div class="driver-details-grid">
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-road"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Distance</div>
                                    <div class="driver-detail-value" id="driverProfileDistance">1.2 km away</div>
                                </div>
                            </div>
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Response Time</div>
                                    <div class="driver-detail-value" id="driverProfileResponseTime">2 minutes</div>
                                </div>
                            </div>
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-award"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Experience</div>
                                    <div class="driver-detail-value" id="driverProfileExperience">3 years</div>
                                </div>
                            </div>
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-taxi"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Trips Completed</div>
                                    <div class="driver-detail-value" id="driverProfileTrips">452 trips</div>
                                </div>
                            </div>
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-language"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Languages</div>
                                    <div class="driver-detail-value" id="driverProfileLanguages">English, Tagalog</div>
                                </div>
                            </div>
                            <div class="driver-detail-item">
                                <div class="driver-detail-icon">
                                    <i class="fas fa-calendar-check"></i>
                                </div>
                                <div class="driver-detail-content">
                                    <div class="driver-detail-label">Status</div>
                                    <div class="driver-detail-value">
                                        <span class="badge bg-success" id="driverProfileStatus">Available Now</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="driver-profile-section">
                        <div class="driver-profile-section-title">
                            <i class="fas fa-calendar-alt"></i>
                            <span>Availability Schedule</span>
                        </div>
                        <div class="availability-schedule" id="driverProfileAvailability">
                            <!-- Availability schedule will be loaded here -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="selectDriverFromProfile">
                        <i class="fas fa-check"></i> Select This Driver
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
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || 'fake-csrf-token';
        
        // Global map variables
        let map = null;
        let userMarker = null;
        let destinationMarker = null;
        let selectedLatLng = null;
        let userLat = 14.5995; // Default Manila coordinates
        let userLng = 120.9842;
        let mapInitialized = false;

        // Driver selection (profiles)
        let selectedDriverId = null;
        let currentDriverProfile = null;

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

        // === ENHANCED DRIVER PROFILES ===
        function clearDriverSelection() {
            selectedDriverId = null;
            const hiddenInput = document.getElementById('driverId');
            if (hiddenInput) hiddenInput.value = '';

            document.querySelectorAll('.driver-profile-card.selected').forEach(card => {
                card.classList.remove('selected');
            });
        }

        function attachDriverProfileClick(card, driver) {
            // Prevent click event from bubbling up to parent elements
            card.addEventListener('click', (e) => {
                e.stopPropagation(); // Prevent event bubbling
                clearDriverSelection();
                card.classList.add('selected');
                selectedDriverId = driver.id;
                const hiddenInput = document.getElementById('driverId');
                if (hiddenInput) hiddenInput.value = driver.id;
            });
        }

        // === LOAD AVAILABLE DRIVERS AFTER DESTINATION IS SET ===
        async function loadAvailableDrivers() {
            const grid = document.getElementById('driverSelectionGrid');

            if (!grid) return;

            clearDriverSelection();

            if (!selectedLatLng) {
                grid.innerHTML = `
                    <div class="driver-empty text-center py-4">
                        <i class="fas fa-search-location fa-2x mb-2 text-muted"></i>
                        <div class="text-muted">Select destination first to load drivers...</div>
                    </div>
                `;
                return;
            }

            grid.innerHTML = `
                <div class="driver-empty text-center py-4">
                    <i class="fas fa-spinner fa-spin fa-2x mb-2 text-muted"></i>
                    <div class="text-muted">Searching for available drivers near you...</div>
                </div>
            `;

            try {
                // Simulate API call with mock data
                setTimeout(() => {
                    const mockDrivers = [
                        {
                            id: 1,
                            name: "Juan Dela Cruz",
                            rating: 4.8,
                            rating_count: 127,
                            vehicle_type: "Toyota Vios",
                            plate_number: "ABC 123",
                            distance_km: 1.2,
                            experience_years: 3,
                            trips_completed: 452,
                            response_time: "2 min",
                            languages: ["English", "Tagalog"],
                            availability: [
                                { date: "Today", time: "6:44 AM - 9:50 PM", status: "available", active: true },
                                { date: "Tomorrow", time: "7:00 AM - 10:00 PM", status: "available", active: false },
                                { date: "Nov 30, 2025", time: "6:44 AM - 9:50 PM", status: "available", active: false }
                            ]
                        },
                        {
                            id: 2,
                            name: "Maria Santos",
                            rating: 4.9,
                            rating_count: 89,
                            vehicle_type: "Honda City",
                            plate_number: "XYZ 789",
                            distance_km: 0.8,
                            experience_years: 2,
                            trips_completed: 312,
                            response_time: "1 min",
                            languages: ["English", "Tagalog", "Bisaya"],
                            availability: [
                                { date: "Today", time: "8:00 AM - 6:00 PM", status: "available", active: true },
                                { date: "Tomorrow", time: "8:00 AM - 6:00 PM", status: "available", active: false }
                            ]
                        },
                        {
                            id: 3,
                            name: "Carlos Reyes",
                            rating: 4.7,
                            rating_count: 203,
                            vehicle_type: "Mitsubishi Mirage",
                            plate_number: "DEF 456",
                            distance_km: 2.1,
                            experience_years: 5,
                            trips_completed: 689,
                            response_time: "3 min",
                            languages: ["Tagalog"],
                            availability: [
                                { date: "Today", time: "9:00 AM - 5:00 PM", status: "available", active: true },
                                { date: "Tomorrow", time: "9:00 AM - 5:00 PM", status: "available", active: false }
                            ]
                        }
                    ];

                    if (!mockDrivers.length) {
                        grid.innerHTML = `
                            <div class="driver-empty text-center py-4">
                                <i class="fas fa-user-slash fa-2x mb-2 text-muted"></i>
                                <div class="text-muted">No available drivers right now.</div>
                                <div class="small text-muted mt-1">Please try again later.</div>
                            </div>
                        `;
                        return;
                    }

                    grid.innerHTML = '';

                    mockDrivers.forEach(driver => {
                        const name = driver.name;
                        const initials = name.split(' ').map(p => p[0]).join('').substring(0, 2).toUpperCase();
                        const rating = driver.rating || 0;
                        const ratingCount = driver.rating_count || 0;
                        const vehicleType = driver.vehicle_type || 'Unknown vehicle';
                        const plateNumber = driver.plate_number || '';
                        const distance = driver.distance_km ? `${driver.distance_km.toFixed(1)} km away` : '';
                        const experience = driver.experience_years || 0;
                        const tripsCompleted = driver.trips_completed || 0;
                        const responseTime = driver.response_time || '';
                        const languages = driver.languages || [];

                        const card = document.createElement('div');
                        card.className = 'driver-profile-card';
                        
                        card.innerHTML = `
                            <div class="driver-profile-header">
                                <div class="driver-profile-avatar">${initials}</div>
                                <div class="driver-profile-info">
                                    <div class="driver-profile-name">${name}</div>
                                    <div class="driver-profile-rating">
                                        <div class="driver-profile-rating-stars">
                                            ${generateStarRating(rating)}
                                        </div>
                                        <div class="driver-profile-rating-value">${rating.toFixed(1)}</div>
                                        <div class="driver-profile-rating-count">(${ratingCount})</div>
                                    </div>
                                    <div class="driver-profile-vehicle">
                                        <span class="driver-profile-vehicle-type">${vehicleType}</span>
                                        ${plateNumber ? `<span class="driver-profile-vehicle-plate">${plateNumber}</span>` : ''}
                                    </div>
                                </div>
                            </div>
                            <div class="driver-profile-details">
                                <div class="driver-profile-detail">
                                    <i class="fas fa-road"></i>
                                    <span>${distance}</span>
                                </div>
                                <div class="driver-profile-detail">
                                    <i class="fas fa-clock"></i>
                                    <span>${responseTime} response</span>
                                </div>
                                <div class="driver-profile-detail">
                                    <i class="fas fa-award"></i>
                                    <span>${experience} yrs experience</span>
                                </div>
                                <div class="driver-profile-detail">
                                    <i class="fas fa-taxi"></i>
                                    <span>${tripsCompleted} trips</span>
                                </div>
                                ${languages.length ? `
                                <div class="driver-profile-detail" style="grid-column: 1 / -1;">
                                    <i class="fas fa-language"></i>
                                    <span>${languages.join(', ')}</span>
                                </div>
                                ` : ''}
                            </div>
                            <div class="driver-profile-actions">
                                <button class="btn btn-primary driver-profile-select-btn">
                                    <i class="fas fa-check"></i> Select Driver
                                </button>
                                <button class="btn btn-outline-secondary driver-profile-view-btn view-driver-profile" data-driver-id="${driver.id}">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        `;

                        grid.appendChild(card);
                        attachDriverProfileClick(card, driver);
                        
                        // Add event listener for view profile button - FIXED
                        const viewBtn = card.querySelector('.view-driver-profile');
                        viewBtn.addEventListener('click', (e) => {
                            e.preventDefault(); // Prevent default behavior
                            e.stopPropagation(); // Stop event from bubbling up
                            showDriverProfile(driver);
                        });

                        // Also add event listener for the select button to prevent bubbling
                        const selectBtn = card.querySelector('.driver-profile-select-btn');
                        selectBtn.addEventListener('click', (e) => {
                            e.preventDefault();
                            e.stopPropagation();
                            clearDriverSelection();
                            card.classList.add('selected');
                            selectedDriverId = driver.id;
                            const hiddenInput = document.getElementById('driverId');
                            if (hiddenInput) hiddenInput.value = driver.id;
                        });
                    });
                }, 1500);
            } catch (e) {
                console.error(e);
                grid.innerHTML = `
                    <div class="driver-empty text-center py-4">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2 text-muted"></i>
                        <div class="text-muted">Unable to load drivers. Please try again.</div>
                    </div>
                `;
            }
        }

        function generateStarRating(rating) {
            let stars = '';
            const fullStars = Math.floor(rating);
            const hasHalfStar = rating % 1 >= 0.5;
            
            for (let i = 0; i < fullStars; i++) {
                stars += '<i class="fas fa-star"></i>';
            }
            
            if (hasHalfStar) {
                stars += '<i class="fas fa-star-half-alt"></i>';
            }
            
            const emptyStars = 5 - fullStars - (hasHalfStar ? 1 : 0);
            for (let i = 0; i < emptyStars; i++) {
                stars += '<i class="far fa-star"></i>';
            }
            
            return stars;
        }

        function showDriverProfile(driver) {
            currentDriverProfile = driver;
            
            // Update profile modal content
            document.getElementById('driverProfileAvatar').textContent = 
                driver.name.split(' ').map(p => p[0]).join('').substring(0, 2).toUpperCase();
            document.getElementById('driverProfileName').textContent = driver.name;
            document.getElementById('driverProfileStars').innerHTML = generateStarRating(driver.rating);
            document.getElementById('driverProfileRating').textContent = driver.rating.toFixed(1);
            document.getElementById('driverProfileRatingCount').textContent = `(${driver.rating_count} reviews)`;
            document.getElementById('driverProfileVehicle').innerHTML = 
                `<i class="fas fa-car"></i><span>${driver.vehicle_type} • ${driver.plate_number}</span>`;
            document.getElementById('driverProfileDistance').textContent = `${driver.distance_km.toFixed(1)} km away`;
            document.getElementById('driverProfileResponseTime').textContent = driver.response_time;
            document.getElementById('driverProfileExperience').textContent = `${driver.experience_years} years`;
            document.getElementById('driverProfileTrips').textContent = `${driver.trips_completed} trips`;
            document.getElementById('driverProfileLanguages').textContent = driver.languages.join(', ');
            
            // Update availability schedule
            const availabilityContainer = document.getElementById('driverProfileAvailability');
            if (driver.availability && driver.availability.length > 0) {
                let availabilityHTML = '';
                driver.availability.forEach(schedule => {
                    const isActive = schedule.active || false;
                    availabilityHTML += `
                        <div class="availability-item ${isActive ? 'availability-active' : ''}">
                            <div>
                                <div class="availability-date">${schedule.date}</div>
                                <div class="availability-time">${schedule.time}</div>
                            </div>
                            <span class="availability-status ${schedule.status === 'available' ? 'availability-available' : 'availability-unavailable'}">
                                ${schedule.status === 'available' ? 'Available' : 'Unavailable'}
                            </span>
                        </div>
                    `;
                });
                availabilityContainer.innerHTML = availabilityHTML;
            } else {
                availabilityContainer.innerHTML = `
                    <div class="no-availability">
                        <i class="fas fa-calendar-times"></i>
                        <div>No availability schedule set</div>
                    </div>
                `;
            }
            
            // Show the modal
            const driverProfileModal = new bootstrap.Modal(document.getElementById('driverProfileModal'));
            driverProfileModal.show();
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
                // Simulate API call
                setTimeout(() => {
                    alert('Booking created successfully!');
                    
                    const bookingModal = document.getElementById('bookingModal');
                    const bookingInstance = bootstrap.Modal.getInstance(bookingModal);
                    if (bookingInstance) bookingInstance.hide();

                    const paymentModalEl = document.getElementById('paymentModal');
                    const paymentInstance = bootstrap.Modal.getInstance(paymentModalEl);
                    if (paymentInstance) paymentInstance.hide();

                    // In a real app, you might want to refresh the page or update the UI
                    // window.location.reload();
                }, 1000);
            } catch (e) {
                console.error(e);
                alert('Something went wrong while creating booking. Please try again.');
            }
        }

        function renderPaypalButtons() {
            const container = document.getElementById('paypal-button-container');
            if (!container) {
                console.error('PayPal container missing');
                return;
            }

            container.innerHTML = `
                <div class="alert alert-warning">
                    PayPal integration would be implemented here with real SDK.
                </div>
            `;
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

            // Select driver from profile modal
            const selectDriverFromProfileBtn = document.getElementById('selectDriverFromProfile');
            if (selectDriverFromProfileBtn) {
                selectDriverFromProfileBtn.addEventListener('click', function() {
                    if (currentDriverProfile) {
                        selectedDriverId = currentDriverProfile.id;
                        const hiddenInput = document.getElementById('driverId');
                        if (hiddenInput) hiddenInput.value = currentDriverProfile.id;
                        
                        // Close the profile modal
                        const driverProfileModal = bootstrap.Modal.getInstance(document.getElementById('driverProfileModal'));
                        driverProfileModal.hide();
                        
                        // Update selection in the main grid
                        clearDriverSelection();
                        document.querySelectorAll('.driver-profile-card').forEach(card => {
                            const viewBtn = card.querySelector('.view-driver-profile');
                            if (viewBtn && viewBtn.getAttribute('data-driver-id') == currentDriverProfile.id) {
                                card.classList.add('selected');
                            }
                        });
                        
                        alert(`Selected ${currentDriverProfile.name} as your driver!`);
                    }
                });
            }
        });
    </script>
</body>
</html>