<?php

namespace App\Http\Controllers;

use App\Models\PackagePlan;
use App\Models\PlanPrice;
use App\Models\PackageFeatures;
use App\Models\Enquiry;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewEnquiryMail;
use Illuminate\Support\Facades\Hash;
use App\Models\Subscription;
use App\Models\PendingSubscription;
use App\Models\HelpLine;
use App\Models\Payment;
use App\Models\ClientUser;

use App\Models\Setting;
use App\Models\UserPlanDetails;
use Illuminate\Http\Request;

class HomeNewController extends Controller
{

    public function index()
    {
        try {
            $packages = PackagePlan::where('status', 1)->where('type', 'basic')
                ->whereNull('deleted_at')
                ->with([
                    'planPrices' => function ($query) {
                        $query->where('status', 1);
                    },
                    'packageFeatures.feature'
                ])
                ->get();
        } catch (\Throwable $exception) {
            report($exception);
            $packages = collect();
        }

        $packages->transform(function ($package) {

            if ($package->planPrices->isEmpty()) {
                return null;
            }

            // Group features by plan_price_id
            $featuresByPriceId = $package->packageFeatures
                ->groupBy('plan_price_id')
                ->map(function ($items) {
                    return $items->map(function ($item) {
                        return [
                            'id'   => $item->feature_id,
                            'name' => $item->feature->name ?? '',
                        ];
                    })->values();
                });

            // Group prices by payment_type
            $planPricesGrouped = $package->planPrices
                ->groupBy('payment_type');

            return [
                'id' => $package->id,
                'name' => $package->name,
                'short_desc' => $package->short_desc,

                'plan_prices' => $planPricesGrouped,

                // Features individually associated with pricing ID
                'features_by_price_id' => $featuresByPriceId,

                'default_type' => $package->planPrices->first()->payment_type,
            ];
        });

        $packages = $packages->filter()->values();

        return view('frontend.index', compact('packages'));
    }


    public function pricing_old()
    {
        try {
            $packages = PackagePlan::where('status', 1)->where('type', 'standard')
                ->whereNull('deleted_at')
                ->with([
                    'planPrices' => function ($query) {
                        $query->where('status', 1);
                    },
                    'packageFeatures.feature'
                ])
                ->get();
        } catch (\Throwable $exception) {
            report($exception);
            $packages = collect();
        }

        $packages->transform(function ($package) {

            if ($package->planPrices->isEmpty()) {
                return null;
            }

            // Group features by plan_price_id
            $featuresByPriceId = $package->packageFeatures
                ->groupBy('plan_price_id')
                ->map(function ($items) {
                    return $items->map(function ($item) {
                        return [
                            'id'   => $item->feature_id,
                            'name' => $item->feature->name ?? '',
                        ];
                    })->values();
                });

            // Group prices by payment_type
            $planPricesGrouped = $package->planPrices
                ->groupBy('payment_type');

            return [
                'id' => $package->id,
                'name' => $package->name,
                'short_desc' => $package->short_desc,

                'plan_prices' => $planPricesGrouped,

                // Features individually associated with pricing ID
                'features_by_price_id' => $featuresByPriceId,

                'default_type' => $package->planPrices->first()->payment_type,
            ];
        });

        $packages = $packages->filter()->values();

        return view('frontend.pricing', compact('packages'));
    }


