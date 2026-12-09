<?php 

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PayPalService
{
    private $baseUrl;
    private $clientId;
    private $secret;
    private $product_id;

    public function __construct()
    {
        $this->baseUrl = config('services.paypal.base_url');
        $this->clientId = config('services.paypal.client_id');
        $this->secret = config('services.paypal.secret');
        $this->product_id = config('services.paypal.product_id');
    }

    // 🔑 Get Access Token
    public function getAccessToken()
    {

        // print_r(json_encode($this->clientId));exit;
        $response = Http::withBasicAuth($this->clientId, $this->secret)
            ->asForm()
            ->post($this->baseUrl . '/v1/oauth2/token', [
                'grant_type' => 'client_credentials'
            ]);
        
        print_t(json_encode($response->json()));exit;

        return $response->json()['access_token'];
    }


    public function createProduct()
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post($this->baseUrl . '/v1/catalogs/products', [
                "name" => "Membership",
                "type" => "SERVICE",
                "category" => "SOFTWARE"
            ]);

        return $response->json();
    }

    public function createProductTest()
    {
        $paypal = new PayPalService();
        $product = $paypal->createProduct();

        // dd($product);

        return response()->json([
            'product' => $product
        ]);
    }


    public function deactivatePaypalPlan($planId)
    {
        $paypal = new PayPalService();
        $token = $paypal->getAccessToken();

        Http::withToken($token)->post(
            config('services.paypal.base_url') . "/v1/billing/plans/{$planId}/deactivate"
        );
    }

    public function activatePaypalPlan($planId)
    {
        $paypal = new \App\Services\PayPalService();
        $token = $paypal->getAccessToken();

        $response = Http::withToken($token)->post(
            config('services.paypal.base_url') . "/v1/billing/plans/{$planId}/activate"
        );

        return [
            'status' => $response->status(),
            'body'   => $response->json()
        ];
    }
}