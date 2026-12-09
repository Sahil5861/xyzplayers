<?php

use App\Http\Controllers\PayPalController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Http;


Route::get('test', [PayPalController::class, 'testPaypal']);
Route::get('create-product', [PayPalController::class, 'createProductTest']);
Route::get('activate-plan/{plan_id}', [PayPalController::class, 'activatePlan']);

Route::get('/plans-list', function () {

    $paypal = new \App\Services\PayPalService();
    $token = $paypal->getAccessToken();

    $response = Http::withToken($token)
        ->get(config('services.paypal.base_url') . '/v1/billing/plans');

    return $response->json();
});

Route::get('/test-subscribe', function () {

    $planPrice = \App\Models\PlanPrice::first();

    if (!$planPrice) {
        return "No plan found";
    }

    $paypal = new \App\Services\PayPalService();
    $token = $paypal->getAccessToken();

    $response = Http::withToken($token)->post(
        config('services.paypal.base_url') . '/v1/billing/subscriptions',
        [
            "plan_id" => $planPrice->paypal_plan_id,
            "application_context" => [
                "return_url" => url('/paypal/success'),
                "cancel_url" => url('/paypal/cancel')
            ]
        ]
    );

    $data = $response->json();

    foreach ($data['links'] as $link) {
        if ($link['rel'] === 'approve') {
            return redirect($link['href']);
        }
    }

    return $data;
});

Route::middleware('web')->group(function () {
    Route::get('/subscribe', [PayPalController::class, 'subscribe']);
    Route::get('/success', [PayPalController::class, 'success']);
});


Route::get('/subscription/{id}', function ($id) {

    $paypal = new \App\Services\PayPalService();
    $token = $paypal->getAccessToken();

    $response = Http::withToken($token)->get(
        config('services.paypal.base_url') . "/v1/billing/subscriptions/{$id}"
    );

    return $response->json();
});

Route::get('/cancel', function () {
    // return "Payment Cancelled";

    return redirect()->route('home');
});


Route::post('/webhook', [PayPalController::class, 'webhook']);