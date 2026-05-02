<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\PaystackService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaystackWebhookController extends Controller
{
    public function handleWebhook(Request $request)
    {
        Log::info('Paystack Webhook Received:', $request->all());

        // Verify the event is from Paystack
        if (!$this->verifyWebhook($request)) {
            Log::error('Paystack Webhook Verification Failed');
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        $event = $request->input('event');
        $data = $request->input('data');

        // Handle different webhook events
        switch ($event) {
            case 'charge.success':
                return $this->handleSuccessfulCharge($data);
            
            case 'transfer.success':
                return $this->handleSuccessfulTransfer($data);
            
            default:
                Log::info('Unhandled Paystack Webhook Event: ' . $event);
                return response()->json(['status' => 'ignored']);
        }
    }

    private function handleSuccessfulCharge($data)
    {
        $reference = $data['reference'];
        
        // Find order by reference
        $order = Order::where('order_number', $reference)->first();
        
        if ($order && $order->payment_status !== 'paid') {
            $order->markAsPaid([
                'reference' => $data['reference'],
                'channel' => $data['channel']
            ]);
            
            Log::info('Order marked as paid via webhook: ' . $order->id);
        }

        return response()->json(['status' => 'success']);
    }

    private function verifyWebhook(Request $request)
    {
        // For production, verify webhook signature
        $computedSignature = hash_hmac('sha512', $request->getContent(), config('paystack.secret_key'));
        
        return hash_equals($computedSignature, $request->header('x-paystack-signature'));
    }
}