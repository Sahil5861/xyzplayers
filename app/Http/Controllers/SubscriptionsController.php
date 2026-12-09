<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\Subscription;
use App\Services\PayPalService;
use Illuminate\Support\Facades\DB;
use App\Services\SyncSubscriptionService;

class SubscriptionsController extends Controller
{
    //

    public function index(){
        
        return view('admin.subscriptions.index');
    }



    public function getSubscriptioList(Request $request)
    {
        $draw = $request->draw;
        $start = $request->start;
        $rowperpage = $request->length;

        $columnIndex = $request->order[0]['column'];
        $columnName = $request->columns[$columnIndex]['data'];
        $columnSortOrder = $request->order[0]['dir'];

        $searchValue = $request->search['value'];

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */

        $query = Subscription::with([
            'user',
            'plan',
            'planPrice'
        ]);



        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if (!empty($searchValue)) {

            $query->where(function ($q) use ($searchValue) {
                $q->whereHas('user', function ($sub) use ($searchValue) {
                    $sub->where('email', 'like', "%{$searchValue}%");
                })
                ->orWhereHas('plan', function ($sub) use ($searchValue) {
                    $sub->where('name', 'like', "%{$searchValue}%");
                })
                ->orWhere('status', 'like', "%{$searchValue}%");
            });
        }



        /*
        |--------------------------------------------------------------------------
        | COUNTS
        |--------------------------------------------------------------------------
        */

        $totalRecords = Subscription::count();

        $activeRecords = Subscription::where('status', 'active')->count();

        $inactiveRecords = Subscription::where('status', 'cancelled')->count();

        $deletedRecords = 0;

        $totalRecordswithFilter = $query->count();



        /*
        |--------------------------------------------------------------------------
        | RECORDS
        |--------------------------------------------------------------------------
        */

        $records = $query
            ->orderBy('id', 'DESC')
            ->skip($start)
            ->take($rowperpage)
            ->get();



        /*
        |--------------------------------------------------------------------------
        | DATA
        |--------------------------------------------------------------------------
        */

        $data_arr = [];

        foreach ($records as $key => $record) {

           if ($record->status == 'active') {

                $status = '
                <span class="badge badge-success"
                    style="
                        padding:6px 12px;
                        border-radius:30px;
                        font-size:12px;
                        font-weight:700;
                        background:#d1fae5;
                        color:#065f46;
                    ">
                    Active
                </span>';

            } elseif ($record->status == 'cancelled') {

                $status = '
                <span class="badge badge-danger"
                    style="
                        padding:6px 12px;
                        border-radius:30px;
                        font-size:12px;
                        font-weight:700;
                        background:#fee2e2;
                        color:#991b1b;
                    ">
                    Cancelled
                </span>';

            } elseif ($record->status == 'expired') {

                $status = '
                <span class="badge badge-warning"
                    style="
                        padding:6px 12px;
                        border-radius:30px;
                        font-size:12px;
                        font-weight:700;
                        background:#fef3c7;
                        color:#92400e;
                    ">
                    Expired
                </span>';

            } else {

                $status = '
                <span class="badge badge-secondary"
                    style="
                        padding:6px 12px;
                        border-radius:30px;
                        font-size:12px;
                        font-weight:700;
                        background:#e5e7eb;
                        color:#374151;
                    ">
                    Inactive
                </span>';
            }


            // show payments for this subscription in new page with url /subscriptions/{id}
            $action = '
                        <div class="d-flex gap-2">
                            <a href="' . url('subscription-payments/' . base64_encode($record->id)) . '" 
                                class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="View Payments">
                                <i class="fas fa-credit-card"></i>
                            </a>

                            <a href="javascript:void(0)"
                                data-url="' . url('subscriptions-cancel/' . base64_encode($record->id)) . '"
                                class="btn btn-sm btn-danger cancel-subscription"
                                data-toggle="tooltip"
                                data-placement="top"
                                title="Cancel Subscription">
                                <i class="fas fa-ban"></i>
                            </a>
                        </div>'
                        ;


            $data_arr[] = [

                's_no' => $start + $key + 1,

                'user_email' => data_get($record, 'user.email', '-'),
                'amount' => $record->amount . ' ' . strtoupper($record->currency),

                'plan_name' =>
                    data_get($record, 'plan.name', '-') .
                    ' - ' .
                    strtoupper(str_replace('_', ' ',
                    data_get($record, 'planPrice.payment_type', '-'))),

                'status' => $status,
                'subscription_id' => $record->paypal_subscription_id,

                'start_date' => date('j M Y h:i a', strtotime($record->start_date)),
                'end_date' => date('j M Y h:i a', strtotime($record->next_billing_date)),
                'action' => $action,
            ];
        }



        /*
        |--------------------------------------------------------------------------
        | RESPONSE
        |--------------------------------------------------------------------------
        */

        return response()->json([

            "draw" => intval($draw),

            "iTotalRecords" => $totalRecords,

            "iTotalDisplayRecords" => $totalRecordswithFilter,

            "aaData" => $data_arr,

            "totalRecords" => number_format($totalRecords),

            "activeRecords" => number_format($activeRecords),

            "inactiveRecords" => number_format($inactiveRecords),

            "deletedRecords" => number_format($deletedRecords),
        ]);
    }

    
    public function cancelSubscription($id)
    {
        try {

            // Decode subscription ID
            $id = base64_decode($id, true);

            if (!$id || !ctype_digit($id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid subscription ID.'
                ], 400);
            }

            // Find subscription
            $subscription = Subscription::find($id);

            if (!$subscription) {
                return response()->json([
                    'status' => false,
                    'message' => 'Subscription not found.'
                ], 404);
            }

            // Check already cancelled
            if ($subscription->status === 'cancelled') {
                return response()->json([
                    'status' => true,
                    'message' => 'Subscription is already cancelled.'
                ], 200);
            }

            if (empty($subscription->paypal_subscription_id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'PayPal subscription ID not found.'
                ], 404);
            }

