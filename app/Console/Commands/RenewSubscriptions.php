<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Subscription;
use App\Models\PlanPrice;
use App\Models\Payment;
use App\Models\SubscriptionRenewalAttempt;
use App\Services\PayPalRenewalService;
use Illuminate\Support\Str;
use Throwable;

class RenewSubscriptions extends Command
{
    protected $signature = 'subscriptions:renew';

    protected $description = 'Renew due PayPal card subscriptions';

    public function handle(PayPalRenewalService $paypalService)
    {
        $subscriptions = Subscription::where('status', 'active')
            ->where('is_auto_renew', 1)
            ->whereNotNull('vault_id')
            ->whereNotNull('next_billing_date')
            ->where('next_billing_date', '<=', now())
            ->orderBy('next_billing_date')
            ->pluck('id');

        foreach ($subscriptions as $subscriptionId) {
            try {
                $this->renewSubscription(
                    $subscriptionId,
                    $paypalService
                );
            } catch (Throwable $e) {
                Log::error('Subscription renewal exception', [
                    'subscription_id' => $subscriptionId,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        $this->info('Subscription renewal process completed.');

        return self::SUCCESS;
    }

    private function renewSubscription($subscriptionId, $paypalService)
    {
        // Lock subscription so two workers cannot process it together.
        $subscription = DB::transaction(function () use ($subscriptionId) {

            $subscription = Subscription::whereKey($subscriptionId)
                ->lockForUpdate()
                ->first();

            if (
                !$subscription ||
                $subscription->status !== 'active' ||
                !$subscription->is_auto_renew ||
                !$subscription->vault_id ||
                !$subscription->next_billing_date ||
                $subscription->next_billing_date->isFuture()
            ) {
                return null;
            }

            $planPrice = PlanPrice::find($subscription->plan_price_id);

            if (!$planPrice || (int) $planPrice->days <= 0) {
                throw new \Exception('Invalid subscription plan price.');
            }

            $amount = number_format(
                (float) $planPrice->price, 2, '.', ''
            );

            // Stable key for this particular billing period.
            $renewalKey = 'SUB-' . $subscription->id . '-'
                . $subscription->next_billing_date->format('YmdHis');

            $attempt = SubscriptionRenewalAttempt::firstOrCreate(
                ['renewal_key' => $renewalKey],
                [
                    'subscription_id' => $subscription->id,
                    'amount' => $amount,
                    'currency' => 'USD',
                    'status' => 'processing',
                ]
            );

            // Do not charge an already completed attempt.
            if ($attempt->status === 'succeeded') {
                return null;
            }

            // Do not automatically retry a previously failed or
            // ambiguous request. Reconcile it first.
            if (!$attempt->wasRecentlyCreated) {
                return null;
            }

            $subscription->last_renewal_attempt_at = now();
            $subscription->save();

            return [
                'subscription' => $subscription,
                'planPrice' => $planPrice,
                'amount' => $amount,
                'renewalKey' => $renewalKey,
            ];
        });

        if (!$subscription) {
            return;
        }

        $record = $subscription['subscription'];
        $renewalKey = $subscription['renewalKey'];
        $attempt = SubscriptionRenewalAttempt::where(
            'renewal_key',
            $renewalKey
        )->firstOrFail();

        try {
            $result = $paypalService->charge(
                $record,
                $subscription['amount'],
                $renewalKey
            );

            DB::transaction(function () use (
                $record,
                $attempt,
                $result,
                $subscription
            ) {
                $attempt->update([
                    'paypal_order_id' => $result['order_id'],
                    'paypal_capture_id' => $result['capture_id'],
                    'status' => 'succeeded',
                    'processed_at' => now(),
                ]);

                // Use capture ID to prevent duplicate payment records.
                Payment::firstOrCreate(
                    [
                        'paypal_transaction_id' => $result['capture_id'],
                    ],
                    [
                        'user_id' => $record->user_id,
                        'subscription_id' => $record->id,
                        'amount' => $result['amount'],
                        'currency' => $result['currency'],
                        'status' => 'completed',
                        'payment_date' => now(),
                    ]
                );

                $record->next_billing_date = now()->addDays(
                    (int) $subscription['planPrice']->days
                );

                $record->last_payment_date = now();
                $record->renewal_failed_count = 0;
                $record->last_renewal_error = null;

                $record->save();
                
            });

            $this->info(
                "Subscription {$record->id} renewed successfully."
            );

        } catch (Throwable $e) {

            $attempt->update([
                'status' => 'failed',
                'error_message' => $e->getMessage(),
                'processed_at' => now(),
            ]);

            $record->increment('renewal_failed_count');

            $record->update([
                'last_renewal_error' => $e->getMessage(),
            ]);

            Log::error('Subscription renewal failed', [
                'subscription_id' => $record->id,
                'renewal_key' => $renewalKey,
                'error' => $e->getMessage(),
            ]);
        }
    }
}