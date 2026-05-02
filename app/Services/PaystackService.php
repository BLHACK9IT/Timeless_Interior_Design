<?php
namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PaystackService
{
    protected $secretKey;
    protected $publicKey;
    protected $baseUrl;

    public function __construct()
    {
        $this->secretKey = config('paystack.secret_key');
        $this->publicKey = config('paystack.public_key');
        $this->baseUrl = 'https://api.paystack.co';
    }

    public function initializeTransaction(array $data)
    {
        try {
            Log::info('Paystack Initialization Request:', $data);

            $httpClient = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ]);

            // SSL and timeout configuration
            $caPath = storage_path('app/cacert.pem');
            $options = [
                'timeout' => 30,
                'connect_timeout' => 10,
            ];
            
            if (file_exists($caPath)) {
                $options['verify'] = $caPath;
            }

            $httpClient = $httpClient->withOptions($options);

            $response = $httpClient->post($this->baseUrl . '/transaction/initialize', $data);

            $responseData = $response->json();

            if (!$response->successful()) {
                Log::error('Paystack API Error - Status: ' . $response->status() . ' - Body: ' . $response->body());
                return [
                    'status' => false,
                    'message' => 'Payment service temporarily unavailable. Please try again.'
                ];
            }

            if (!$responseData['status']) {
                Log::error('Paystack Business Error: ' . ($responseData['message'] ?? 'Unknown error'));
                return [
                    'status' => false,
                    'message' => $responseData['message'] ?? 'Payment processing failed. Please try again.'
                ];
            }

            return $responseData;

        } catch (\Exception $e) {
            // Convert technical errors to user-friendly messages
            $userMessage = $this->convertToUserFriendlyError($e->getMessage());
            
            Log::error('Paystack Initialization Exception: ' . $e->getMessage());
            return [
                'status' => false, 
                'message' => $userMessage,
                'technical_error' => $e->getMessage() // Keep for logging
            ];
        }
    }


   public function verifyTransaction($reference)
    {
        try {
            $httpClient = Http::withHeaders([
                'Authorization' => 'Bearer ' . $this->secretKey,
                'Content-Type' => 'application/json',
            ]);

            $caPath = storage_path('app/cacert.pem');
            $options = ['timeout' => 30];
            
            if (file_exists($caPath)) {
                $options['verify'] = $caPath;
            }

            $httpClient = $httpClient->withOptions($options);

            $response = $httpClient->get($this->baseUrl . '/transaction/verify/' . $reference);

            if (!$response->successful()) {
                return [
                    'status' => false,
                    'message' => 'Unable to verify payment at this time. Please try again later.'
                ];
            }

            $responseData = $response->json();

            if (!$responseData['status']) {
                return [
                    'status' => false,
                    'message' => $responseData['message'] ?? 'Payment verification failed.'
                ];
            }

            return $responseData;

        } catch (\Exception $e) {
            $userMessage = $this->convertToUserFriendlyError($e->getMessage());
            
            Log::error('Paystack Verification Exception: ' . $e->getMessage());
            return [
                'status' => false, 
                'message' => $userMessage
            ];
        }
    }


    /**
     * Get CA certificate bundle path
     */
    private function getCABundlePath()
    {
        // First priority: Check Laravel storage
        $storagePath = storage_path('app/cacert.pem');
        if (file_exists($storagePath)) {
            return $storagePath;
        }

        // Second priority: Check common system locations
        $systemPaths = [
            ini_get('curl.cainfo'),
            ini_get('openssl.cafile'),
            'C:\cacert.pem', // Windows
            '/etc/ssl/certs/cacert.pem', // Linux
            '/usr/local/ssl/certs/cacert.pem', // Mac
            '/etc/pki/tls/certs/ca-bundle.crt', // CentOS/RHEL
        ];

        foreach ($systemPaths as $path) {
            if ($path && file_exists($path)) {
                return $path;
            }
        }

        // No CA bundle found
        Log::warning('No CA certificate bundle found in storage or system paths');
        return null;
    }

     
    /**
     * Convert technical cURL errors to user-friendly messages
     */
    private function convertToUserFriendlyError($technicalError)
    {
        $errorMap = [
            'cURL error 6' => 'Network connection error. Please check your internet connection and try again.',
            'cURL error 7' => 'Unable to connect to payment service. Please try again in a few moments.',
            'cURL error 28' => 'Payment service is taking too long to respond. Please try again.',
            'cURL error 35' => 'SSL connection error. Please try again or contact support.',
            'cURL error 60' => 'SSL certificate error. Please try again.',
            'Could not resolve host' => 'Network connectivity issue. Please check your internet connection.',
            'Connection timed out' => 'Payment service timeout. Please try again.',
            'Operation timed out' => 'Request timeout. Please try again.',
        ];

        // Check for specific error patterns
        foreach ($errorMap as $pattern => $userMessage) {
            if (str_contains($technicalError, $pattern)) {
                return $userMessage;
            }
        }

        // Default user-friendly message
        return 'Payment service is temporarily unavailable. Please try again in a few minutes. If the problem persists, contact our support team.';
    }

  
}