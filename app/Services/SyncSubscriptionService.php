<?php

namespace App\Services;

use App\Models\Subscription;
use App\Models\ClientUser;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;


use RuntimeException;
use Throwable;

class SyncSubscriptionService
{
    protected array $sites = [
        'https://dash.zx24.net/sync',
        // 'https://buggiiptv.com/sync',
    ];

    protected ?string $secret;

    public function __construct()
    {
        $this->secret = config('services.sync.secret');
    }

    /**
     * Send subscription data to multiple websites.
     */
    protected function sendToSites(
        string $endpoint,
        array $data,
        string $logPrefix
    ): array {
        $results = [];

        foreach ($this->sites as $site) {

            $site = rtrim($site, '/');

            try {

                $response = Http::timeout(30)
                    ->connectTimeout(10)
                    ->post($site . '/' . ltrim($endpoint, '/'), [
                        'data'   => $data,
                        'secret' => $this->secret,
                    ]);

                if (! $response->successful()) {

                    Log::error($logPrefix . ' Sync Failed', [
                        'site'   => $site,
                        'status' => $response->status(),
                        'body'   => $response->body(),
                    ]);

                    $results[$site] = [
                        'success' => false,
                        'status'  => $response->status(),
                    ];

                    continue;
                }

                Log::info($logPrefix . ' Synced Successfully', [
                    'site'            => $site,
                    'subscription_id' => $data['id'] ?? null,
                    'action'          => $data['action'] ?? null,
                ]);

                $results[$site] = [
                    'success'  => true,
                    'status'   => $response->status(),
                    'response' => $response->json(),
                ];

            } catch (Throwable $e) {

                Log::error($logPrefix . ' Sync Exception', [
                    'site'  => $site,
                    'error' => $e->getMessage(),
                ]);

                $results[$site] = [
                    'success' => false,
                    'error'   => $e->getMessage(),
                ];
            }
        }

        $successful = collect($results)
            ->contains(fn ($result) => $result['success'] === true);

        if (! $successful) {
            throw new RuntimeException(
                $logPrefix . ' failed on all configured sites.'
            );
        }

        return $results;
    }

    /**
     * Sync subscription.
     */
    public function syncSubscriptions(
        Subscription $subscription,
        string $action = 'create',
        bool $throw = false
    ): ?array {

        $subscription->loadMissing([
            'user',
            'plan',
            'planPrice',
        ]);

        $plan = $subscription->plan;
        $price = $subscription->planPrice;
        $user = ClientUser::where('login_pin', $subscription->login_pin)->first();

        $payload = [
            'action' => $action,

            'id' => $subscription->id,

            'subscription' => [
                'id'                     => $subscription->id,
                'user_id'                => $subscription->user_id,
                'plan_id'                => $subscription->plan_id,
                'login_pin'              => $subscription->login_pin,
                'login_pin_app'          => $subscription->login_pin_app,
                'plan_price_id'          => $subscription->plan_price_id,
                'paypal_subscription_id' => $subscription->paypal_subscription_id,
                'paypal_plan_id'         => $subscription->paypal_plan_id,

                'status'                 => $subscription->status,
                'start_date'             => $subscription->start_date,
                'next_billing_date'      => $subscription->next_billing_date,
                'last_payment_date'      => $subscription->last_payment_date,

                'billing_cycle'          => $subscription->billing_cycle,
                'amount'                 => $subscription->amount,
                'currency'               => $subscription->currency,
                'is_auto_renew'          => $subscription->is_auto_renew,
            ],

            'user' => [
                'id'    => $user?->id,
                'name'  => $user?->name,
                'email' => $user?->email,
            ],

            'plan' => [
                'id'   => $plan?->id,
                'name' => $plan?->name,
            ],

            'price' => [
                'id'           => $price?->id,
                'payment_type' => $price?->payment_type,
                'price'        => $price?->price,
                'days'         => $price?->days,
            ],

            'synced_at' => now()->toIso8601String(),
        ];

        try {

            return $this->sendToSites(
                'subscription',
                $payload,
                'Subscription'
            );

        } catch (Throwable $e) {

            if ($throw) {
                throw $e;
            }

            Log::error('Subscription Sync Failed', [
                'subscription_id' => $subscription->id,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }
}
