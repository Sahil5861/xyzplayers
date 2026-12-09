<?php

namespace App\Http\Controllers;

use App\Models\PackagePlan;
use App\Models\PlanPrice;
use App\Models\PackageFeatures;
use App\Models\Enquiry;
use App\Models\Subscription;
use App\Models\ClientUser;
use Illuminate\Http\Request;

class HomeNewController extends Controller
{
    public function index()
    {
        $packages = PackagePlan::select('packages_plan.*')->where('status', 1)
            ->whereNull('deleted_at')
            ->with(['planPrices' => function ($query) {
                $query->where('status', 1); // 🔥 filter active prices
            }])
            ->with('features')
            ->get();

        $packages->transform(function ($package) {

            // ❗ अगर कोई active pricing नहीं है → skip कर दो
            if ($package->planPrices->isEmpty()) {
                return null;
            }


            return [
                'id' => $package->id,
                'name' => $package->name,
                'short_desc'=> $package->short_desc,
                'price'=> $package->price,
                'features' => $package->features,
                'payment_type'=> $package->payment_type,
                'plan_prices' => $package->planPrices->groupBy('payment_type')
            ];
        });

        // return response()->json([
        //     'data' => $packages
        // ]);
        $packages = $packages->filter()->values();

        
        return view('frontend.index', compact('packages'));
    }


    public function show_login()
    {
        return view('frontend.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'login_pin' => 'required|string'
        ]);

        // Add your login logic here

        $user = ClientUser::where('email', $request->email)->first();

        if (!$user || $user->login_pin_app !== $request->login_pin) {
            return redirect()->back()->with('error', 'Invalid email or login PIN.');
        }

        // set user in sessin for user and set time of 10 sec for testing purpose        
        session(['user_id' => $user->id, 'login_time' => time()]);


        // Login successful
        return redirect()->route('profile')->with('success', 'Logged in successfully!');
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

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->phone;
        $user->save();

        return redirect()->route('profile')->with('success', 'Profile updated successfully!');
    }


    public function logout()
    {
        session()->forget(['user_id', 'login_time']);
        return redirect()->route('signin')->with('success', 'Logged out successfully!');
    }

    public function successPage($subscriptionId)
    {
        $subscription = Subscription::findOrFail($subscriptionId);
        $user = ClientUser::findOrFail($subscription->user_id);
        $plan = PackagePlan::find($subscription->plan_id);
        $planPrice = PlanPrice::find($subscription->plan_price_id);

        $domain = env('ACOMTV_DOMAIN', config('app.url'));

        return view('frontend.success', compact(
            'subscription',
            'user',
            'plan',
            'planPrice',
            'domain'
        ));
    }



    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'message' => 'nullable|string'
        ]);

        Enquiry::create($request->only('name', 'phone', 'email', 'message'));

        // return redirect('/')->with('success', 'Your enquiry has been submitted successfully!');
        return response()->json([
            'status' => true,
            'message' => 'Your enquiry has been submitted successfully!'
        ]);
    }

}