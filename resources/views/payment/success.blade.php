<!DOCTYPE html>
<html>
<head>
    <title>Payment Successful - Door-to-Door Booking</title>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; padding: 50px; background-color: #f8f9fa; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .success { color: #28a745; font-size: 24px; margin-bottom: 20px; }
        .info { margin: 20px 0; text-align: left; }
        .btn { display: inline-block; padding: 10px 20px; background: #007bff; color: white; text-decoration: none; border-radius: 5px; margin: 10px; }
        .btn:hover { background: #0056b3; }
    </style>
</head>
<body>
    <div class="container">
        <div class="success">✅ Payment Successful!</div>
        <div class="info">
            <p>Your payment has been processed successfully.</p>
            @if(isset($payment))
                <p><strong>Order ID:</strong> {{ $payment->paypal_order_id }}</p>
                <p><strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}</p>
                <p><strong>Status:</strong> {{ $payment->status }}</p>
            @endif
            <p>Your driver will be notified and will arrive shortly.</p>
        </div>
        <a href="/passenger/dashboard" class="btn">Go to Dashboard</a>
        <a href="/booking/history" class="btn">View Booking History</a>
    </div>
</body>
</html>