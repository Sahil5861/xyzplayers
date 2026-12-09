<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PayPalService;
use Illuminate\Support\Facades\Http;
use App\Models\NewUser;
use App\Models\Subscription;
use App\Models\PlanPrice;
use App\Models\Payment;
use App\Models\ClientUser;
use App\Models\PendingSubscription;
use App\Models\User;
use App\Models\SadminWallet;
use App\Models\AdminWallet;
use App\Models\ResellerWallet;
use App\Models\RetailorWallet;
use App\Models\NetAdminWallet;
use App\Models\PackagePlan;
use App\Models\UserPlanDetails;


use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;


use Illuminate\Support\Facades\Mail;
use App\Mail\RegistrationSuccessfulMail;
use App\Mail\SubscriptionCompletedMail;
use App\Mail\PaymentCompletedMail;


use App\Services\SyncUserService;
use App\Services\SyncPlanService;
use App\Services\SyncSubscriptionService;


class PayPalController extends Controller
{
    //

    protected SyncPlanService $syncPlanService;

    public function __construct(SyncPlanService $syncPlanService)
    {
        $this->syncPlanService = $syncPlanService;
        $this->baseUrl = config('services.paypal.base_url');
    }


    public function testPaypal()
    {
        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();

        return response()->json([
            'token' => $token
        ]);
    }

    public function createProductTest()
    {
        $paypal = new PayPalService();
        $product = $paypal->createProduct();

        return response()->json([
            'product' => $product
        ]);
    }

    public function activatePlan($planId)
    {
        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();

        $response = Http::withToken($token)
            ->post(config('services.paypal.base_url') . "/v1/billing/plans/{$planId}/deactivate");

        return $response->json();
    }


    public function createCardSetupToken()
    {
        try {
            $token = $paypal->getAccessToken();

            $response = Http::withToken($token)
                ->withHeaders([
                    'PayPal-Request-Id' => (string) Str::uuid(),
                ])
                ->post(
                    $this->baseUrl . '/v3/vault/setup-tokens',
                    [
                        'payment_source' => [
                            'card' => (object) [],
                        ],
                    ]
                );

            if (!$response->successful()) {
                \Log::error('PayPal Setup Token Error', [
                    'response' => $response->json(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Unable to create PayPal setup token.',
                    'error' => $response->json(),
                ], $response->status());
            }

            return response()->json([
                'success' => true,
                'token' => $response->json('id'),
            ]);

        } catch (\Throwable $e) {
            \Log::error('PayPal Setup Token Exception: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }


    
    public function createCardPaymentToken(Request $request)
    {
        $request->validate([
            'vaultSetupToken' => 'required|string',
        ]);
    
        try {
            $token = $paypal->getAccessToken();
    
            $response = Http::withToken($token)
                ->withHeaders([
                    'PayPal-Request-Id' => (string) Str::uuid(),
                ])
                ->post(
                    $this->baseUrl . '/v3/vault/payment-tokens',
                    [
                        'payment_source' => [
                            'token' => [
                                'id' => $request->vaultSetupToken,
                                'type' => 'SETUP_TOKEN',
                            ],
                        ],
                    ]
                );
    
            if (!$response->successful()) {
                \Log::error('PayPal Payment Token Error', [
                    'response' => $response->json(),
                ]);
    
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to create payment token.',
                    'error' => $response->json(),
                ], $response->status());
            }
    
            return response()->json([
                'success' => true,
                'payment_token' => $response->json('id'),
                'customer_id' => $response->json('customer.id'),
                'details' => $response->json(),
            ]);
    
        } catch (\Throwable $e) {
            \Log::error('Payment Token Exception: ' . $e->getMessage());
    
            return response()->json([
                'success' => false,
                'message' => 'Something went wrong.',
            ], 500);
        }
    }


    
    public function completeCardSubscription(Request $request, $pending)
    {
        $request->validate([
            'payment_token' => 'required|string',
            'customer_id'   => 'nullable|string',
        ]);
    
        try {
    
            // 1. Find pending subscription
            $pendingSubscription = PendingSubscription::find($pending);
    
            if (!$pendingSubscription) {
                return response()->json([
                    'success' => false,
                    'message' => 'Pending subscription not found.',
                ], 404);
            }
    
            // 2. Find user
            $user = ClientUser::find($pendingSubscription->user_id);
    
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found.',
                ], 404);
            }
    
            // 3. Find plan price
            $planPrice = PlanPrice::find(
                $pendingSubscription->plan_price_id
            );
    
            if (!$planPrice) {
                return response()->json([
                    'success' => false,
                    'message' => 'Plan price not found.',
                ], 404);
            }
    
            if (empty($request->payment_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment token is missing.',
                ], 422);
            }
    
            /*
             * IMPORTANT:
             * Replace amount and currency below with
             * your actual PlanPrice database column names.
             */
    
            $amount = number_format((float) $planPrice->price, 2, '.', '');
            $currency = 'USD';
    
            // 4. Get PayPal access token
            $paypal = new PayPalService();
    
            $accessToken = $paypal->getAccessToken();
    
            $baseUrl = config('services.paypal.base_url');
    
            // 5. Verify saved payment token with PayPal
            $tokenResponse = Http::withToken($accessToken)
                ->acceptJson()
                ->get(
                    $baseUrl . '/v3/vault/payment-tokens/'
                    . $request->payment_token
                );
    
