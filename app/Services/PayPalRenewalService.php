<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Exception;

class PayPalRenewalService
{
    public function charge($subscription, $amount, $renewalKey)
    {
        $paypal = new PayPalService();

        $token = $paypal->getAccessToken();

        if (!$token) {
            throw new Exception('PayPal access token unavailable.');
        }

        $storedCredential = [
            'payment_initiator' => 'MERCHANT',
            'payment_type' => 'RECURRING',
            'usage' => 'SUBSEQUENT',
            'usage_pattern' => 'SUBSCRIPTION_PREPAID',
        ];

        // Add previous network reference when available.
        if ($subscription->paypal_network_transaction_id) {
            $networkReference = [
                'id' => $subscription->paypal_network_transaction_id,
            ];

            if ($subscription->paypal_network_transaction_network) {
                $networkReference['network'] =
                    $subscription->paypal_network_transaction_network;
            }

            if ($subscription->paypal_network_transaction_date) {
                $networkReference['date'] =
                    $subscription->paypal_network_transaction_date;
            }

            $storedCredential['previous_network_transaction_reference'] =
                $networkReference;
        }

        $payload = [
            'intent' => 'CAPTURE',

            'purchase_units' => [
                [
                    'invoice_id' => $renewalKey,
                    'description' => 'Subscription renewal',
                    'amount' => [
                        'currency_code' => 'USD',
                        'value' => $amount,
                    ],
                ],
            ],

            'payment_source' => [
                'card' => [
                    'vault_id' => $subscription->vault_id,
                    'stored_credential' => $storedCredential,
                ],
            ],
        ];

        $response = Http::withToken($token)
            ->acceptJson()
            ->asJson()
            ->withHeaders([
                'PayPal-Request-Id' => $renewalKey,
                'Prefer' => 'return=representation',
            ])
            ->timeout(60)
            ->post(
                config('services.paypal.base_url') . '/v2/checkout/orders',
                $payload
            );

        if (!$response->successful()) {
            Log::error('PayPal renewal failed', [
                'subscription_id' => $subscription->id,
                'renewal_key' => $renewalKey,
                'response' => $response->json(),
            ]);

            throw new Exception(
                $response->json('message')
                ?? 'PayPal renewal request failed.'
            );
        }

        $data = $response->json();

        $capture = data_get(
            $data,
            'purchase_units.0.payments.captures.0'
        );

        if (
            data_get($data, 'status') !== 'COMPLETED' ||
            data_get($capture, 'status') !== 'COMPLETED'
        ) {
            throw new Exception(
                'PayPal payment was not completed. Order status: '
                . data_get($data, 'status', 'UNKNOWN')
            );
        }

        return [
            'order_id' => data_get($data, 'id'),
            'capture_id' => data_get($capture, 'id'),
            'amount' => data_get($capture, 'amount.value', $amount),
            'currency' => data_get($capture, 'amount.currency_code', 'USD'),
            'capture' => $capture,
        ];
    }
}