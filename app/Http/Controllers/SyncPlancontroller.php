<?php

namespace App\Http\Controllers;

use App\Models\PackagePlan;
use App\Models\PlanPrice;
use App\Models\ClientUser;

use App\Models\Subscription;
use App\Models\UserPlanDetails;

use App\Models\PackageFeaturesRelation;
use App\Services\SyncPlanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SyncPlanController extends Controller
{
    protected SyncPlanService $syncPlanService;

    public function __construct(SyncPlanService $syncPlanService)
    {
        $this->syncPlanService = $syncPlanService;
    }

    /**
     * Manually re-sync a single plan.
     * Route example: POST /admin/plans/{id}/sync
     */


    public function packagePlan(Request $request){
        if ($request->secret !== env('SYNC_SECRET')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $validated = $request->validate([
            'data'                 => ['required', 'array'],
            'data.id'               => ['required'],
            'data.name'             => ['required', 'string'],
            'data.action'           => ['required', 'string', 'in:create,update,status_update,delete,manual_sync'],
            'data.type'             => ['nullable', 'string'],
            'data.short_desc'       => ['nullable', 'string'],
            'data.status'           => ['nullable'],
            'data.deleted'          => ['nullable', 'boolean'],
            'data.prices'           => ['nullable', 'array'],
            'data.prices.*.payment_type'   => ['required_with:data.prices', 'string'],
            'data.prices.*.price'          => ['required_with:data.prices', 'numeric'],
            'data.features'         => ['nullable', 'array'],
        ]);

        $data = $validated['data'];

        try {
            //code...
            $plan = DB::transaction(function () use ($data){
                $plan = PackagePlan::withTrashed()
                    ->where('id', $data['id'])
                    ->first();
 
                // ── 4. Handle deletes first and bail out early ────────────
                if ($data['action'] === 'delete' || ! empty($data['deleted'])) {
                    if ($plan && ! $plan->trashed()) {
                        $plan->delete();
 
                        Log::info('ZX24 Sync: plan soft-deleted', ['id' => $data['id']]);
                    }
 
                    return $plan;
                }

                if (! $plan) {
                    $plan = new PackagePlan();
                    // $plan->external_id = $data['id'];
                } elseif ($plan->trashed()) {
                    // Plan was previously deleted on the source side and has
                    // now come back (e.g. re-created) — restore it.
                    $plan->restore();
                }
    
                $plan->name       = $data['name'];
                $plan->type       = $data['type'] ?? $plan->type;
                $plan->short_desc = $data['short_desc'] ?? null;
                $plan->status     = $data['status'] ?? 1;
                $plan->save();
    
    
                PlanPrice::where('plan_id', $plan->id)->delete();
     
                foreach ($data['prices'] ?? [] as $price) {
                    PlanPrice::create([
                        'plan_id'        => $plan->id,
                        'payment_type'   => $price['payment_type'],
                        'price'          => $price['price'],
                        'days'           => $price['days'] ?? null,
                        'paypal_plan_id' => $price['paypal_plan_id'] ?? null,
                        'status'         => 1,
                    ]);
                }
    
                PackageFeaturesRelation::where('package_id', $plan->id)->delete();
     
                foreach ($data['features'] ?? [] as $feature) {
                    if (empty($feature['feature_id'])) {
                        continue;
                    }
    
                    PackageFeaturesRelation::create([
                        'package_id'   => $plan->id,
                        'feature_id'   => $feature['feature_id'],
                        'payment_type' => $feature['payment_type'] ?? null,
                    ]);
                }
    
                Log::info('ZX24 Sync: plan mirrored successfully', [
                    'external_id' => $data['id'],
                    'local_id'    => $plan->id,
                    'action'      => $data['action'],
                ]);
    
                return $plan;
            });

            return response()->json([
                'message' => 'Plan synced successfully.',
                'plan_id' => $plan?->id,
            ]);

            


        } catch (\Throwable $th) {
            //throw $th;
            Log::error('ZX24 Sync: failed to mirror plan', [
                'external_id' => $data['id'] ?? null,
                'error'       => $e->getMessage(),
            ]);
 
            return response()->json([
                'message' => 'Failed to sync plan: '.$e->getMessage(),
            ], 500);
        }



    }

    public function updatePlan(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Secret
        |--------------------------------------------------------------------------
        */

        if ($request->secret !== env('SYNC_SECRET')) {

            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }


        /*
        |--------------------------------------------------------------------------
        | Validate Data
        |--------------------------------------------------------------------------
        */

        $data = $request->data;

        if (!$data) {

            return response()->json([
                'status' => false,
                'message' => 'Invalid sync data'
            ], 422);
        }


        $userId = $data['user_id'] ?? null;
        $planData = $data['plan'] ?? null;
        $creatorRole = $data['creator_role'] ?? null;
        $walletAmount = $data['wallet_amount'] ?? null;

        if (!$userId || !$planData) {

            return response()->json([
                'status' => false,
                'message' => 'User or plan data missing'
            ], 422);
        }


        try {

            DB::beginTransaction();


            /*
            |--------------------------------------------------------------------------
            | Find User
            |--------------------------------------------------------------------------
            */

            $user = ClientUser::find($userId);

            if (!$user) {

                DB::rollBack();

                Log::error('Update Plan Sync - User Not Found', [
                    'user_id' => $userId,
                ]);

                return response()->json([
                    'status' => false,
                    'message' => 'User not found',
                    'user_id' => $userId
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | Deactivate Existing Plans
            |--------------------------------------------------------------------------
            */

            UserPlanDetails::where('user_id', $userId)
                ->update([
                    'status' => 0
                ]);


            /*
            |--------------------------------------------------------------------------
            | Create New Plan
            |--------------------------------------------------------------------------
            */

            $plan = new UserPlanDetails();
            $plan->plan_id = $planData['plan_id'];
            $plan->user_id = $userId;
            $plan->plan_original_price = $planData['plan_original_price'] ?? 0;
            $plan->plan_validity = $planData['plan_validity'] ?? 0;
            $plan->role = $planData['role'] ?? null;
            $plan->plan_purchase_price = $planData['plan_purchase_price'] ?? 0;
            $plan->plan_purchased_by = $planData['plan_purchased_by'] ?? null;
            $plan->plan_end_date = $planData['plan_end_date'] ?? null;
            $plan->status = 1;
            $plan->save();


            /*
            |--------------------------------------------------------------------------
            | Wallet Sync
            |--------------------------------------------------------------------------
            |
            | Superadmin (role 1):
            |     No wallet update
            |
            | Other roles:
            |     Set exact wallet amount received from Site 1
            |
            */

            if ($creatorRole != 1 && $walletAmount !== null) {

                $user->current_amount = $walletAmount;

                $user->save();
            }


            /*
            |--------------------------------------------------------------------------
            | Commit
            |--------------------------------------------------------------------------
            */

            DB::commit();


            Log::info('Update Plan Synced Successfully', [
                'user_id' => $userId,
                'plan_id' => $plan->id,
                'actual_plan_id' => $plan->plan_id,
                'creator_role' => $creatorRole,
                'wallet_amount' => $creatorRole != 1
                    ? $walletAmount
                    : null,
            ]);


            return response()->json([
                'status' => true,
                'message' => 'Plan synced successfully',
                'data' => [
                    'user_id' => $userId,
                    'plan_id' => $plan->id,
                    'actual_plan_id' => $plan->plan_id,
                    'wallet_synced' => $creatorRole != 1,
                ]
            ]);


        } catch (\Throwable $e) {

            DB::rollBack();


            Log::error('Update Plan Sync Exception', [
                'error' => $e->getMessage(),
                'user_id' => $userId ?? null,
                'plan' => $planData ?? null,
            ]);


            return response()->json([
                'status' => false,
                'message' => 'Plan sync failed',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function subscription(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validate Secret
        |--------------------------------------------------------------------------
        */

        if (
            !config('services.sync.secret') ||
            !hash_equals(
                (string) config('services.sync.secret'),
                (string) $request->input('secret', '')
            )
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | Validate Payload
        |--------------------------------------------------------------------------
        */

        $data = $request->input('data');

        if (
            !is_array($data) ||
            empty($data['subscription']) ||
            empty($data['subscription']['id'])
        ) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid sync data'
            ], 422);
        }

        $action = $data['action'] ?? 'create';

        $subscriptionData = $data['subscription'];

        try {

            DB::beginTransaction();

            /*
            |--------------------------------------------------------------------------
            | Find Existing Subscription
            |--------------------------------------------------------------------------
            */

            $subscription = Subscription::where(
                'id',
                $subscriptionData['id']
            )->first();

            /*
            |--------------------------------------------------------------------------
            | Delete Subscription
            |--------------------------------------------------------------------------
            */

            if ($action === 'delete') {

                if ($subscription) {
                    $subscription->delete();
                }

                DB::commit();

                return response()->json([
                    'status' => true,
                    'message' => 'Subscription deleted successfully'
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Validate Action
            |--------------------------------------------------------------------------
            */

            if (!in_array($action, ['create', 'update'])) {

                DB::rollBack();

                return response()->json([
                    'status' => false,
                    'message' => 'Invalid sync action'
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | Validate User, Plan & Price
            |--------------------------------------------------------------------------
            */

            $plan = PackagePlan::find(
                $subscriptionData['plan_id'] ?? null
            );

            if (!$plan) {
                throw new \RuntimeException('Plan not found');
            }

            $planPrice = PlanPrice::find(
                $subscriptionData['plan_price_id'] ?? null
            );

            if (!$planPrice) {
                throw new \RuntimeException('Plan price not found');
            }

            /*
            |--------------------------------------------------------------------------
            | Prepare Subscription Data
            |--------------------------------------------------------------------------
            */

            $syncData = [
                'user_id' => $subscriptionData['user_id'],
                'login_pin' => $subscriptionData['login_pin'],
                'login_pin_app' => $subscriptionData['login_pin_app'],
                'plan_id' => $subscriptionData['plan_id'],
                'plan_price_id' => $subscriptionData['plan_price_id'],
                'paypal_subscription_id' => $subscriptionData['paypal_subscription_id'] ?? null,
                'paypal_plan_id' => $subscriptionData['paypal_plan_id'] ?? null,
                'status' => $subscriptionData['status'] ?? 'active',
                'start_date' => $subscriptionData['start_date'] ?? null,
                'next_billing_date' => $subscriptionData['next_billing_date'] ?? null,
                'last_payment_date' => $subscriptionData['last_payment_date'] ?? null,
                'billing_cycle' => $subscriptionData['billing_cycle'] ?? null,
                'amount' => $subscriptionData['amount'] ?? 0,
                'currency' => $subscriptionData['currency'] ?? 'USD',
                'is_auto_renew' => $subscriptionData['is_auto_renew'] ?? 0,
            ];

            /*
            |--------------------------------------------------------------------------
            | Create / Update Subscription
            |--------------------------------------------------------------------------
            */

            if ($subscription) {

                $subscription->update($syncData);

            } else {

                // Preserve the original subscription ID across both databases.
                $syncData['id'] = $subscriptionData['id'];

                $subscription = Subscription::create($syncData);

            }
            $client_user = ClientUser::where('login_pin', $subscriptionData['login_pin'])->first();
            $client_user->update([
                'has_demo_plan' => 0
            ]);

            DB::commit();

            /*
            |--------------------------------------------------------------------------
            | Success Response
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'status' => true,
                'message' => 'Subscription synced successfully',
                'data' => [
                    'id' => $subscription->id,
                    'action' => $action,
                    'status' => $subscription->status,
                ]
            ]);

        } catch (Throwable $e) {

            DB::rollBack();

            Log::error('Subscription Sync Error', [
                'subscription_id' => $subscriptionData['id'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Subscription sync failed',
                'error' => config('app.debug')
                    ? $e->getMessage()
                    : 'Internal server error'
            ], 500);
        }
    }
}