            if (!$tokenResponse->successful()) {
    
                Log::error('PayPal Vault Token Verification Failed', [
                    'pending_id' => $pendingSubscription->id,
                    'response' => $tokenResponse->json(),
                ]);
    
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify saved card.',
                ], 422);
            }
    
            $vaultData = $tokenResponse->json();
    
            // Verify customer ID if provided
            $vaultCustomerId = data_get($vaultData, 'customer.id');
    
            if (
                $request->customer_id &&
                $vaultCustomerId &&
                $request->customer_id !== $vaultCustomerId
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment customer verification failed.',
                ], 422);
            }
    
            // 6. Create PayPal Order
            $orderPayload = [
    
                'intent' => 'CAPTURE',
    
                'purchase_units' => [
                    [
                        'reference_id' => 'subscription_' . $pendingSubscription->id,
    
                        'custom_id' => (string) $pendingSubscription->id,
    
                        'description' => 'Subscription Payment',
    
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => $amount,
                        ],
                    ],
                ],
    
                'payment_source' => [
                    'card' => [
                        'vault_id' => $request->payment_token,
    
                        'stored_credential' => [
                            'payment_initiator' => 'CUSTOMER',
                            'payment_type' => 'RECURRING',
                            'usage' => 'FIRST',
                        ],
                    ],
                ],
            ];
    
            $orderResponse = Http::withToken($accessToken)
                ->acceptJson()
                ->withHeaders([
                    'PayPal-Request-Id' => (string) Str::uuid(),
                ])
                ->timeout(30)
                ->post(
                    $baseUrl . '/v2/checkout/orders',
                    $orderPayload
                );
    
            if (!$orderResponse->successful()) {
    
                Log::error('PayPal Card Order Failed', [
                    'pending_id' => $pendingSubscription->id,
                    'response' => $orderResponse->json(),
                ]);
    
                return response()->json([
                    'success' => false,
                    'message' => 'Unable to create card payment.',
                    'error' => $orderResponse->json(),
                ], 502);
            }
    
            $orderData = $orderResponse->json();
    
            $orderId = $orderData['id'] ?? null;
            $orderStatus = $orderData['status'] ?? null;
    
            // 7. Verify payment capture
            $capture = data_get(
                $orderData,
                'purchase_units.0.payments.captures.0'
            );
    
            if (
                $orderStatus !== 'COMPLETED' ||
                !$capture ||
                ($capture['status'] ?? null) !== 'COMPLETED'
            ) {
    
                Log::warning('PayPal Payment Not Completed', [
                    'pending_id' => $pendingSubscription->id,
                    'order_id' => $orderId,
                    'order_status' => $orderStatus,
                    'response' => $orderData,
                ]);
    
                return response()->json([
                    'success' => false,
                    'message' => 'Payment is not completed.',
                    'order_status' => $orderStatus,
                ], 422);
            }
    
            // 8. Payment successful
            $captureId = $capture['id'] ?? null;
    
            Log::info('PayPal Card Payment Successful', [
                'pending_id' => $pendingSubscription->id,
                'order_id' => $orderId,
                'capture_id' => $captureId,
                'amount' => $amount,
                'currency' => $currency,
            ]);
    
            return response()->json([
                'success' => true,
                'message' => 'First payment completed successfully.',
    
                'order_id' => $orderId,
                'capture_id' => $captureId,
    
                'payment_token' => $request->payment_token,
                'customer_id' => $vaultCustomerId,
    
                'amount' => $amount,
                'currency' => $currency,
    
                'redirect_url' => route('paypal.card.success'),
            ]);
    
        } catch (\Throwable $e) {
    
            Log::error('Complete Card Subscription Exception', [
                'message' => $e->getMessage(),
                'pending_id' => $pending,
            ]);
    
            return response()->json([
                'success' => false,
                'message' => 'Unable to complete subscription.',
            ], 500);
        }
    }
    
    




    public function subscribe_old(Request $request)
    {
        $planPrice = PlanPrice::where('plan_id', $request->plan_id)
            ->where('payment_type', $request->type)
            ->first();

        if (!$planPrice) {
            return back()->with('error', 'Invalid Plan');
        }

        $password = Hash::make(Str::random(12));

        // 10 digits login pin for demo (instead of password)
        $login_pin     = random_int(1000000000, 9999999999);

        $hasMobileApp = DB::table('package_feature_relation')
        ->where('package_id', $planPrice->plan_id)
        ->where('feature_id', 3) // Mobile App
        ->exists();

        $hasAbove18 = DB::table('package_feature_relation')
            ->where('package_id', $planPrice->plan_id)
            ->where('feature_id', 4) // Above 18 Access
            ->exists();

        $login_pin_app = $hasMobileApp
            ? random_int(10000000, 99999999)
            : null;

        $above_18_pin = $hasAbove18
            ? random_int(10000000, 99999999)
            : null;


        $user = ClientUser::firstOrCreate(
            ['email' => $request->email],
            [
                'name' => 'PayPal User',
                'created_by' => 1,
                'mobile' => $request->phone,
                'password' => $password,
            ]
        );

        $user->update([
            'login_pin' => $login_pin,
            'login_pin_app' => $login_pin_app,
            'over18_pin' => $above_18_pin,
        ]);

        
        $syncUserService = new SyncUserService();

        // ✅ Save pending subscription in DB (instead of session)
        $pending = PendingSubscription::create([
            'user_id' => $user->id,
            'plan_id' => $planPrice->plan_id,
            'plan_price_id' => $planPrice->id,
            'paypal_plan_id' => $planPrice->paypal_plan_id,
        ]);


        $userplan = new UserPlanDetails();
        $userplan->user_id = $user->id;
        $userplan->plan_id = $planPrice->id; //superadmin plan_id started from 1000.
        $userplan->plan_original_price = number_format($planPrice->price, 2); // super admin price
        $userplan->plan_validity = $planPrice->days;

        $userplan->role = 'superadmin';
        $userplan->plan_purchase_price = number_format($planPrice->price, 2);                    
        $userplan->plan_purchased_by = $user->id;

        $plan_end_date = Date('Y-m-d H:i:s', strtotime('+'.$planPrice->days.' days'));

        $userplan->plan_end_date = $plan_end_date;
        $userplan->status = 1;
        $userplan->save();


        $res = $syncUserService->sync([
            'name'          => $user->name,
            'email'         => $user->email,
            'mobile'        => $user->mobile,
            'created_by'    => $user->created_by,
            'login_pin'     => $user->login_pin,
            'login_pin_app' => $user->login_pin_app,
            'over18_pin'    => $user->over18_pin,

            'plan' => [
                'plan_id'             => $userplan->plan_id,
                'plan_original_price' => $userplan->plan_original_price,
                'plan_validity'       => $userplan->plan_validity,
                'role'                => $userplan->role,
                'plan_purchase_price' => $userplan->plan_purchase_price,
                'plan_purchased_by'   => $userplan->plan_purchased_by,
                'plan_end_date'       => $userplan->plan_end_date,
                'status'              => $userplan->status,
            ],
        ]);

        // ✅ PayPal API
        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();


        $response = Http::withToken($token)->post(
            config('services.paypal.base_url') . '/v1/billing/subscriptions',
            [
                "plan_id" => $planPrice->paypal_plan_id,

                // 🔥 IMPORTANT (this replaces session)
                "custom_id" => (string) $pending->id,

                "application_context" => [
                    "return_url" => url('/paypal/success'),
                    "cancel_url" => url('/paypal/cancel')
                ]
            ]
        );

        $data = $response->json();

        \Log::info('PAYPAL CREATE SUBSCRIPTION', [
            'status' => $response->status(),
            'successful' => $response->successful(),
            'body' => $data,
        ]);

        if (!isset($data['links'])) {
            return back()->with('error', 'PayPal error');
        }

        foreach ($data['links'] as $link) {
            if ($link['rel'] === 'approve') {
                return redirect($link['href']);
            }
        }

        return back()->with('error', 'Approval link not found');
    }


    private function generatePassword(int $length = 10): string
    {
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        $password = '';

        for ($i = 0; $i < $length; $i++) {
            $password .= $characters[random_int(0, strlen($characters) - 1)];
        }

        return $password;
    }

    
    public function subscribe(Request $request)
    {
        $request->validate([
            'plan_id' => 'required|integer',
            'type'    => 'required|in:monthly,quarterly,half_yearly,yearly',
            'name'   => 'required',
            'email'   => 'required|email',
            'phone'   => 'nullable|string|max:20',
        ]);

        $planPrice = PlanPrice::where('plan_id', $request->plan_id)
            ->where('payment_type', $request->type)
            ->first();

        if (!$planPrice) {
            return back()->with('error', 'Invalid Plan');
        }

        $plan = PackagePlan::find($planPrice->plan_id);

        if (!$plan) {
            return back()->with('error', 'Plan not found');
        }

        // Check package features
        $features = DB::table('package_feature_relation')
            ->where('package_id', $planPrice->plan_id)
            ->whereIn('feature_id', [3, 4])
            ->pluck('feature_id')
            ->toArray();

        $hasMobileApp = in_array(3, $features);
        $hasAbove18   = in_array(4, $features);

        // Generate credentials
        $loginPin = random_int(1000000000, 9999999999);
        $loginPinApp = $hasMobileApp
            ? random_int(10000000, 99999999)
            : null;

        $above18Pin = $hasAbove18
            ? random_int(10000000, 99999999)
            : null;

        $realPassword = $this->generatePassword(10);

        try {
            $result = DB::transaction(function () use (
                $request,
                $planPrice,
                $loginPin,
                $loginPinApp,
                $above18Pin,
                $realPassword
            ) {

                $settings = \App\Models\Setting::first();


                $user = ClientUser::firstOrCreate(
                    ['email' => $request->email],
                    [
                        'name'              => $request->name,
                        'created_by'        => 1,
                        'mobile'            => $request->phone,
                        'password'          => Hash::make($realPassword),
                        'real_password'     => $realPassword,
                        'has_demo_plan'     => 1,
                        'demo_minutes'      => $settings->demo_minutes,
                        'remaining_minutes' => $settings->demo_minutes
                    ]
                );

                // Set credentials for the existing or new user
                $user->update([
                    'mobile'       => $request->phone ?? $user->mobile,
                    'login_pin'    => $loginPin,
                    'login_pin_app'=> $loginPinApp,
                    'over18_pin'   => $above18Pin,
                    'password'     => Hash::make($realPassword),
                    'real_password'=> $realPassword,
                ]);

                return [
                    'user'    => $user
                ];
            });

            $user = $result['user'];

            // syncing start
            
            // Create UserPlanDetails
            $userplan = new UserPlanDetails();

            $userplan->user_id = $user->id;
            $userplan->plan_id = $planPrice->id;
            $userplan->plan_original_price = number_format($planPrice->price, 2);
            $userplan->plan_validity = $planPrice->days;
            $userplan->role = 'superadmin';
            $userplan->plan_purchase_price = number_format($planPrice->price, 2);
            $userplan->plan_purchased_by = $user->id;
            $userplan->plan_end_date = now()
                ->addDays($planPrice->days)
                ->format('Y-m-d H:i:s');
            $userplan->status = 1;

            $userplan->save();

            // Sync user and plan to the other system
            $syncUserService = new SyncUserService();

            $res = $syncUserService->sync([
                'name'          => $user->name,
                'email'         => $user->email,
                'mobile'        => $user->mobile,
                'password'      => $user->password,
                'real_password' => $user->real_password,

                'created_by'    => $user->created_by,
                'login_pin'     => $user->login_pin,
                'login_pin_app' => $user->login_pin_app,
                'over18_pin'    => $user->over18_pin,
                'has_demo_plan' => $user->has_demo_plan,
                'demo_minutes'  => $user->demo_minutes,
                'remaining_minutes'  => $user->remaining_minutes,

                'plan' => [
                    'plan_id'             => $userplan->plan_id,
                    'plan_original_price' => $userplan->plan_original_price,
                    'plan_validity'       => $userplan->plan_validity,
                    'role'                => $userplan->role,
                    'plan_purchase_price' => $userplan->plan_purchase_price,
                    'plan_purchased_by'   => $userplan->plan_purchased_by,
                    'plan_end_date'       => $userplan->plan_end_date,
                    'status'              => $userplan->status,
                ],
            ]);

            

            $dataToSend = [
                'login_pin' => $user->login_pin,
                'password'  => $realPassword,
            ];

            // if ($planPrice->payment_type !== 'monthly') {
            //     $dataToSend['login_pin_app'] = $user->login_pin_app;
            //     $dataToSend['above_18_pin']  = $user->over18_pin;
            // }

            if($user->login_pin_app){
                $dataToSend['login_pin_app'] = $user->login_pin_app;
            }

            if($user->over18_pin){
                $dataToSend['above_18_pin']  = $user->over18_pin;
            }

            $dataToSend['email']      = $user->email;
            $dataToSend['plan_price'] = $planPrice;
            $dataToSend['plan']       = $plan;


            // $email = 'sahil.dev.5861@gmail.com';
            $email = $user->email;

            Mail::to($email)->send(
                new RegistrationSuccessfulMail(
                    $user,
                    $realPassword,
                    $plan,
                    $planPrice,
                    $userplan
                )
            );

            // Redirect to success page
            $id = base64_encode($userplan->id);

            return redirect()->route('subscription.success', $id)->with('success', '🎉 Registration Successfully!');


            // Do not send an activation email until payment is verified.
            // Do not delete $pending until the subscription is successfully activated.

        } catch (\Throwable $e) {
            report($e);

            return back()->with(
                'error',
                'Unable to process subscription. Please try again.'
            );
        }
    }



    public function success(Request $request){
        $subscriptionId = $request->subscription_id;

        if (!$subscriptionId) {
            return redirect('/')->with('error', 'Invalid subscription response');
        }

        // ✅ Fetch details from PayPal
        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();

        $response = Http::withToken($token)->get(
            config('services.paypal.base_url') . "/v1/billing/subscriptions/{$subscriptionId}"
        );

        $data = $response->json();

        if (!isset($data['id'])) {
            return redirect('/')->with('error', 'Failed to verify subscription');
        }

        // ✅ Get pending using custom_id
        $pendingId = $data['custom_id'] ?? null;

        if (!$pendingId) {
            return redirect('/')->with('error', 'Missing subscription reference');
        }

        $pending = PendingSubscription::find($pendingId);

        if (!$pending) {
            return redirect('/')->with('error', 'Invalid pending subscription');
        }

        $plan_price = PlanPrice::where('id', $pending->plan_price_id)->first();

        $currentSubscription = Subscription::where('user_id', $pending->user_id)
        ->where('status', 'active')
        ->latest()
        ->first();


        if ($currentSubscription) {
            // update subscription on paypal
            Http::withToken($token)
                ->post(
                    config('services.paypal.base_url')
                    . "/v1/billing/subscriptions/{$currentSubscription->paypal_subscription_id}/cancel",
                    [
                        'reason' => 'Customer upgraded subscription'
                    ]
                );

            $currentSubscription->update([
                'status' => 'cancelled',
                'is_auto_renew' => 0,
            ]);
        }

        $user = ClientUser::where('id', $pending->user_id)->first();

        // ✅ Create final subscription
        $subscription = Subscription::create([
            'user_id' => $pending->user_id,
            'login_pin' => $user->login_pin,
            'login_pin_app' => $$user->login_pin_app,
            'plan_id' => $pending->plan_id,
            'plan_price_id' => $pending->plan_price_id,
            'paypal_subscription_id' => $subscriptionId,
            'paypal_plan_id' => $pending->paypal_plan_id,
            'status' => 'active',
            'start_date' => now(),
            'next_billing_date' => now() ,
            'last_payment_date' => now(),
            'billing_cycle' => $plan_price->payment_type,
            'amount' => $plan_price->price,
            'currency' => 'USD',
            'is_auto_renew' => 1,
        ]);

        // sync subscription here

        // Sync subscription
        $syncPlanService = new SyncSubscriptionService();

        $syncPlanService->syncSubscriptions(
            $subscription,
            'create'
        );

        $client_user = ClientUser::where('id', $pending->user_id)->first();

        $login_pin = $client_user->login_pin;
        $login_pin_app = $client_user->login_pin_app;
        $above_18_pin = $client_user->over18_pin;

        $realPassword = $client_user->real_password;

        $payment_type = $plan_price->payment_type;

        $data_to_send = [];

        if ($payment_type == 'monthly') {
            # code...
            $data_to_send = [
                'login_pin' => $login_pin,
                'password' => $realPassword,
            ];
        }
        else{
            $data_to_send = [
                'login_pin' => $login_pin,
                'login_pin_app' => $login_pin_app,
                'above_18_pin' => $above_18_pin,
                'password' => $realPassword,
            ];
        }

    
        $plan = PackagePlan::find($pending->plan_id);
        
        $data_to_send['email'] = $client_user->email;
        $data_to_send['plan_price'] = $plan_price;
        $data_to_send['plan'] = $plan;


        // mail user about the subscription complete
        // $email = $client_user->email;
        $email = 'sahil.dev.5861@gmail.com';
        Mail::to($email)->queue(new SubscriptionCompletedMail($data_to_send));

        $client_user->has_demo_plan = 0;
        $client_user->save();

        $pending->delete();

        $id = base64_encode($subscription->id);
        return redirect()->route('subscription.subsuccess', $id)->with('success', '🎉 Subscription Activated Successfully!');


        // return redirect('/')->with('success', '🎉 Subscription Activated Successfully!');
        // return redirect()->route('subscription.success', $subscription->id)->with('success', '🎉 Subscription Activated Successfully!');
    }


    public function createCreditsOrder(Request $request)
    {
        $validated = $request->validate([
            'amount' => ['required', 'numeric', 'min:1', 'regex:/^\d+(\.\d{1,2})?$/'],
        ]);

        $creditsValue = (int) env('CREDITS_VALUE', 1000);

        if ($creditsValue < 1) {
            return response()->json([
                'message' => 'Credits value is not configured properly.',
            ], 500);
        }

        $formattedAmount = number_format((float) $validated['amount'], 2, '.', '');
        $credits = (int) round(((float) $formattedAmount) * $creditsValue);

        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();

        $response = Http::withToken($token)->post(
            config('services.paypal.base_url') . '/v2/checkout/orders',
            [
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => 'credits_' . Auth::id(),
                        'custom_id' => Auth::id() . ':' . $credits,
                        'description' => 'Add more credits',
                        'amount' => [
                            'currency_code' => 'USD',
                            'value' => $formattedAmount,
                        ],
                    ],
                ],
                'application_context' => [
                    'brand_name' => config('app.name'),
                    'landing_page' => 'LOGIN',
                    'user_action' => 'PAY_NOW',
                    'return_url' => route('paypal.credits.success'),
                    'cancel_url' => route('paypal.credits.cancel'),
                ],
            ]
        );

        if (!$response->successful()) {
            \Log::error('PAYPAL CREDIT ORDER CREATE FAILED', [
                'status' => $response->status(),
                'body' => $response->json(),
                'user_id' => Auth::id(),
            ]);

            return response()->json([
                'message' => 'Unable to create PayPal payment. Please try again.',
            ], 500);
        }

        $data = $response->json();
        $approveLink = collect($data['links'] ?? [])->firstWhere('rel', 'approve');
        $approveUrl = $approveLink['href'] ?? null;

        if (!$approveUrl || empty($data['id'])) {
            return response()->json([
                'message' => 'PayPal approval link not found.',
            ], 500);
        }

        session()->put('paypal_credit_order_' . $data['id'], [
            'user_id' => Auth::id(),
            'credits' => $credits,
            'amount' => $formattedAmount,
        ]);

        return response()->json([
            'approve_url' => $approveUrl,
        ]);
    }


    public function creditsSuccess(Request $request)
    {
        $orderId = $request->query('token');

        if (!$orderId) {
            return redirect()->route('admin.dashboard')->with('error', 'Invalid PayPal response.');
        }

        $pending = session()->get('paypal_credit_order_' . $orderId);

        if (!$pending || (int) $pending['user_id'] !== Auth::id()) {
            return redirect()->route('admin.dashboard')->with('error', 'Payment session expired. Please try again.');
        }

        try {
            $paypal = new PayPalService();
            $token = $paypal->getAccessToken();

            $response = Http::withToken($token)
                ->withBody('{}', 'application/json')
                ->post(config('services.paypal.base_url') . "/v2/checkout/orders/{$orderId}/capture");

            $data = $response->json();

            if (!$response->successful() || ($data['status'] ?? null) !== 'COMPLETED') {
                \Log::error('PAYPAL CREDIT CAPTURE FAILED', [
                    'status' => $response->status(),
                    'body' => $data,
                    'order_id' => $orderId,
                    'user_id' => Auth::id(),
                ]);

                return redirect()->route('admin.dashboard')->with('error', 'Payment could not be verified.');
            }

            $capture = data_get($data, 'purchase_units.0.payments.captures.0', []);
            $paidAmount = data_get($capture, 'amount.value');
            $currency = data_get($capture, 'amount.currency_code');

            if ($currency !== 'USD' || (float) $paidAmount !== (float) $pending['amount']) {
                \Log::error('PAYPAL CREDIT AMOUNT MISMATCH', [
                    'order_id' => $orderId,
                    'expected_amount' => $pending['amount'],
                    'paid_amount' => $paidAmount,
                    'currency' => $currency,
                    'user_id' => Auth::id(),
                ]);

                return redirect()->route('admin.dashboard')->with('error', 'Payment amount verification failed.');
            }

            $walletModel = $this->creditWalletModel(Auth::user()->role);
            $alreadyCredited = $walletModel::where('user_id', Auth::id())
                ->where('message', 'like', '%' . $orderId . '%')
                ->exists();

            if (!$alreadyCredited) {
                DB::transaction(function () use ($pending, $orderId, $capture) {
                    $user = User::whereKey(Auth::id())->lockForUpdate()->firstOrFail();
                    $user->current_amount = (float) $user->current_amount + (int) $pending['credits'];
                    $user->save();

                    $walletModel = $this->creditWalletModel($user->role);
                    $wallet = new $walletModel();
                    $wallet->user_id = $user->id;
                    $wallet->credit_amount = (int) $pending['credits'];
                    $wallet->debit_amount = 0;
                    $wallet->credit_amount_by = $user->id;
                    $wallet->amount_method = 'PayPal';
                    $wallet->message = 'Credits purchased via PayPal. Order: ' . $orderId . '. Capture: ' . ($capture['id'] ?? '-');
                    $wallet->save();
                });
            }

            session()->forget('paypal_credit_order_' . $orderId);

            return redirect()->route('admin.dashboard')->with('success', 'Credits added successfully.');
        } catch (\Throwable $e) {
            \Log::error('PAYPAL CREDIT SUCCESS ERROR', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'order_id' => $orderId,
                'user_id' => Auth::id(),
            ]);

            return redirect()->route('admin.dashboard')->with('error', 'Something went wrong while adding credits.');
        }
    }


    public function creditsCancel()
    {
        return redirect()->route('admin.dashboard')->with('error', 'PayPal payment was cancelled.');
    }


    private function creditWalletModel($role)
    {
        switch ((int) $role) {
            case 1:
                return SadminWallet::class;
            case 2:
                return AdminWallet::class;
            case 3:
                return ResellerWallet::class;
            case 4:
                return RetailorWallet::class;
            case 5:
                return NetAdminWallet::class;
            default:
                return SadminWallet::class;
        }
    }

    

    public function webhook(Request $request)
    {
        try {

            $event = $request->event_type;

            switch ($event) {

                case 'PAYMENT.SALE.COMPLETED':

                    $resource = $request->resource;

                    $subscriptionId = $resource['billing_agreement_id'] ?? null;
                    $transactionId = $resource['id'] ?? null;

                    if (!$transactionId || !$subscriptionId) {
                        \Log::error('Missing PayPal transaction or subscription ID');

                        return response()->json(['status' => 'ignored']);
                    }

                    // Duplicate payment check
                    if (Payment::where('paypal_transaction_id', $transactionId)->exists()) {
                        return response()->json(['status' => 'duplicate']);
                    }

                    $subscription = Subscription::where(
                        'paypal_subscription_id', $subscriptionId
                    )
                    ->where('status', 'active')
                    ->first();

                    if (!$subscription) {
                        \Log::error('Subscription not found', [
                            'subscription_id' => $subscriptionId
                        ]);

                        return response()->json(['status' => 'ignored']);
                    }

                    $planPrice = PlanPrice::find($subscription->plan_price_id);

                    if (!$planPrice) {
                        \Log::error('Plan price not found');

                        return response()->json(['status' => 'ignored']);
                    }

                    $user = $subscription->user;

                    /*
                    |--------------------------------------------------------------------------
                    | Database Transaction
                    |--------------------------------------------------------------------------
                    */

                    $payment = DB::transaction(function () use (
                        $subscription,
                        $planPrice,
                        $resource,
                        $transactionId,
                        $user
                    ) {

                        // Payment record
                        $payment = Payment::create([
                            'user_id' => $subscription->user_id,
                            'subscription_id' => $subscription->id,
                            'paypal_transaction_id' => $transactionId,
                            'amount' => $planPrice->price,
                            'currency' => $resource['amount']['currency'] ?? 'USD',
                            'status' => 'completed',
                            'payment_date' => now()
                        ]);

                        /*
                        |--------------------------------------------------------------------------
                        | Update Subscription
                        |--------------------------------------------------------------------------
                        */

                        $currentExpiry = $subscription->next_billing_date
                            ? Carbon::parse($subscription->next_billing_date)
                            : now();

                        $startDate = $currentExpiry->isFuture()
                            ? $currentExpiry
                            : now();

                        $nextBillingDate = $startDate->copy()->addDays(
                            $planPrice->days
                        );

                        $subscription->update([
                            'last_payment_date' => now(),
                            'next_billing_date' => $nextBillingDate,
                            'status' => 'active'
                        ]);

                        $syncPlanService = new SyncSubscriptionService();

                        $syncPlanService->syncSubscriptions(
                            $subscription,
                            'update'
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | Update User Plan
                        |--------------------------------------------------------------------------
                        */

                        $renewedPlan = $this->renewUserPlanFromPaypal(
                            $user,
                            $subscription,
                            $planPrice,
                            $nextBillingDate
                        );

                        return [
                            'payment' => $payment,
                            'plan' => $renewedPlan
                        ];
                    });


                    $payment = $payment['payment'];
                    $renewedPlan = $payment['plan'];    

                    /*
                    |--------------------------------------------------------------------------
                    | Sync Renewed Plan to All Sites
                    |--------------------------------------------------------------------------
                    */

                    if ($renewedPlan) {

                        try {

                            // PayPal renewal is treated as Superadmin renewal.
                            $creater = (object) [
                                'id' => $renewedPlan->plan_purchased_by,
                                'role' => 1
                            ];

                            $this->syncPlanService->syncUpdatePlan(
                                $user,
                                $renewedPlan,
                                $creater
                            );

                            Log::info('PayPal renewed plan synced to remote sites', [
                                'user_id' => $user->id,
                                'plan_id' => $renewedPlan->id
                            ]);

                        } catch (\Throwable $e) {

                            Log::error('PayPal Plan Sync Failed', [
                                'user_id' => $user->id,
                                'plan_id' => $renewedPlan->id,
                                'message' => $e->getMessage()
                            ]);

                            // Local renewal successful hai.
                            // Remote sync failure local payment ko affect nahi karega.
                        }
                    }
                    /*
                    |--------------------------------------------------------------------------
                    | Send Payment Email
                    |--------------------------------------------------------------------------
                    */

                    Mail::to($user->email)->send(
                        new PaymentCompletedMail(
                            $user,
                            $payment,
                            $subscription,
                            $planPrice
                        )
                    );

                    break;
            }

        } catch (\Throwable $e) {

            \Log::error('PAYPAL WEBHOOK ERROR', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
        }

        return response()->json([
            'status' => 'ok'
        ]);
    }


    protected function getPackagePlan($id)
    {
        $item = PlanPrice::with('plan')
            ->where('id', $id)
            ->first();

        if (!$item || !$item->plan) {
            return null;
        }

        return (object)[
            'id' => $item->id,
            'title' => $item->plan->name . ' - ' . ucwords(str_replace('_', ' ', $item->payment_type)),
            'total_price' => number_format($item->price, 2),
            'plan_validity' => $item->days,
        ];
    }


    protected function renewUserPlanFromPaypal(
        $user,
        $subscription,
        $planPrice,
        $nextBillingDate
    ) {
    
        /*
        |--------------------------------------------------------------------------
        | Find Existing User Plan
        |--------------------------------------------------------------------------
        */
    
        $lastPlan = UserPlanDetails::where('user_id', $user->id)
            ->orderByDesc('id')
            ->first();
    
        if (!$lastPlan) {
    
            Log::error('User plan not found for PayPal renewal', [
                'user_id' => $user->id
            ]);
    
            return false;
        }
    
        /*
        |--------------------------------------------------------------------------
        | Get Actual Package Plan
        |--------------------------------------------------------------------------
        |
        | IMPORTANT:
        | Yahan PlanPrice se actual plan identify karna hai.
        | Example: $planPrice->plan_id
        |
        */
    
        $planDetails = $this->getPackagePlan(
            $subscription->plan_price_id
        );
    
        if (!$planDetails) {
            Log::error('Package plan not found');
    
            return false;
        }
    
        /*
        |--------------------------------------------------------------------------
        | Create New User Plan
        |--------------------------------------------------------------------------
        */
    
        $plan = new UserPlanDetails();
    
        $plan->user_id = $user->id;
        $plan->plan_id = $planDetails->id;
    
        $plan->plan_original_price = $planPrice->price;
        $plan->plan_validity = $planPrice->days;
    
        $plan->role = 'superadmin'; // Apne actual role ke according set karna
    
        $plan->plan_purchase_price = $planPrice->price;
    
        $plan->plan_purchased_by = $subscription->user_id;
    
        $plan->plan_end_date = $nextBillingDate;
    
        $plan->status = 1;
    
        $plan->save();
    
        /*
        |--------------------------------------------------------------------------
        | Deactivate Previous Plans
        |--------------------------------------------------------------------------
        */
    
        UserPlanDetails::where('user_id', $user->id)
            ->where('id', '!=', $plan->id)
            ->update([
                'status' => 0
            ]);
    
        return $plan;
    }



    
    public function customCheckout(Request $request, $planPriceId)
    {
        // 1. Get selected plan price
        $planPrice = PlanPrice::findOrFail($planPriceId);

        // 2. Get pending subscription
        $pendingId = $request->query('pending');

        $pending = PendingSubscription::findOrFail($pendingId);

        // 3. Validate pending subscription
        if (
            (int) $pending->plan_price_id !== (int) $planPrice->id ||
            (int) $pending->plan_id !== (int) $planPrice->plan_id
        ) {
            abort(403, 'Invalid subscription request.');
        }

        // 4. Get actual package details
        $packagePlan = PackagePlan::findOrFail($planPrice->plan_id);

        // 5. Validate PayPal plan
        if (empty($planPrice->paypal_plan_id)) {
            abort(404, 'PayPal plan not found.');
        }

        // 6. Prepare plan information
        $plan = [
            'id'           => $planPrice->paypal_plan_id,
            'name'         => $packagePlan->name,
            'description'  => $packagePlan->short_desc ?? '',
            'amount'       => number_format((float) $planPrice->price, 2, '.', ''),
            'currency'     => 'USD',
            'period'       => $planPrice->days,
            'payment_type' => $planPrice->payment_type,
            'trial'        => '',
            'status'       => 'ACTIVE',
        ];

        // 7. PayPal configuration
        $config = [
            'client_id' => config('services.paypal.client_id'),
            'mode'      => config('services.paypal.mode', 'live'),
        ];

        $error = null;

        if (empty($config['client_id'])) {
            $error = 'PayPal Client ID is not configured.';
        }

        // 8. Other checkout details
        $ref = preg_replace(
            '/[^a-zA-Z0-9_-]/',
            '',
            (string) $request->query('ref', '')
        );

        $ref = substr($ref, 0, 64);

        $cancelled = $request->boolean('cancelled');

        // 9. PayPal SDK URL
        $sdkUrl = 'https://www.paypal.com/sdk/js?' . http_build_query([
            'client-id'  => $config['client_id'],
            'components' => 'card-fields',
            'intent'     => 'capture',
            'currency'   => $plan['currency'],
        ]);

        return view('paypal.checkout', compact(
            'config',
            'plan',
            'ref',
            'cancelled',
            'error',
            'sdkUrl',
            'pendingId'
        ));
    }



    public function createCardOrder(Request $request)
    {
        $validated = $request->validate([
            'pending_id' => 'required|integer',
            'email'      => 'nullable|email',
            'ref'        => 'nullable|string|max:64',
        ]);

        try {

            // 1. Find pending subscription
            $pending = PendingSubscription::find(
                $validated['pending_id']
            );

            if (!$pending) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Pending subscription not found.',
                ], 404);
            }

            // 2. Find plan price from database
            $planPrice = PlanPrice::where('id', $pending->plan_price_id)
                ->where('plan_id', $pending->plan_id)
                ->first();

            if (!$planPrice || empty($planPrice->paypal_plan_id)) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Invalid subscription plan.',
                ], 422);
            }

            // 3. Get PayPal access token
            $paypal = new PayPalService();

            $token = $paypal->getAccessToken();

            if (!$token) {
                throw new \Exception('Unable to get PayPal access token.');
            }

            $amount = number_format((float) $planPrice->price, 2, '.', '');
            // $amount = number_format((float) 2, 2, '.', '');
            

            // 5. Create PayPal order
            $response = Http::withToken($token)
                ->acceptJson()
                ->asJson()
                ->timeout(30)
                ->post(
                    config('services.paypal.base_url') . '/v2/checkout/orders',
                    [
                        'intent' => 'CAPTURE',

                        'purchase_units' => [
                            [
                                'custom_id' => (string) $pending->id,

                                'description' => 'Subscription Payment',

                                'amount' => [
                                    'currency_code' => 'USD',
                                    'value' => $amount,
                                ],
                            ],
                        ],

                        // Save card in PayPal Vault after successful capture
                        'payment_source' => [
                            'card' => [
                                'attributes' => [
                                    'vault' => [
                                        'store_in_vault' => 'ON_SUCCESS',
                                    ],

                                    'verification' => [
                                        'method' => 'SCA_WHEN_REQUIRED',
                                    ],
                                ],
                            ],
                        ],
                    ]
                );

            // 6. Check PayPal response
            if (!$response->successful()) {

                \Log::error('PayPal card order creation failed', [
                    'pending_id' => $pending->id,
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return response()->json([
                    'ok' => false,
                    'error' => 'Unable to create PayPal order.',
                ], 502);
            }

            $data = $response->json();

            if (empty($data['id'])) {
                return response()->json([
                    'ok' => false,
                    'error' => 'PayPal order ID not received.',
                ], 502);
            }

            \Log::info('PayPal card order created', [
                'pending_id' => $pending->id,
                'order_id' => $data['id'],
                'amount' => $amount,
            ]);

            // 7. Return order ID to Card Fields
            return response()->json([
                'ok' => true,
                'id' => $data['id'],
            ]);

        } catch (\Throwable $e) {

            report($e);

            return response()->json([
                'ok' => false,
                'error' => 'Unable to start card payment. Please try again.',
            ], 500);
        }
    }


    public function captureCardSubscription(Request $request)
    {
        $validated = $request->validate([
            'orderID' => ['required', 'string', 'regex:/^[A-Z0-9]{10,40}$/'],
        ]);

        $orderId = $validated['orderID'];

        try {
            $paypal = new PayPalService();
            $accessToken = $paypal->getAccessToken();

            $baseUrl = config('services.paypal.base_url');

            /*
            |--------------------------------------------------------------------------
            | 1. Fetch PayPal Order
            |--------------------------------------------------------------------------
            */

            $orderResponse = Http::withToken($accessToken)
                ->acceptJson()
                ->timeout(30)
                ->get($baseUrl . "/v2/checkout/orders/{$orderId}");

            if (!$orderResponse->successful()) {
                \Log::error('PayPal Card Order Fetch Failed', [
                    'order_id' => $orderId,
                    'response' => $orderResponse->json(),
                ]);

                return response()->json([
                    'ok' => false,
                    'error' => 'Unable to verify your payment.',
                ], 422);
            }

            $order = $orderResponse->json();

            /*
            |--------------------------------------------------------------------------
            | 2. Get Pending Subscription
            |--------------------------------------------------------------------------
            */

            $pendingId = data_get($order, 'purchase_units.0.custom_id');

            if (!$pendingId || !ctype_digit((string) $pendingId)) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Invalid subscription reference.',
                ], 400);
            }

            $pending = PendingSubscription::find($pendingId);

            if (!$pending) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Pending subscription not found.',
                ], 404);
            }

            $user = ClientUser::find($pending->user_id);

            $planPrice = PlanPrice::find($pending->plan_price_id);

            if (!$user || !$planPrice) {
                return response()->json([
                    'ok' => false,
                    'error' => 'User or subscription plan not found.',
                ], 404);
            }

            /*
            |--------------------------------------------------------------------------
            | 3. Verify Amount and Currency
            |--------------------------------------------------------------------------
            */


            $expectedAmount = number_format((float) $planPrice->price, 2, '.', ''); // Use actual plan price for production
            // $expectedAmount = number_format((float) 2, 2, '.', ''); // Use actual plan price for production

            $actualAmount = (string) data_get(
                $order,
                'purchase_units.0.amount.value',
                ''
            );

            $currency = data_get(
                $order,
                'purchase_units.0.amount.currency_code'
            );

            if (
                $actualAmount !== $expectedAmount ||
                $currency !== 'USD'
            ) {
                \Log::error('PayPal Card Amount Mismatch', [
                    'order_id' => $orderId,
                    'expected' => $expectedAmount,
                    'actual' => $actualAmount,
                    'currency' => $currency,
                ]);

                return response()->json([
                    'ok' => false,
                    'error' => 'The payment amount does not match the selected plan.',
                ], 409);
            }

            /*
            |--------------------------------------------------------------------------
            | 4. Check 3D Secure
            |--------------------------------------------------------------------------
            */

            $auth = data_get(
                $order,
                'payment_source.card.authentication_result',
                []
            );

            $liability = $auth['liability_shift'] ?? '';
            $authStatus = data_get(
                $auth,
                'three_d_secure.authentication_status',
                ''
            );

            if (
                $liability === 'UNKNOWN' ||
                (
                    $liability === 'NO' &&
                    in_array($authStatus, ['N', 'R'], true)
                )
            ) {
                \Log::warning('PayPal 3DS Verification Failed', [
                    'order_id' => $orderId,
                    'liability' => $liability,
                    'auth_status' => $authStatus,
                ]);

                return response()->json([
                    'ok' => false,
                    'error' => 'Your bank could not verify this card. Please try another card.',
                ], 402);
            }

            /*
            |--------------------------------------------------------------------------
            | 5. Capture Order
            |--------------------------------------------------------------------------
            */

            if (($order['status'] ?? '') === 'COMPLETED') {
                $captureData = $order;
            } else {
                $captureResponse = Http::withToken($accessToken)
                    ->acceptJson()
                    ->withHeaders([
                        'PayPal-Request-Id' => 'card-capture-' . $orderId,
                    ])
                    ->timeout(30)
                    ->withBody('{}', 'application/json')
                    ->post(
                        $baseUrl . "/v2/checkout/orders/{$orderId}/capture"
                    );

                if (!$captureResponse->successful()) {
                    \Log::error('PayPal Card Capture Failed', [
                        'order_id' => $orderId,
                        'response' => $captureResponse->json(),
                    ]);

                    return response()->json([
                        'ok' => false,
                        'error' => 'Unable to capture your card payment.',
                    ], 402);
                }

                $captureData = $captureResponse->json();
            }

            $capture = data_get(
                $captureData,
                'purchase_units.0.payments.captures.0',
                []
            );

            $captureStatus = $capture['status'] ?? '';

            if ($captureStatus !== 'COMPLETED') {
                \Log::warning('PayPal Capture Not Completed', [
                    'order_id' => $orderId,
                    'capture' => $capture,
                ]);

                return response()->json([
                    'ok' => false,
                    'error' => 'Your payment is not completed yet. Please contact support if the amount was charged.',
                ], 402);
            }

            $captureId = $capture['id'] ?? null;

            if (!$captureId) {
                return response()->json([
                    'ok' => false,
                    'error' => 'Payment verification failed.',
                ], 422);
            }

            /*
            |--------------------------------------------------------------------------
            | 6. Check Duplicate Payment
            |--------------------------------------------------------------------------
            */

            $existingPayment = Payment::where(
                'paypal_transaction_id',
                $captureId
            )->first();

            if ($existingPayment) {
                $existingSubscription = Subscription::find(
                    $existingPayment->subscription_id
                );

                if ($existingSubscription) {
                    return response()->json([
                        'ok' => true,
                        'redirect' => route(
                            'subscription.subsuccess',
                            base64_encode($existingSubscription->id)
                        ),
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | 7. Get Card Vault Details
            |--------------------------------------------------------------------------
            */

            $card = data_get(
                $captureData,
                'payment_source.card',
                data_get($order, 'payment_source.card', [])
            );

            $vault = data_get($card, 'attributes.vault', []);

            $vaultId = ($vault['status'] ?? '') === 'VAULTED'
                ? ($vault['id'] ?? null)
                : null;

            $vaultCustomerId = data_get($vault, 'customer.id');

            /*
            |--------------------------------------------------------------------------
            | 8. Create Subscription and Payment
            |--------------------------------------------------------------------------
            */

            $subscription = DB::transaction(function () use (
                $pending,
                $user,
                $planPrice,
                $capture,
                $captureId,
                $expectedAmount,
                $vaultId,
                $vaultCustomerId,
                $card,
                $orderId
            ) {

                $subscription = Subscription::create([
                    'user_id' => $pending->user_id,
                    'login_pin' => $user->login_pin,
                    'login_pin_app' => $user->login_pin_app,

                    'plan_id' => $pending->plan_id,
                    'plan_price_id' => $pending->plan_price_id,

                    // This is a card order, not a PayPal Billing Subscription ID.
                    'paypal_subscription_id' => null,

                    'paypal_plan_id' => $pending->paypal_plan_id,

                    'status' => 'active',

                    'start_date' => now(),
                    'next_billing_date' => now()->addDays($planPrice->days),
                    'last_payment_date' => now(),

                    'billing_cycle' => $planPrice->payment_type,
                    'amount' => $expectedAmount,
                    'currency' => 'USD',

                    // Do not mark automatic renewal active until recurring
                    // billing has actually been configured.
                    'is_auto_renew' => 1,

                    'paypal_first_order_id' => $orderId,
                    'vault_id' => $vaultId,
                    'vault_customer_id' => $vaultCustomerId,

                    'card_brand' => $card['brand'] ?? null,
                    'card_last4' => $card['last_digits'] ?? null,
                    'card_expiry' => $card['expiry'] ?? null,
                ]);

                Payment::create([
                    'user_id' => $pending->user_id,
                    'subscription_id' => $subscription->id,
                    'paypal_transaction_id' => $captureId,
                    'amount' => data_get($capture, 'amount.value', $expectedAmount),
                    'currency' => data_get($capture, 'amount.currency_code', 'USD'),
                    'status' => 'completed',
                    'payment_date' => now(),
                    'payment_type' => 'initial'
                ]);

                $user->update([
                    'has_demo_plan' => 0,
                ]);

                $pending->delete();

                return $subscription;
            });

            /*
            |--------------------------------------------------------------------------
            | 9. Sync Subscription
            |--------------------------------------------------------------------------
            */

            try {
                $syncSubscriptionService = new SyncSubscriptionService();

                $syncSubscriptionService->syncSubscriptions(
                    $subscription,
                    'create'
                );
            } catch (\Throwable $e) {
                \Log::error('Card Subscription Sync Failed', [
                    'subscription_id' => $subscription->id,
                    'message' => $e->getMessage(),
                ]);
            }

            \Log::info('PayPal Card Subscription Created', [
                'subscription_id' => $subscription->id,
                'order_id' => $orderId,
                'capture_id' => $captureId,
                'vault_id' => $vaultId,
            ]);

            return response()->json([
                'ok' => true,
                'redirect' => route(
                    'subscription.subsuccess',
                    base64_encode($subscription->id)
                ),
            ]);

        } catch (\Throwable $e) {

            \Log::error('PayPal Card Subscription Exception', [
                'order_id' => $orderId,
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
            ]);

            return response()->json([
                'ok' => false,
                'error' => 'Unable to complete your payment. Please try again.',
            ], 500);
        }
    }
}
