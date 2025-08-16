<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayPalService
{
    // PayPal API base URL
    private $baseUrl = 'https://api-m.sandbox.paypal.com';

    // Get access token from environment
    private $accessToken;

    public function __construct()
    {
        $this->accessToken = env('PAYPAL_ACCESS_TOKEN');
    }

    /**
     * Make a PayPal API request.
     */
    private function makeRequest($method, $endpoint, $data = [])
    {
        $url = $this->baseUrl . $endpoint;
        
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->accessToken,
            'Content-Type' => 'application/json'
        ])->$method($url, $data);

        // Check if the request was successful
        if ($response->successful()) {
            return $response->json();
        }

        // Log error and return failure message
        Log::error('PayPal API Error: ' . $response->body());
        return ['error' => 'An error occurred while communicating with PayPal.'];
    }

    /**
     * Create PayPal order
     */
    public function createOrder($amount)
    {
        $data = [
            'intent' => 'CAPTURE',
            'purchase_units' => [
                [
                    'reference_id' => uniqid(),
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => $amount,
                    ]
                ]
            ],
            'payment_source' => [
                'paypal' => [
                    'experience_context' => [
                        'payment_method_preference' => 'IMMEDIATE_PAYMENT_REQUIRED',
                        'brand_name' => 'My E-commerce',
                        'locale' => 'en-US',
                        'landing_page' => 'LOGIN',
                        'shipping_preference' => 'SET_PROVIDED_ADDRESS',
                        'user_action' => 'PAY_NOW',
                        'return_url' => route('paypal.captureOrder'),
                        'cancel_url' => route('paypal.cancelOrder'),
                    ]
                ]
            ]
        ];

        return $this->makeRequest('post', '/v2/checkout/orders', $data);
    }

    /**
     * Capture PayPal order
     */
    public function captureOrder($orderId)
    {
        return $this->makeRequest('post', "/v2/checkout/orders/$orderId/capture");
    }
}