            // Get PayPal access token
            $paypal = new PayPalService();
            $token = $paypal->getAccessToken();

            // Cancel subscription on PayPal
            $response = Http::withToken($token)
                ->acceptJson()
                ->post(
                    config('services.paypal.base_url')
                    . '/v1/billing/subscriptions/'
                    . $subscription->paypal_subscription_id
                    . '/cancel',
                    [
                        'reason' => 'Subscription cancelled by administrator'
                    ]
                );

            // Check PayPal response
            if (!$response->successful()) {

                \Log::error('PAYPAL SUBSCRIPTION CANCELLATION FAILED', [
                    'subscription_id' => $subscription->id,
                    'paypal_subscription_id' => $subscription->paypal_subscription_id,
                    'response' => $response->json(),
                    'http_status' => $response->status()
                ]);

                return response()->json([
                    'status' => false,
                    'message' => 'Unable to cancel subscription on PayPal.'
                ], 400);
            }

            // Update local database
            DB::transaction(function () use ($subscription) {

                $subscription->update([
                    'status' => 'cancelled',
                    'is_auto_renew' => 0,
                ]);

            });

            // Sync subscription with remote system
            try {

                $syncService = new SyncSubscriptionService();

                $syncService->syncSubscriptions(
                    $subscription->fresh(),
                    'update'
                );

            } catch (\Throwable $e) {

                \Log::error('PAYPAL CANCELLATION SYNC FAILED', [
                    'subscription_id' => $subscription->id,
                    'message' => $e->getMessage()
                ]);

            }

            return response()->json([
                'status' => true,
                'message' => 'Subscription cancelled successfully.'
            ], 200);

        } catch (\Throwable $e) {

            \Log::error('SUBSCRIPTION CANCELLATION ERROR', [
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);

            return response()->json([
                'status' => false,
                'message' => 'Something went wrong while cancelling subscription.'
            ], 500);
        }
    }



    // api controller

   
}
