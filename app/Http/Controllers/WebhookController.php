<?php

namespace App\Http\Controllers;

use App\Mail\OrderConfirmation;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class WebhookController extends Controller
{
    public function stripe(Request $request)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        // Verify signature if webhook secret is configured
        if ($secret && $sigHeader) {
            if (! $this->verifyStripeSignature($payload, $sigHeader, $secret)) {
                Log::warning('Stripe webhook: invalid signature');
                return response('Invalid signature', 400);
            }
        }

        $event = json_decode($payload, true);

        if (! isset($event['type'])) {
            return response('Invalid payload', 400);
        }

        match ($event['type']) {
            'checkout.session.completed' => $this->handleCheckoutCompleted($event['data']['object']),
            'payment_intent.payment_failed' => $this->handlePaymentFailed($event['data']['object']),
            default => null,
        };

        return response('OK', 200);
    }

    private function handleCheckoutCompleted(array $session): void
    {
        $order = Order::where('stripe_session_id', $session['id'])->first();

        if (! $order || $order->isPaid()) {
            return;
        }

        $order->update([
            'payment_status'        => 'paid',
            'stripe_payment_intent' => $session['payment_intent'] ?? null,
            'paid_at'               => now(),
            'status'                => 'processing',
        ]);

        // Send confirmation email
        try {
            Mail::to($order->email)->send(new OrderConfirmation($order));
        } catch (\Throwable $e) {
            Log::error('Order confirmation email failed: ' . $e->getMessage(), ['order_id' => $order->id]);
        }

        Log::info('Order paid via webhook', ['order_id' => $order->id, 'order_number' => $order->order_number]);
    }

    private function handlePaymentFailed(array $paymentIntent): void
    {
        $order = Order::where('stripe_payment_intent', $paymentIntent['id'])->first();

        if ($order) {
            $order->update(['payment_status' => 'failed']);
            Log::warning('Payment failed', ['order_id' => $order->id]);
        }
    }

    private function verifyStripeSignature(string $payload, string $sigHeader, string $secret): bool
    {
        $parts     = explode(',', $sigHeader);
        $timestamp = null;
        $signatures = [];

        foreach ($parts as $part) {
            [$key, $value] = explode('=', $part, 2);
            if ($key === 't') {
                $timestamp = $value;
            } elseif ($key === 'v1') {
                $signatures[] = $value;
            }
        }

        if (! $timestamp || empty($signatures)) {
            return false;
        }

        // Reject events older than 5 minutes
        if (abs(time() - (int) $timestamp) > 300) {
            return false;
        }

        $signedPayload = "{$timestamp}.{$payload}";
        $expected      = hash_hmac('sha256', $signedPayload, $secret);

        foreach ($signatures as $sig) {
            if (hash_equals($expected, $sig)) {
                return true;
            }
        }

        return false;
    }
}
