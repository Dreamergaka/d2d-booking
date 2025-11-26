<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Payment; // Assuming you have a Payment model

class PaymentController extends Controller
{
    // Get PayPal access token with better error handling
    protected function getAccessToken(): string
    {
        try {
            $baseUrl = config('paypal.base_url');

            $response = Http::asForm()
                ->withBasicAuth(config('paypal.client_id'), config('paypal.client_secret'))
                ->timeout(30)
                ->retry(3, 100)
                ->post($baseUrl . '/v1/oauth2/token', [
                    'grant_type' => 'client_credentials',
                ]);

            if (!$response->ok()) {
                Log::error('PayPal Access Token Error', [
                    'status' => $response->status(),
                    'response' => $response->json()
                ]);
                throw new \Exception('Unable to connect to PayPal service.');
            }

            return $response->json('access_token');
        } catch (\Exception $e) {
            Log::error('PayPal Access Token Exception: ' . $e->getMessage());
            throw $e;
        }
    }

    // Create PayPal order
    public function createOrder(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'booking_id' => 'nullable|exists:bookings,id', // If you have bookings table
        ]);

        try {
            $baseUrl = config('paypal.base_url');
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->timeout(30)
                ->post($baseUrl . '/v2/checkout/orders', [
                    'intent' => 'CAPTURE',
                    'purchase_units' => [[
                        'amount' => [
                            'currency_code' => 'PHP',
                            'value' => number_format($request->amount, 2, '.', ''),
                        ],
                        'description' => 'Door-to-door ride payment',
                        'custom_id' => $request->booking_id ?? 'D2D_' . uniqid(),
                    ]],
                    'application_context' => [
                        'shipping_preference' => 'NO_SHIPPING',
                        'user_action' => 'PAY_NOW',
                        'return_url' => route('payment.success'), // Add these routes
                        'cancel_url' => route('payment.cancel'),
                    ],
                ]);

            if (!$response->ok()) {
                Log::error('PayPal Create Order Failed', [
                    'amount' => $request->amount,
                    'response' => $response->json()
                ]);
                
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create payment order.',
                    'details' => $response->json(),
                ], 500);
            }

            $orderData = $response->json();

            // Store initial payment record
            Payment::create([
                'user_id' => Auth::id(),
                'booking_id' => $request->booking_id,
                'paypal_order_id' => $orderData['id'],
                'amount' => $request->amount,
                'currency' => 'PHP',
                'status' => 'CREATED',
                'payment_method' => 'paypal',
            ]);

            return response()->json($orderData);

        } catch (\Exception $e) {
            Log::error('PayPal Create Order Exception: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment service temporarily unavailable.',
            ], 503);
        }
    }

    // Capture PayPal order
    public function captureOrder(Request $request)
    {
        $request->validate([
            'orderId' => 'required|string',
        ]);

        try {
            $baseUrl = config('paypal.base_url');
            $accessToken = $this->getAccessToken();

            $response = Http::withToken($accessToken)
                ->timeout(30)
                ->post($baseUrl . '/v2/checkout/orders/' . $request->orderId . '/capture');

            if (!$response->ok()) {
                Log::error('PayPal Capture Order Failed', [
                    'order_id' => $request->orderId,
                    'response' => $response->json()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to process payment.',
                    'details' => $response->json(),
                ], 500);
            }

            $data = $response->json();
            $capture = $data['purchase_units'][0]['payments']['captures'][0];

            // Update payment record
            $payment = Payment::where('paypal_order_id', $request->orderId)->first();
            if ($payment) {
                $payment->update([
                    'status' => $capture['status'],
                    'paypal_capture_id' => $capture['id'],
                    'payer_email' => $data['payer']['email_address'] ?? null,
                    'payer_name' => $data['payer']['name']['given_name'] . ' ' . $data['payer']['name']['surname'],
                    'completed_at' => now(),
                ]);
            }

            return response()->json([
                'success'   => true,
                'order_id'  => $request->orderId,
                'capture_id' => $capture['id'],
                'status'    => $capture['status'],
                'paypal'    => $data,
            ]);

        } catch (\Exception $e) {
            Log::error('PayPal Capture Order Exception: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Payment capture failed. Please try again.',
            ], 503);
        }
    }

    // Webhook handler for PayPal notifications
    public function webhook(Request $request)
    {
        $webhookBody = $request->getContent();
        $webhookEvent = json_decode($webhookBody, true);
        
        // Verify webhook signature (important for security)
        // Implement webhook verification here

        Log::info('PayPal Webhook Received', $webhookEvent);

        // Handle different webhook events
        switch ($webhookEvent['event_type']) {
            case 'PAYMENT.CAPTURE.COMPLETED':
                $this->handlePaymentCaptureCompleted($webhookEvent);
                break;
            case 'PAYMENT.CAPTURE.DENIED':
                $this->handlePaymentCaptureDenied($webhookEvent);
                break;
            case 'PAYMENT.CAPTURE.REFUNDED':
                $this->handlePaymentRefunded($webhookEvent);
                break;
        }

        return response()->json(['status' => 'success']);
    }

    protected function handlePaymentCaptureCompleted($event)
    {
        $capture = $event['resource'];
        $payment = Payment::where('paypal_capture_id', $capture['id'])->first();
        
        if ($payment) {
            $payment->update([
                'status' => 'COMPLETED',
                'completed_at' => now(),
            ]);
            
            // Update booking status or trigger other actions
            // event(new PaymentCompleted($payment));
        }
    }

    protected function handlePaymentCaptureDenied($event)
    {
        $capture = $event['resource'];
        $payment = Payment::where('paypal_capture_id', $capture['id'])->first();
        
        if ($payment) {
            $payment->update([
                'status' => 'FAILED',
                'failure_reason' => $capture['status_details']['reason'] ?? 'denied',
            ]);
        }
    }

    // Get payment status
    public function paymentStatus($orderId)
    {
        try {
            $payment = Payment::where('paypal_order_id', $orderId)
                ->where('user_id', Auth::id())
                ->firstOrFail();

            return response()->json([
                'status' => $payment->status,
                'amount' => $payment->amount,
                'completed_at' => $payment->completed_at,
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Payment not found.',
            ], 404);
        }
    }
}