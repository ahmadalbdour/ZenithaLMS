<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Webhook Routes for Payment Processors
Route::prefix('webhooks')->group(function () {
    // Stripe Webhooks
    Route::post('/stripe', function (Request $request) {
        // The Stripe SDK is optional; without it no signature can be verified
        if (! class_exists(\Stripe\Webhook::class) || ! config('services.stripe.webhook_secret')) {
            return response()->json(['error' => 'Stripe is not configured'], 503);
        }

        $payload = $request->getContent();
        $sigHeader = $request->header('stripe-signature');
        $event = null;

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                config('services.stripe.webhook_secret')
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        }

        // Handle different webhook events
        switch ($event->type) {
            case 'payment_intent.succeeded':
                // Handle successful payment
                break;
            case 'payment_intent.payment_failed':
                // Handle failed payment
                break;
            case 'payment_method.attached':
                // Handle payment method attached
                break;
            case 'payout.created':
                // Handle payout created
                break;
            case 'payout.failed':
                // Handle payout failed
                break;
        }

        return response()->json(['status' => 'success']);
    });

    // PayPal Webhooks
    Route::post('/paypal', function (Request $request) {
        // Handle PayPal webhooks
        $payload = $request->getContent();
        
        // Parse PayPal webhook
        $webhookData = json_decode($payload, true);
        
        // Handle different webhook events
        if (isset($webhookData['event_type'])) {
            switch ($webhookData['event_type']) {
                case 'PAYMENT.SALE.COMPLETED':
                    // Handle completed payment
                    break;
                case 'PAYMENT.SALE.DENIED':
                    // Handle denied payment
                    break;
                case 'MASS_PAY.PAYOUT.CREATED':
                    // Handle payout created
                    break;
            }
        }

        return response()->json(['status' => 'success']);
    });

    // Wise Webhooks
    Route::post('/wise', function (Request $request) {
        // Handle Wise webhooks
        $payload = $request->getContent();
        
        // Parse Wise webhook
        $webhookData = json_decode($payload, true);
        
        // Handle different webhook events
        if (isset($webhookData['event_type'])) {
            switch ($webhookData['event_type']) {
                case 'transfer.state_changed':
                    // Handle transfer state change
                    break;
                case 'payout.item.created':
                    // Handle payout item created
                    break;
            }
        }

        return response()->json(['status' => 'success']);
    });
});
