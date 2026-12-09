<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Subscription;
use App\Models\Payment;

class SubscriptionPaymentsController extends Controller
{
    //

    public function index($id){
        
        $id = base64_decode($id);
        $subscription = Subscription::with([
            'user',
            'plan',
            'planPrice'
        ])->where('id', $id)->first();

        return view('admin.payments.index', compact('subscription', 'id'));
    }



    public function list(Request $request)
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

        $query = Payment::with([
            'user',
            'subscription'        
        ])->where('subscription_id', $request->subscription_id);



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
                ->orWhere('status', 'like', "%{$searchValue}%");
            });
        }



        /*
        |--------------------------------------------------------------------------
        | COUNTS
        |--------------------------------------------------------------------------
        */

        $totalRecords = Payment::where('subscription_id', $request->subscription_id)->count();

        $activeRecords = Payment::where('status', 'completed')->where('subscription_id', $request->subscription_id)->count();

        $inactiveRecords = Payment::where('status', 'failed')->where('subscription_id', $request->subscription_id)->count();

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

           if ($record->status == 'completed') {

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

            } elseif ($record->status == 'failed') {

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
            // $action = '<a href="' . url('subscriptions/' . base64_encode($record->id)) . '" class="btn btn-sm btn-primary" data-toggle="tooltip" data-placement="top" title="View Payments"><i class="fas fa-credit-card"></i></a>';


            $data_arr[] = [

                's_no' => $start + $key + 1,

                'transaction_id' => data_get($record, 'paypal_transaction_id', '-'),
                'amount' => $record->amount . ' ' . strtoupper($record->currency),
                'status' => $status,

                'payment_date' => date('j M Y h:i a', strtotime($record->payment_date)),                           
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


    public function add(){
        return view('admin.package_features.add');
    }

    public function edit($id){
        $feature = PackageFeatures::find(base64_decode($id));

        return view('admin.package_features.add', compact('feature'));
    }


    public function store(Request $request){
        $request->validate([
            'title'=> 'required'
        ]);


        $feature = !empty($request->id) ? PackageFeatures::where('id', $request->id)->first() : new PackageFeatures();


        $feature->name = $request->title;
        $feature->status = $request->status;


        $feature->save();

        $message = !empty($request->id) ? 'Updated Successfully !' : 'Added Successfully !';

        return back()->with('message',  $message);

    }



    public function updateStatus(Request $request, $id){
        
        $feature = PackageFeatures::find(base64_decode($id));

        if ($feature) {
            $feature->status = $feature->status  == 1 ? 0 : 1;

            $feature->save();

            return response()->json([
                'message' => 'Feature Updated Successfully !'
            ]);
        }
        else{
            return response()->json([
                'message' => 'Something went wrong !'
            ]);
        }
    }


    public function delete(Request $request){
        $feature = PackageFeatures::where('id',base64_decode($request->id))->first();

        
        $feature->deleted_at = time();

        if ($feature->save()) {
            return response()->json([
                'message' => 'Feature Deleted Successfully !'
            ]);            
        }
        else{
            return response()->json([
                'message' => 'Something went wrong !'
            ]);
        }
    }
}
