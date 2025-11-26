<!DOCTYPE html>
<html>
<head>
    <title>PayPal Test</title>
    <script src="https://www.paypal.com/sdk/js?client-id={{ config('paypal.client_id') }}&currency=PHP"></script>
</head>
<body>
    <div id="paypal-button-container"></div>
    
    <script>
        paypal.Buttons({
            createOrder: function(data, actions) {
                return fetch('/paypal/create-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        amount: 59.10
                    })
                }).then(function(res) {
                    return res.json();
                }).then(function(orderData) {
                    return orderData.id;
                });
            },
            onApprove: function(data, actions) {
                return fetch('/paypal/capture-order', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        orderId: data.orderID
                    })
                }).then(function(res) {
                    return res.json();
                }).then(function(captureData) {
                    if (captureData.success) {
                        alert('Payment successful!');
                        console.log('Capture data:', captureData);
                    } else {
                        alert('Payment failed: ' + captureData.message);
                    }
                });
            },
            onCancel: function(data) {
                alert('Payment was cancelled.');
            },
            onError: function(err) {
                console.error('PayPal error:', err);
                alert('An error occurred with PayPal.');
            }
        }).render('#paypal-button-container');
    </script>
</body>
</html>