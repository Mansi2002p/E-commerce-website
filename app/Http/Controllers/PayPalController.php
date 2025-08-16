<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; // To make HTTP requests


class PayPalController extends Controller
{
    //
   


    private $clientId;
    private $clientSecret;
    private $baseUrl;

    public function __construct()
    {
        $this->clientId = config('services.paypal.client_id', env('PAYPAL_CLIENT_ID'));
        $this->clientSecret = config('services.paypal.client_secret', env('PAYPAL_CLIENT_SECRET'));
        $this->baseUrl = env('PAYPAL_MODE') === 'sandbox' 
            ? 'https://api-m.sandbox.paypal.com' 
            : 'https://api-m.paypal.com';
    }

    // Create PayPal Order
    public function createOrder(Request $request)
    {
        $totalAmount = $request->input('amount'); // You can calculate the total amount dynamically

        // Step 1: Get Access Token
        $tokenResponse = Http::asForm()->withBasicAuth($this->clientId, $this->clientSecret)
            ->post("$this->baseUrl/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        $accessToken = $tokenResponse->json()['access_token'];

        // Step 2: Create an Order
        $orderResponse = Http::withToken($accessToken)->post("$this->baseUrl/v2/checkout/orders", [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'amount' => [
                        'currency_code' => env('PAYPAL_CURRENCY', 'USD'),
                        'value' => $totalAmount,
                    ],
                ],
            ],
            'application_context' => [
                'return_url' => env('PAYPAL_RETURN_URL'),
                'cancel_url' => env('PAYPAL_CANCEL_URL'),
            ],
        ]);

        $order = $orderResponse->json();

        if (isset($order['links'])) {
            foreach ($order['links'] as $link) {
                if ($link['rel'] === 'approve') {
                    return redirect($link['href']); // Redirect user to PayPal approval page
                }
            }
        }

        return redirect()->back()->with('error', 'Something went wrong. Please try again.');
    }

    // Capture Payment after Approval
    public function captureOrder(Request $request)
    {
        $token = $request->query('token'); // This token is provided by PayPal after approval

        // Step 1: Get Access Token
        $tokenResponse = Http::asForm()->withBasicAuth($this->clientId, $this->clientSecret)
            ->post("$this->baseUrl/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        $accessToken = $tokenResponse->json()['access_token'];

        // Step 2: Capture the Payment
        $captureResponse = Http::withToken($accessToken)
            ->post("$this->baseUrl/v2/checkout/orders/$token/capture");

        $capture = $captureResponse->json();

        if ($capture['status'] === 'COMPLETED') {
            // Save the order to your database
            // Clear the cart if needed
            return redirect()->route('order.confirmation')->with('success', 'Payment successful!');
        }

        return redirect()->route('checkout')->with('error', 'Payment failed. Please try again.');
    }

    // Handle Cancel URL
    public function cancelOrder()
    {
        return redirect()->route('checkout')->with('error', 'Payment cancelled.');
    }
}


