<!DOCTYPE html>
<html>
<head>
    <title>Payment Cancelled - Door-to-Door Booking</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f8f9fa; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .cancel { color: #ffc107; font-size: 24px; margin-bottom: 20px; }
        .info { margin: 20px 0; text-align: left; }
        .btn { display: inline-block; padding: 10px 20px; background: #6c757d; color: white; text-decoration: none; border-radius: 5px; margin: 10px; }
        .btn-primary { background: #007bff; }
        .btn-primary:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="cancel">⚠️ Payment Cancelled</div>
        <div class="info">
            <p>{{ $message ?? 'Your payment was cancelled.' }}</p>
            @if(isset($orderId))
                <p><strong>Order ID:</strong> {{ $orderId }}</p>
            @endif
            <p>No amount has been deducted from your account.</p>
        </div>
        <a href="/passenger/booking" class="btn btn-primary">Try Again</a>
        <a href="/passenger/dashboard" class="btn">Return to Dashboard</a>
    </div>
</body>
</html>