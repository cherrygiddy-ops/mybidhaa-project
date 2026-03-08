<?php

namespace Botble\Mpesa\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class MpesaService
{
    protected $consumerKey;
    protected $consumerSecret;
    protected $shortcode;
    protected $passkey;
    protected $environment;
    protected $baseUrl;

    public function __construct()
    {
        $this->consumerKey = setting('payment_mpesa_consumer_key') ?? config('mpesa.consumer_key');
        $this->consumerSecret = setting('payment_mpesa_consumer_secret') ?? config('mpesa.consumer_secret');
        $this->shortcode = setting('payment_mpesa_shortcode') ?? config('mpesa.shortcode');
        $this->passkey = setting('payment_mpesa_passkey') ?? config('mpesa.passkey');
        $this->environment = setting('payment_mpesa_environment', 'sandbox') ?? config('mpesa.environment');
        
        $this->baseUrl = $this->environment === 'live' 
            ? 'https://api.safaricom.co.ke' 
            : 'https://sandbox.safaricom.co.ke';
    }

    public function getAccessToken()
    {
        return Cache::remember('mpesa_access_token', 3500, function () {
            $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';
            
            $response = Http::withBasicAuth($this->consumerKey, $this->consumerSecret)
                ->get($url);

            if ($response->successful()) {
                return $response->json()['access_token'];
            }

            throw new \Exception('Failed to get M-Pesa access token');
        });
    }

    public function stkPush($phoneNumber, $amount, $accountReference, $orderId)
    {
        try {
            $token = $this->getAccessToken();
            $timestamp = date('YmdHis');
            $password = base64_encode($this->shortcode . $this->passkey . $timestamp);

            // Format phone number to 254XXXXXXXXX
            $phone = $this->formatPhoneNumber($phoneNumber);

            $url = $this->baseUrl . '/mpesa/stkpush/v1/processrequest';
            
            $response = Http::withToken($token)
                ->post($url, [
                    'BusinessShortCode' => $this->shortcode,
                    'Password' => $password,
                    'Timestamp' => $timestamp,
                    'TransactionType' => 'CustomerPayBillOnline',
                    'Amount' => (int)$amount,
                    'PartyA' => $phone,
                    'PartyB' => $this->shortcode,
                    'PhoneNumber' => $phone,
                    'CallBackURL' => route('mpesa.callback'),
                    'AccountReference' => $accountReference,
                    'TransactionDesc' => 'Payment for Order #' . $orderId,
                ]);

            $data = $response->json();

            if (isset($data['ResponseCode']) && $data['ResponseCode'] == '0') {
                // Store checkout request ID for later verification
                Cache::put('mpesa_checkout_' . $orderId, $data['CheckoutRequestID'], 600);
                
                return [
                    'success' => true,
                    'data' => $data,
                    'message' => 'STK Push sent successfully'
                ];
            }

            return [
                'success' => false,
                'message' => $data['errorMessage'] ?? $data['ResponseDescription'] ?? 'Payment failed'
            ];

        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push Error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Failed to initiate payment: ' . $e->getMessage()
            ];
        }
    }

    public function handleCallback($data)
    {
        Log::info('M-Pesa Callback Data:', $data);

        if (!isset($data['Body']['stkCallback'])) {
            return false;
        }

        $callback = $data['Body']['stkCallback'];
        $resultCode = $callback['ResultCode'];
        $checkoutRequestID = $callback['CheckoutRequestID'];

        // Find the order associated with this checkout request
        // You'll need to implement this based on your order system
        
        if ($resultCode == 0) {
            // Payment successful
            $metadata = $callback['CallbackMetadata']['Item'] ?? [];
            
            // Extract payment details
            $mpesaCode = '';
            $phoneNumber = '';
            
            foreach ($metadata as $item) {
                if ($item['Name'] == 'MpesaReceiptNumber') {
                    $mpesaCode = $item['Value'];
                }
                if ($item['Name'] == 'PhoneNumber') {
                    $phoneNumber = $item['Value'];
                }
            }

            // Update order status to paid
            // This is where you'd update your order in the database
            
            Log::info("M-Pesa payment successful. Receipt: $mpesaCode");
            return true;
        } else {
            // Payment failed
            Log::error('M-Pesa payment failed: ' . $callback['ResultDesc']);
            return false;
        }
    }

    public function checkPaymentStatus($orderId)
    {
        $checkoutRequestID = Cache::get('mpesa_checkout_' . $orderId);
        
        if (!$checkoutRequestID) {
            return ['status' => 'unknown', 'message' => 'No payment request found'];
        }

        // Here you would query M-Pesa API to check status
        // For now, we'll return pending
        return ['status' => 'pending', 'message' => 'Payment pending'];
    }

    protected function formatPhoneNumber($phone)
    {
        // Remove any spaces, dashes, or plus signs
        $phone = preg_replace('/[\s\-\+]/', '', $phone);
        
        // If starts with 0, replace with 254
        if (substr($phone, 0, 1) === '0') {
            $phone = '254' . substr($phone, 1);
        }
        
        // If doesn't start with 254, add it
        if (substr($phone, 0, 3) !== '254') {
            $phone = '254' . $phone;
        }
        
        return $phone;
    }
}
