<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

/**
 * Service for interacting with the M-Pesa Daraja API.
 */
class MpesaService
{
    /**
     * Get OAuth2 Access Token from Safaricom.
     */
    public static function getAccessToken(): ?string
    {
        $consumerKey = env('MPESA_CONSUMER_KEY');
        $consumerSecret = env('MPESA_CONSUMER_SECRET');
        $env = env('MPESA_ENV', 'sandbox');

        $url = $env === 'sandbox'
            ? 'https://sandbox.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials'
            : 'https://api.safaricom.co.ke/oauth/v1/generate?grant_type=client_credentials';

        try {
            $response = Http::withBasicAuth($consumerKey, $consumerSecret)->get($url);

            if ($response->successful()) {
                return $response->json('access_token');
            }

            Log::error('M-Pesa Token Error: ' . $response->body());
        } catch (\Exception $e) {
            Log::error('M-Pesa Token Exception: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Initiate an STK push to the given phone for the specified amount.
     */
    public static function stkPush(string $phone, float $amount, int $serviceId)
    {
        $accessToken = self::getAccessToken();
        if (!$accessToken) {
            throw new \Exception('Could not generate M-Pesa access token.');
        }

        $env = env('MPESA_ENV', 'sandbox');
        $shortCode = env('MPESA_SHORTCODE');
        $passkey = env('MPESA_PASSKEY');
        $callback = env('MPESA_CALLBACK_URL');
        $timestamp = Carbon::now()->format('YmdHis');
        $password = base64_encode($shortCode . $passkey . $timestamp);

        // Normalize phone: 07XXXXXXXX -> 2547XXXXXXXX or +2547... -> 2547...
        $phone = preg_replace('/^\+/', '', $phone);
        if (str_starts_with($phone, '0')) {
            $phone = '254' . substr($phone, 1);
        }

        $url = $env === 'sandbox'
            ? 'https://sandbox.safaricom.co.ke/mpesa/stkpush/v1/processrequest'
            : 'https://api.safaricom.co.ke/mpesa/stkpush/v1/processrequest';

        $payload = [
            'BusinessShortCode' => $shortCode,
            'Password' => $password,
            'Timestamp' => $timestamp,
            'TransactionType' => env('MPESA_TRANSACTION_TYPE', 'CustomerPayBillOnline'),
            'Amount' => (int) round($amount),
            'PartyA' => $phone,
            'PartyB' => $shortCode,
            'PhoneNumber' => $phone,
            'CallBackURL' => $callback,
            'AccountReference' => 'AGMS-' . $serviceId,
            'TransactionDesc' => 'Garage Service Payment',
        ];

        Log::info('Initiating M-Pesa STK Push to ' . $phone . ' for amount ' . $amount, ['payload' => $payload]);

        try {
            $response = Http::withToken($accessToken)->post($url, $payload);

            if ($response->successful()) {
                Log::info('STK Push Initiated Successfully: ' . $response->body());
                return $response->json();
            }

            $errorBody = $response->json();
            $errorMessage = $errorBody['errorMessage'] ?? $errorBody['CustomerMessage'] ?? 'Unknown error';
            Log::error('M-Pesa STK Push Error: ' . $response->body());
            throw new \Exception('M-Pesa API Error: ' . $errorMessage);
        } catch (\Exception $e) {
            Log::error('M-Pesa STK Push Exception: ' . $e->getMessage());
            throw $e;
        }
    }
}
