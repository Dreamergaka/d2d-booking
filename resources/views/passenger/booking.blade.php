@extends('layouts.app')

@section('title', 'Book a Ride')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <strong>Book a Ride</strong>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    Select pick-up and drop-off locations on the map, and then proceed with payment.
                </p>

                <!-- PayPal Button Container -->
                <div id="paypal-button-container"></div>

                <script src="https://www.paypal.com/sdk/js?client-id={{ env('PAYPAL_CLIENT_ID') }}&currency=PHP"></script>

                <script>
                    paypal.Buttons({
                        // Step 1: Create the payment when the button is clicked
                        createOrder: function(data, actions) {
                            return fetch('/payment/create', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    amount: '100.00',  // You can dynamically set the amount here
                                })
                            })
                            .then(response => response.json())
                            .then(data => {
                                return data.id;  // Use the order ID returned by the backend
                            });
                        },

                        // Step 2: Capture the payment after the user approves in PayPal
                        onApprove: function(data, actions) {
                            return actions.order.capture().then(function(details) {
                                // Send the order details to your backend for processing
                                return fetch('/payment/capture', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                    },
                                    body: JSON.stringify({
                                        orderId: details.id,
                                    })
                                })
                                .then(response => response.json())
                                .then(data => {
                                    if (data.success) {
                                        alert('Payment Successful');
                                        // Optionally, redirect or process the successful payment further
                                    } else {
                                        alert('Payment failed. Please try again.');
                                    }
                                });
                            });
                        },

                        // Step 3: Handle any errors during the payment process
                        onError: function(err) {
                            console.error('Payment Error:', err);
                        }
                    }).render('#paypal-button-container');  // Renders the PayPal button inside the div
                </script>
            </div>
        </div>
    </div>
</div>
@endsection
