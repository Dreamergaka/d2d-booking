<!DOCTYPE html>
<html>
<head>
    <title>Payment History - Door-to-Door Booking</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .container { max-width: 800px; margin: 0 auto; }
        .payment-item { border: 1px solid #ddd; padding: 15px; margin: 10px 0; border-radius: 5px; }
        .status-completed { color: #28a745; }
        .status-failed { color: #dc3545; }
        .status-created { color: #ffc107; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Payment History</h1>
        @foreach($payments as $payment)
            <div class="payment-item">
                <p><strong>Order ID:</strong> {{ $payment->paypal_order_id }}</p>
                <p><strong>Amount:</strong> ₱{{ number_format($payment->amount, 2) }}</p>
                <p><strong>Status:</strong> <span class="status-{{ strtolower($payment->status) }}">{{ $payment->status }}</span></p>
                <p><strong>Date:</strong> {{ $payment->created_at->format('M d, Y H:i') }}</p>
            </div>
        @endforeach
        
        @if($payments->isEmpty())
            <p>No payment history found.</p>
        @endif
    </div>
</body>
</html>