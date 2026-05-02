<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class StripeService
{
    private string $secretKey;
    private string $baseUrl = 'https://api.stripe.com/v1';

    public function __construct()
    {
        $this->secretKey = config('services.stripe.secret', '');
    }

    /**
     * Créer une session Stripe Checkout
     */
    public function createCheckoutSession(array $lineItems, array $metadata = [], string $successUrl = '', string $cancelUrl = ''): array
    {
        $params = [
            'mode'                => 'payment',
            'success_url'         => $successUrl,
            'cancel_url'          => $cancelUrl,
            'payment_method_types[]' => 'card',
            'locale'              => 'fr',
        ];

        // Line items
        foreach ($lineItems as $i => $item) {
            $params["line_items[{$i}][price_data][currency]"]                  = 'eur';
            $params["line_items[{$i}][price_data][product_data][name]"]        = $item['name'];
            $params["line_items[{$i}][price_data][unit_amount]"]               = (int) round($item['price'] * 100);
            $params["line_items[{$i}][quantity]"]                              = $item['quantity'];
        }

        // Métadonnées
        foreach ($metadata as $key => $value) {
            $params["metadata[{$key}]"] = $value;
        }

        $response = Http::withBasicAuth($this->secretKey, '')
            ->asForm()
            ->post("{$this->baseUrl}/checkout/sessions", $params);

        if ($response->failed()) {
            throw new \RuntimeException('Stripe error: ' . $response->json('error.message', 'Unknown error'));
        }

        return $response->json();
    }

    /**
     * Récupérer une session Checkout
     */
    public function retrieveSession(string $sessionId): array
    {
        $response = Http::withBasicAuth($this->secretKey, '')
            ->get("{$this->baseUrl}/checkout/sessions/{$sessionId}");

        if ($response->failed()) {
            throw new \RuntimeException('Stripe error: ' . $response->json('error.message', 'Unknown error'));
        }

        return $response->json();
    }
}
