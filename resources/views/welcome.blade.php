<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RIDOVA Booking System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .navbar-logo {
            height: 100px;
            width: auto;
            margin-right: 10px;
            border-radius: 15px;
        }
        .login-btn {
            font-size: 1.2rem;
            font-weight: bold;
            padding: 12px 30px;
            border-radius: 8px;
            background-color: white;
            color: #0d6efd;
            text-decoration: none;
            display: flex;
            align-items: center;
            height: 50px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .login-btn:hover {
            background-color: #f8f9fa;
            color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }
        .navbar-brand {
            margin-right: 0;
            display: flex;
            align-items: center;
        }
        .navbar-nav.ms-auto {
            margin-left: auto !important;
            display: flex;
            align-items: center;
            gap: 20px;
        }
        .navbar {
            padding: 0.5rem 1rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="/">
                <img src="{{ asset('images/logo.png') }}" alt="RIDOVA Logo" class="navbar-logo">
            </a>
            <div class="navbar-nav ms-auto">
                </div>
                <a class="login-btn" href="/login">Login</a>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-8 mx-auto text-center">
                <h1 class="display-4 mb-4">
                    <img src="{{ asset('images/logo.png') }}" alt="RIDOVA Logo" style="height: 200px; width: auto;"><br>
                    Welcome to RIDOVA Booking System
                </h1>
               
                
                <div class="row mt-5">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <i class="fas fa-user fa-3x text-primary mb-3"></i>
                                <h3>For Passengers</h3>
                                <p>Book rides easily, track your driver, and pay securely with PayPal.</p>
                                <a href="/register" class="btn btn-primary">Register as Passenger</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100">
                            <div class="card-body">
                                <i class="fas fa-id-card fa-3x text-success mb-3"></i>
                                <h3>For Drivers</h3>
                                <p>Earn money by providing rides. Manage bookings and track your earnings.</p>
                                <a href="/register" class="btn btn-success">Register as Driver</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <h3>Features</h3>
                    <div class="row text-start mt-4">
                        <div class="col-md-4">
                            <h5><i class="fas fa-map-marker-alt text-danger"></i> Real-time Tracking</h5>
                            <p>Track your ride in real-time with integrated maps.</p>
                        </div>
                        <div class="col-md-4">
                            <h5><i class="fas fa-calculator text-warning"></i> Fare Estimation</h5>
                            <p>Get accurate fare estimates before booking.</p>
                        </div>
                        <div class="col-md-4">
                            <h5><i class="fas fa-shield-alt text-info"></i> Secure Payments</h5>
                            <p>Pay securely using PayPal integration.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>