    public function pricing(Request $request)
    {
        $request->validate([
            'pin' => 'required',
            'source' => 'required|in:tv,phone'
        ]);


        print_r($request->all());exit;

        $column = $request->source == 'tv'
            ? 'login_pin'
            : 'login_pin_app';

        $user = ClientUser::where($column, $request->pin)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found or Invalid Pin'
            ], 404);
        }

        if (!$user->email) {
            return response()->json([
                'status' => false,
                'message' => 'Email address is not available for this account.'
            ], 422);
        }

        // Store pending login email
        session([
            'pending_login_email' => $user->email
        ]);

        $request->merge([
            'email' => $user->email
        ]);

        $response = $this->sendLoginOtp($request);

        $result = $response->getData(true);

        if (!empty($result['status'])) {
            return redirect()->route('submit.login.otp')
                ->with('success', 'OTP has been sent to your registered email.');
        }

        return back()->with('error', $result['message'] ?? 'Unable to send OTP.');
    }


    public function siteLogin(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $email = session('pending_login_email');

        if (!$email) {
            return redirect('/')->with('error', 'Your login session has expired. Please try again.');
        }

        $storedOtp = session('login_otp');
        $otpEmail = session('login_otp_email');
        $otpExpires = session('login_otp_expires');

        if (!$storedOtp || !$otpEmail || !$otpExpires) {
            return back()->with('error', 'OTP not found. Please request a new OTP.');
        }

        // Verify email
        if ($email !== $otpEmail) {
            return back()->with('error', 'Invalid login session. Please try again.');
        }

        // Check expiry
        if (now()->timestamp > $otpExpires) {
            session()->forget([
                'login_otp',
                'login_otp_email',
                'login_otp_expires'
            ]);

            return back()->with('error', 'OTP has expired. Please request a new OTP.');
        }

        // Verify OTP
        if (!Hash::check($request->otp, $storedOtp)) {
            return back()->with('error', 'Invalid OTP. Please enter the correct OTP.');
        }

        $user = ClientUser::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'User account not found.');
        }

        $plan = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->first();

        // Clear OTP and pending login session
        session()->forget([
            'login_otp',
            'login_otp_email',
            'login_otp_expires',
            'pending_login_email'
        ]);

        // Regenerate session ID
        $request->session()->regenerate();

        session([
            'user_id' => $user->id,
            'login_time' => time(),
            'curent_plan' => $plan,
        ]);

        return redirect()->route('manage.plans')
            ->with('success', 'Logged in successfully!');
    }


    /**
     * Generate and send OTP
     */
    public function sendLoginOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = ClientUser::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'No account found with this email address.'
            ], 404);
        }

        $otp = random_int(100000, 999999);

        // Store hashed OTP
        session([
            'otp' => $otp,
            'login_otp' => Hash::make((string) $otp),
            'login_otp_email' => $user->email,
            'login_otp_expires' => now()->addMinutes(5)->timestamp,
        ]);



        $is_test_mode = env('TEST_MODE');

        if (! $is_test_mode) {
            
            try {
    
                // $email = $user->email;
                $email = 'sahil.dev.5861@gmail.com';
                $subject = env('APP_NAME') . ' Login OTP';
                Mail::raw(
                    "Your {$subject} is: {$otp}\n\nThis OTP is valid for 5 minutes.",
                    function ($message) use ($user) {
                        $message->to($email)
                            ->subject($subject);
                    }
                );
    
                return response()->json([
                    'status' => true,
                    'message' => 'OTP has been sent to your registered email address.'
                ]);
    
            } catch (\Exception $e) {
    
                session()->forget([
                    'login_otp',
                    'login_otp_email',
                    'login_otp_expires'
                ]);
    
                \Log::error('Login OTP email failed: ' . $e->getMessage());
    
                return response()->json([
                    'status' => false,
                    'message' => 'Unable to send OTP. Please try again.'
                ], 500);
            }
        }
        else{
            return response()->json([
                'status' => true,
                'message' => 'OTP has been sent to your registered email address.'
            ]);
        }

    }


    public function submitLoginOtp()
    {
        if (!session()->has('pending_login_email')) {
            return redirect('/')->with('error', 'Please login using your PIN first.');
        }

        return view('frontend.showotp', [
            'email' => session('pending_login_email')
        ]);
    }



    public function checkUser(Request $request){
        $email = $request->email;

        $user = ClientUser::where('email', $email)->first();


        if ($user) {
            return response()->json([
                'status' => true,
                'exists' => true,
            ]);
        }
        else{
            return response()->json([
                'status' => false,
                'exists' => false,
            ]);
        }
    }


    public function show_login()
    {
        return view('frontend.login');
    }

    


    public function verifyLoginOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:6',
        ]);

        $otp = session('login_otp');
        $otpEmail = session('login_otp_email');
        $otpExpires = session('login_otp_expires');

        // Check OTP exists
        if (!$otp || !$otpEmail || !$otpExpires) {
            return response()->json([
                'status' => false,
                'message' => 'OTP expired or not found. Please request a new OTP.'
            ], 422);
        }

        // Check email
        if ($otpEmail !== $request->email) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP request.'
            ], 422);
        }

        // Check expiry
        if (time() > $otpExpires) {

            session()->forget([
                'login_otp',
                'login_otp_email',
                'login_otp_expires'
            ]);

            return response()->json([
                'status' => false,
                'message' => 'OTP has expired. Please request a new OTP.'
            ], 422);
        }

        // Verify OTP
        if (!Hash::check($request->otp, $otp)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid OTP.'
            ], 422);
        }

        // Get user
        $user = ClientUser::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $plan = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->first();

        // Login session
        session([
            'user_id' => $user->id,
            'login_time' => time(),
            'curent_plan' => $plan
        ]);

        // Remove OTP after successful login
        session()->forget([
            'login_otp',
            'login_otp_email',
            'login_otp_expires'
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Logged in successfully!',
            'redirect' => route('profile')
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = ClientUser::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return redirect()
                ->back()
                ->withInput($request->only('email'))
                ->with('error', 'Invalid email or password.');
        }

        $plan = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->first();

        // Set user session
        session([
            'user_id' => $user->id,
            'login_time' => time(),
            'curent_plan' => $plan,
        ]);

        // return redirect()
        //     ->route('profile')
        //     ->with('success', 'Logged in successfully!');

        return response()->json([
            'status' => true,
            'message' => 'Login Successfully !',
            'redirect' => route('profile')
        ]);
    }

    public function profile()
    {
        if (!session()->has('user_id')) {

            return redirect()->route('signin');
        }

        $user = ClientUser::find(session('user_id'));

        $subscription = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->latest()
        ->first();

        return view('frontend.profile', compact(
            'user',
            'subscription'
        ));
    }

    

    public function payments()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('signin');
        }

        $user = ClientUser::findOrFail(session('user_id'));

        $payments = Payment::where('user_id', $user->id)
            ->latest('payment_date')
            ->get();

        return view('frontend.payment', compact(
            'user',
            'payments'
        ));
    }


    public function requests()
    {
        if (!session()->has('user_id')) {
            return redirect()->route('signin');
        }

        $user = ClientUser::findOrFail(session('user_id'));

        $requests = Enquiry::where('loginEmail', $user->email)
            ->latest()
            ->get();

        return view('frontend.requests', compact(
            'user',
            'requests'
        ));
    }

    


    public function managePlans_old()
    {
        if (!session()->has('user_id')) {

            return redirect()->route('signin');
        }

        $user = ClientUser::find(session('user_id'));

        $subscription = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->latest()
        ->first();


        // $packages = PackagePlan::select('packages_plan.*')
        //     ->where('status', 1)
        //     ->where('type', 'standard')
        //     ->whereNull('deleted_at')
        //     ->with(['planPrices' => function ($query) {
        //         $query->where('status', 1);
        //     }])
        //     ->with(['packageFeatures.feature']) // ← relation with feature name
        //     ->get();

        // $packages->transform(function ($package) {

        //     if ($package->planPrices->isEmpty()) {
        //         return null;
        //     }

        //     // Group features by payment_type, include feature name
        //     $featuresByType = $package->packageFeatures
        //         ->groupBy('payment_type')
        //         ->map(function ($items) {
        //             return $items->map(fn($item) => [
        //                 'id'   => $item->feature_id,
        //                 'name' => $item->feature->name ?? '',
        //             ])->values();
        //         });

        //     $planPricesGrouped = $package->planPrices->groupBy('payment_type');

        //     // First available payment type
        //     $defaultType = $package->planPrices->first()->payment_type;

        //     return [
        //         'id'           => $package->id,
        //         'name'         => $package->name,
        //         'short_desc'   => $package->short_desc,
        //         'payment_type' => $package->payment_type,
        //         'plan_prices'  => $planPricesGrouped,
        //         'features_by_type' => $featuresByType,
        //         'default_type' => $defaultType,
        //     ];
        // });


        try {
            $packages = PackagePlan::where('status', 1)->where('type', 'standard')
                ->whereNull('deleted_at')
                ->with([
                    'planPrices' => function ($query) {
                        $query->where('status', 1);
                    },
                    'packageFeatures.feature'
                ])
                ->get();
        } catch (\Throwable $exception) {
            report($exception);
            $packages = collect();
        }

        $packages->transform(function ($package) {

            if ($package->planPrices->isEmpty()) {
                return null;
            }

            // Group features by plan_price_id
            $featuresByPriceId = $package->packageFeatures
                ->groupBy('plan_price_id')
                ->map(function ($items) {
                    return $items->map(function ($item) {
                        return [
                            'id'   => $item->feature_id,
                            'name' => $item->feature->name ?? '',
                        ];
                    })->values();
                });

            // Group prices by payment_type
            $planPricesGrouped = $package->planPrices
                ->groupBy('payment_type');

            return [
                'id' => $package->id,
                'name' => $package->name,
                'short_desc' => $package->short_desc,

                'plan_prices' => $planPricesGrouped,

                // Features individually associated with pricing ID
                'features_by_price_id' => $featuresByPriceId,

                'default_type' => $package->planPrices->first()->payment_type,
            ];
        });

        $packages = $packages->filter()->values();

        // return response()->json([
        //     'data' => $packages
        // ]);

        return view('frontend.plans', compact(
            'user',
            'subscription',
            'packages'
        ));
    }


    public function managePlans()
    {
        if (!session()->has('user_id')) {

            return redirect()->route('signin');
        }

        $user = ClientUser::find(session('user_id'));

        $subscription = Subscription::with([
            'plan',
            'planPrice'
        ])
        ->where('user_id', $user->id)
        ->where('status', 'active')
        ->latest()
        ->first();


        // $packages = PackagePlan::select('packages_plan.*')
        //     ->where('status', 1)
        //     ->where('type', 'standard')
        //     ->whereNull('deleted_at')
        //     ->with(['planPrices' => function ($query) {
        //         $query->where('status', 1);
        //     }])
        //     ->with(['packageFeatures.feature']) // ← relation with feature name
        //     ->get();

        // $packages->transform(function ($package) {

        //     if ($package->planPrices->isEmpty()) {
        //         return null;
        //     }

        //     // Group features by payment_type, include feature name
        //     $featuresByType = $package->packageFeatures
        //         ->groupBy('payment_type')
        //         ->map(function ($items) {
        //             return $items->map(fn($item) => [
        //                 'id'   => $item->feature_id,
        //                 'name' => $item->feature->name ?? '',
        //             ])->values();
        //         });

        //     $planPricesGrouped = $package->planPrices->groupBy('payment_type');

        //     // First available payment type
        //     $defaultType = $package->planPrices->first()->payment_type;

        //     return [
        //         'id'           => $package->id,
        //         'name'         => $package->name,
        //         'short_desc'   => $package->short_desc,
        //         'payment_type' => $package->payment_type,
        //         'plan_prices'  => $planPricesGrouped,
        //         'features_by_type' => $featuresByType,
        //         'default_type' => $defaultType,
        //     ];
        // });


        try {
            $packages = PackagePlan::where('status', 1)->whereIn('type', ['standard'])
                ->whereNull('deleted_at')
                ->with([
                    'planPrices' => function ($query) {
                        $query->where('status', 1);
                    },
                    'packageFeatures.feature'
                ])
                ->get();
        } catch (\Throwable $exception) {
            report($exception);
            $packages = collect();
        }

        $packages->transform(function ($package) {

            if ($package->planPrices->isEmpty()) {
                return null;
            }

            // Group features by plan_price_id
            $featuresByPriceId = $package->packageFeatures
                ->groupBy('plan_price_id')
                ->map(function ($items) {
                    return $items->map(function ($item) {
                        return [
                            'id'   => $item->feature_id,
                            'name' => $item->feature->name ?? '',
                        ];
                    })->values();
                });

            // Group prices by payment_type
            $planPricesGrouped = $package->planPrices
                 ->groupBy('payment_type');

            return [
                'id' => $package->id,
                'name' => $package->name,
                'short_desc' => $package->short_desc,

                'plan_prices' => $planPricesGrouped,

                // Features individually associated with pricing ID
                'features_by_price_id' => $featuresByPriceId,

                'default_type' => $package->planPrices->first()->payment_type,
            ];
        });

        $packages = $packages->filter()->values();

        // return response()->json([
        //     'data' => $packages
        // ]);

        return view('frontend.plans', compact(
            'user',
            'subscription',
            'packages'
        ));
    }





    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20'
        ]);

        $user = ClientUser::find(session('user_id'));

        if (!$user) {
            return redirect()->route('signin')->with('error', 'User not found.');
        }

        // print_r($request->all());exit;

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->phone;

        $password = Hash::make($request->password);

        $user->password = $password;
        $user->real_password = $request->password;


        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }


    public function logout()
    {
        session()->forget(['user_id', 'login_time']);
        // return redirect()->route('home')->with('success', 'Logged out successfully!');
        // return redirect()->away('https://buggiiptv.com/')
        return redirect()->route('home')
        ->with('success', 'Logged out successfully!');
    }


    public function subscriptionSuccess($subscriptionId)
    {
        $id = base64_decode($subscriptionId);
        $subscription = Subscription::findOrFail($id);
        $user = ClientUser::findOrFail($subscription->user_id);
        $plan = PackagePlan::find($subscription->plan_id);

        $domain = env('ACOMTV_DOMAIN', config('app.url'));

        return view('frontend.subscribesuccess', compact(
            'subscription',
            'user',
            'plan',
            'domain'
        ));
    }

    public function successPage($subscriptionId)
    {
        $id = base64_decode($subscriptionId);
        // $subscription = Subscription::findOrFail($id);
        $subscription = UserPlanDetails::findOrFail($id);
        $user = ClientUser::findOrFail($subscription->user_id);
        $plan = PackagePlan::find($subscription->plan_id);

        $domain = env('ACOMTV_DOMAIN', config('app.url'));
        $settings = Setting::first();
        $minutes = $settings->demo_minutes;

        return view('frontend.success', compact(
            'subscription',
            'user',
            'plan',
            'domain',
            'minutes'
        ));
    }

    public function getRequests(Request $request)
    {
        if (!session()->has('user_id')) {
            return response()->json([
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $user = ClientUser::findOrFail(session('user_id'));

        $draw = $request->draw;
        $start = (int) ($request->start ?? 0);
        $length = (int) ($request->length ?? 10);

        $searchValue = $request->search['value'] ?? '';

        $query = Enquiry::where(
            'loginEmail',
            $user->email
        );

        /*
        |--------------------------------------------------------------------------
        | Search
        |--------------------------------------------------------------------------
        */

        if (!empty($searchValue)) {

            $query->where(function ($q) use ($searchValue) {

                $q->where('type', 'like', "%{$searchValue}%")
                    ->orWhere('message', 'like', "%{$searchValue}%")
                    ->orWhere('status', 'like', "%{$searchValue}%");

            });
        }

        /*
        |--------------------------------------------------------------------------
        | Total
        |--------------------------------------------------------------------------
        */

        $totalRecords = Enquiry::where(
            'loginEmail',
            $user->email
        )->count();

        $totalRecordsWithFilter = $query->count();

        /*
        |--------------------------------------------------------------------------
        | Records
        |--------------------------------------------------------------------------
        */

        $records = $query
            ->latest('created_at')
            ->skip($start)
            ->take($length)
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Data
        |--------------------------------------------------------------------------
        */

        $data = [];

        foreach ($records as $key => $record) {

            /*
            |--------------------------------------------------------------------------
            | Type
            |--------------------------------------------------------------------------
            */

            $type = '
                <span class="request-type-badge">
                    <i class="bi bi-tag"></i>
                    ' . e($record->type ?? '-') . '
                </span>
            ';

            /*
            |--------------------------------------------------------------------------
            | Status
            |--------------------------------------------------------------------------
            */

            if ($record->status === 'pending') {

                $status = '
                    <span class="request-status status-pending">
                        <span class="status-dot"></span>
                        Pending
                    </span>
                ';

            } elseif ($record->status === 'viewed') {

                $status = '
                    <span class="request-status status-viewed">
                        <span class="status-dot"></span>
                        Viewed
                    </span>
                ';

            } else {

                $status = '
                    <span class="request-status status-default">
                        <span class="status-dot"></span>
                        ' . e(ucfirst($record->status ?? 'Unknown')) . '
                    </span>
                ';
            }

            /*
            |--------------------------------------------------------------------------
            | Actions
            |--------------------------------------------------------------------------
            */

            $id = base64_encode($record->id);

            $action = '
                <div class="request-actions">

                    <button type="button"
                            class="request-action-btn request-action-edit edit-request"
                            data-id="' . $id . '"
                            title="Edit Request"
                            data-bs-toggle="tooltip">

                        <i class="bi bi-pencil"></i>

                    </button>

                        <button type="button"
                                class="request-action-btn request-action-delete delete-request"
                                data-id="' . $id . '"
                                title="Delete Request"
                                data-bs-toggle="tooltip">

                            <i class="bi bi-trash"></i>

                        </button>

                </div>
            ';

            $data[] = [

                's_no' => $start + $key + 1,

                'type' => $type,

                'message' => '
                    <div class="request-message"
                        title="' . e($record->message ?? '') . '">
                        ' . e($record->message ?? '-') . '
                    </div>
                ',

                'status' => $status,

                'created_at' => $record->created_at
                    ? $record->created_at->format('d M Y h:i A')
                    : '-',

                'action' => $action,
            ];
        }

        return response()->json([

            'draw' => intval($draw),

            'recordsTotal' => $totalRecords,

            'recordsFiltered' => $totalRecordsWithFilter,

            'data' => $data,    

        ]);
    }


    public function editRequestData($id)
    {
        if (!session()->has('user_id')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $user = ClientUser::findOrFail(session('user_id'));

        $requestId = base64_decode($id);

        $enquiry = Enquiry::where('loginEmail', $user->email)
            ->where('id', $requestId)
            ->firstOrFail();

        return response()->json([
            'status' => true,
            'data' => [
                'id' => base64_encode($enquiry->id),
                'type' => $enquiry->type,
                'message' => $enquiry->message,
                'status' => $enquiry->status,
            ]
        ]);
    }

    public function storeRequest(Request $request)
    {
        if (!session()->has('user_id')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $request->validate([
            'type' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $user = ClientUser::findOrFail(
            session('user_id')
        );

        $enquiry = Enquiry::create([
            'name'       => $user->name,
            'phone'      => $user->mobile ?? $user->phone ?? null,
            'email'      => $user->email,
            'message'    => $request->message,
            'type'       => $request->type,
            'loginEmail' => $user->email,
            'status'     => 'pending',
        ]);


        /*
        |--------------------------------------------------------------------------
        | Send Enquiry Email To Super Admin
        |--------------------------------------------------------------------------
        */

        try {

            $superAdminEmail = env('SUPER_ADMIN_EMAIL');

            if ($superAdminEmail) {

                Mail::to($superAdminEmail)
                    ->send(new NewEnquiryMail($enquiry, $user));

            }

        } catch (\Throwable $e) {

            \Log::error('New enquiry email failed', [
                'enquiry_id' => $enquiry->id,
                'error' => $e->getMessage(),
            ]);

        }


        return response()->json([
            'status' => true,
            'message' => 'Request submitted successfully.'
        ]);
    }

    public function updateRequest(Request $request, $id)
    {
        if (!session()->has('user_id')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $request->validate([
            'type' => 'required|string|max:100',
            'message' => 'required|string|max:2000',
        ]);

        $user = ClientUser::findOrFail(session('user_id'));

        $enquiry = Enquiry::where('loginEmail', $user->email)
            ->where('id', base64_decode($id))
            ->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | Only pending requests can be edited
        |--------------------------------------------------------------------------
        */

        if ($enquiry->status !== 'pending') {
            return response()->json([
                'status' => false,
                'message' => 'Viewed requests cannot be edited.'
            ], 422);
        }

        $enquiry->update([
            'type' => $request->type,
            'message' => $request->message,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Request updated successfully.'
        ]);
    }

    public function deleteRequest($id)
    {
        if (!session()->has('user_id')) {
            return response()->json([
                'status' => false,
                'message' => 'Unauthenticated.'
            ], 401);
        }

        $user = ClientUser::findOrFail(
            session('user_id')
        );

        $requestId = base64_decode($id);

        $enquiry = Enquiry::where('loginEmail', $user->email)
            ->where('id', $requestId)
            ->first();

        if (!$enquiry) {

            return response()->json([
                'status' => false,
                'message' => 'Request not found.'
            ], 404);
        }

        $enquiry->delete();

        return response()->json([
            'status' => true,
            'message' => 'Request deleted successfully.'
        ]);
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string'
        ]);

        // Enquiry::create($request->only('name', 'phone', 'email', 'message'));

        $name = $request->name;
        $phone = $request->phone;
        $email = $request->email;
        $message = $request->message;
        

        Enquiry::create([
            'name' => $name,
            'phone' => $phone,
            'email' => $email,
            'message' => $message,
            'message' => $message,
            'type' => 'enquiry',
            'status' => 'pending'
        ]);



        // return redirect('/')->with('success', 'Your enquiry has been submitted successfully!');
        return response()->json([
            'status' => true,
            'message' => 'Your enquiry has been submitted successfully!'
        ]);
    }


}
