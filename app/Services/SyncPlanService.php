<?php

namespace App\Services;

use App\Models\PackagePlan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class SyncPlanService
{
    protected array $sites = [
        'https://dash.zx24.net/sync',
        'https://dash.xyzplayers.com/sync',
    ];

    protected ?string $secret;

    public function __construct()
    {
        $this->secret = env('SYNC_SECRET');
    }

    /**
     * Send data to multiple sites independently.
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
                        'data'   => $data,
                    ]);

                    $results[$site] = [
                        'success' => false,
                        'status'  => $response->status(),
                    ];

                    continue;
                }

                Log::info($logPrefix . ' Synced Successfully', [
                    'site'   => $site,
                    'plan_id' => $data['id'] ?? $data['plan']['id'] ?? null,
                    'action' => $data['action'] ?? null,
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

                continue;
            }
        }

        // Throw only when every configured site failed.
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
     * Sync package plan to all sites.
     */
    public function sync(array $data): array
    {
        return $this->sendToSites(
            'package-plan',
            $data,
            'Package Plan'
        );
    }

    /**
     * Sync package plan model.
     */
    public function syncPackagePlan(
        PackagePlan $plan,
        string $action = 'update',
        bool $throw = false
    ): ?array {
        $plan->loadMissing(['planPrices', 'features']);

        $payload = [
            'action'     => $action,
            'id'         => $plan->id,
            'name'       => $plan->name,
            'type'       => $plan->type,
            'short_desc' => $plan->short_desc,
            'status'     => $plan->status,
            'deleted'    => ! empty($plan->deleted_at),

            'prices' => $plan->planPrices
                ->where('status', 1)
                ->map(fn ($price) => [
                    'payment_type'   => $price->payment_type,
                    'price'          => $price->price,
                    'days'           => $price->days,
                    'paypal_plan_id' => $price->paypal_plan_id,
                ])
                ->values()
                ->all(),

            'features' => $plan->features
                ->map(fn ($feature) => [
                    'feature_id' => $feature->feature_id
                        ?? $feature->id,
                    'payment_type' => $feature->payment_type ?? null,
                ])
                ->values()
                ->all(),

            'synced_at' => now()->toIso8601String(),
        ];

        try {
            return $this->sync($payload);
        } catch (Throwable $e) {
            if ($throw) {
                throw $e;
            }

            // Do not block the local plan operation
            // if all remote sites are unavailable.
            return null;
        }
    }

    /**
     * Sync user plan updates to all sites.
     */
    public function syncUpdatePlan($user, $plan, $creater): array
    {
        $data = [
            'user_id' => $user->id,

            'plan' => [
                'id'                  => $plan->id,
                'plan_id'             => $plan->plan_id,
                'user_id'             => $plan->user_id,
                'plan_original_price' => $plan->plan_original_price,
                'plan_validity'       => $plan->plan_validity,
                'role'                => $plan->role,
                'plan_purchase_price' => $plan->plan_purchase_price,
                'plan_purchased_by'   => $plan->plan_purchased_by,
                'plan_end_date'       => $plan->plan_end_date,
                'status'              => $plan->status,
            ],

            'wallet_amount' => $creater->role != 1
                ? ($user->current_amount ?? 0)
                : null,

            'creator_role' => $creater->role,
        ];

        return $this->sendToSites(
            'update-plan',
            $data,
            'Update Plan'
        );
    }
}
