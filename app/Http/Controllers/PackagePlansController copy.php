<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageFeatures;
use App\Models\PackagePlan;
use App\Models\PlanPrice;
use App\Models\PackageFeaturesRelation;
use App\Services\PayPalService;


class PackagePlansController extends Controller
{
    //

    public function index(){
        
        return view('admin.packages_plan.index');
    }



    public function getPlansList(Request $request)
    {
        $draw = $request->get('draw');
        $start = $request->get("start");
        $rowperpage = $request->get("length"); // total number of rows per page

        $columnIndex_arr = $request->get('order');
        $columnName_arr = $request->get('columns');
        $order_arr = $request->get('order');
        $search_arr = $request->get('search');

        $columnIndex = $columnIndex_arr[0]['column']; // Column index
        $columnName = $columnName_arr[$columnIndex]['data']; // Column name
        $columnSortOrder = $order_arr[0]['dir']; // asc or desc
        $searchValue = $search_arr['value']; // Search value

        // Total records
        // Total records
        $totalRecords = PackagePlan::select('count(*) as allcount')->whereNull('packages_plan.deleted_at')->count();
        $inactiveRecords = PackagePlan::select('count(*) as allcount')->where('status','0')->whereNull('packages_plan.deleted_at')->count();
        $activeRecords = PackagePlan::select('count(*) as allcount')->where('status','1')->whereNull('packages_plan.deleted_at')->count();
        $deletedRecords = PackagePlan::select('count(*) as allcount')->whereNotNull('packages_plan.deleted_at')->count();


        $totalRecordswithFilter = PackagePlan::select('count(*) as allcount')->whereNull('packages_plan.deleted_at')
        ->orWhere('packages_plan.name', 'like', '%' . $searchValue . '%')
        ->count();

        // Get records, also we have included search filter as well
        $records = PackagePlan::orderBy($columnName, $columnSortOrder)
            // ->where('packages_plan.status', '=', 1)
            ->whereNull('packages_plan.deleted_at')
            ->where('packages_plan.name', 'like', '%' . $searchValue . '%')           
            ->orWhere(function($query) use ($searchValue)
            {
                $query->whereNull('packages_plan.deleted_at');

            })
            ->select('packages_plan.*')
            // ->leftJoin('plans', 'plans.id', '=', 'AdminPlan.AdminPlan_id')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();

        foreach ($records as $key => $record) {
            if($record->status == 1){
                $status = '<a onchange="updatePackageStatus(\''.url('package-plans-update-status',base64_encode($record->id)).'\')" href="javascript:void(0);"><label class="switch s-primary mr-2"><input type="checkbox" value="1" checked id="accountSwitch{{$record->id}}"><span class="slider round"></span></label> </a>';
            }else{
                $status = '<a onchange="updatePackageStatus(\''.url('package-plans-update-status',base64_encode($record->id)).'\')" href="javascript:void(0);"><label class="switch s-primary   mr-2"><input type="checkbox" value="0" id="accountSwitch{{$record->id}}"><span class="slider round"></span></label></a>';
            }
            // if($record->discount_type == 'percent'){
            //      $discount = $this->getDiscountValue($record).' <small>(-'.$record->discount.'%)</small>';
            // }else{
            //     $discount = $this->getDiscountValue($record).' <small>(-INR'.$record->discount.')</small>';
            // }
            $data_arr[] = array(
                's_no' => $key + 1,
                "name" => $record->name,
                "price" => $record->price,
                "type" => $record->type,
                "payment_type" => $record->payment_type,         
                "status" => $status,

                "created_at" => date('j M Y h:i a',strtotime($record->created_at)),
                "action" => '
                    <div class="action-btn">    
                        <a  href="package-plans-edit/'.base64_encode($record->id).'"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>                    
                        <a href="javascript:;" onclick="deleteRowModal(\''.base64_encode($record->id).'\')"> <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-trash-2"><polyline points="3 6 5 6 21 6"></polyline><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line></svg></a>
                    </div>',
            );
        }

        $response = array(
            "draw" => intval($draw),
            "iTotalRecords" => $totalRecords,
            "iTotalDisplayRecords" => $totalRecordswithFilter,
            "aaData" => $data_arr,
            "totalRecords" => number_format($totalRecords),
            "activeRecords" => number_format($activeRecords),
            "inactiveRecords" => number_format($inactiveRecords),
            "deletedRecords" => number_format($deletedRecords),
        );

        echo json_encode($response);
    }


    public function add(){

        $features = PackageFeatures::where('status', 1)->whereNull('deleted_at')->get();
        return view('admin.packages_plan.add', compact('features'));
    }

    public function edit($id){
        $plan = PackagePlan::find(base64_decode($id));
        
        
        $features = PackageFeatures::where('status', 1)->whereNull('deleted_at')->get();
        $plan_features = PackageFeaturesRelation::where('package_id', $plan->id)->get();

        // print_r($plan);exit;


        $plan_prices = PlanPrice::where('plan_id', $plan->id)->where('status', 1)->get();

        return view('admin.packages_plan.add', compact('features', 'plan', 'plan_features', 'plan_prices'));
    }


    // public function store(Request $request){
    //     $request->validate([
    //         'title'=> 'required',
    //         'price' => 'required',
    //         'type' => 'required',
    //         'payment_type' => 'required'
    //     ]);


    //     // print_r($request->all());exit;


    //     $plan = !empty($request->id) ? PackagePlan::where('id', $request->id)->first() : new PackagePlan();


    //     $plan->name = $request->title;
    //     $plan->price = $request->price;
    //     $plan->type = $request->type;
    //     $plan->payment_type = $request->payment_type;


    //     $plan->status = $request->status;


    //     if ($plan->save()) {
    //         // upadet or create package_relation
    //         $relations = PackageFeaturesRelation::where('package_id', $plan->id)->get();

    //         if (count($relations) > 0) {
    //             PackageFeaturesRelation::where('package_id', $plan->id)->delete();
    //         }

    //         $features = $request->features;

    //         foreach ($features as $key => $feature) {
                
    //             $desc = $request->feature_desc[$key];
    //             PackageFeaturesRelation::create([
    //                 'package_id' => $plan->id,
    //                 'feature_id' => $feature,
    //                 'short_desc' => $desc
    //             ]);
    //         }
    //     }

    //     $message = !empty($request->id) ? 'Updated Successfully !' : 'Added Successfully !';

    //     return back()->with('message',  $message);

    // }


    public function createPaypalPlan($plan, $type, $price)
    {
        $paypal = new \App\Services\PayPalService();
        $token = $paypal->getAccessToken();

        $intervalMap = [
            'one_day' => ['unit' => 'DAY', 'count' => 1],
            'monthly' => ['unit' => 'MONTH', 'count' => 1],
            'quarterly' => ['unit' => 'MONTH', 'count' => 3],
            'half_yearly' => ['unit' => 'MONTH', 'count' => 6],
            'yearly' => ['unit' => 'YEAR', 'count' => 1],
        ];

        if (!isset($intervalMap[$type])) {
            throw new \Exception("Invalid payment type: " . $type);
        }

        $interval = $intervalMap[$type];

        $response = \Http::withToken($token)
            ->post(config('services.paypal.base_url') . '/v1/billing/plans', [
                "product_id" => config('services.paypal.product_id'),
                "name" => $plan->name . ' - ' . ucfirst($type),
                "billing_cycles" => [
                    [
                        "frequency" => [
                            "interval_unit" => $interval['unit'],
                            "interval_count" => $interval['count']
                        ],
                        "tenure_type" => "REGULAR",
                        "sequence" => 1,
                        "total_cycles" => 0,
                        "pricing_scheme" => [
                            "fixed_price" => [
                                "value" => (string)$price,
                                "currency_code" => "USD"
                            ]
                        ]
                    ]
                ],
                "payment_preferences" => [
                    "auto_bill_outstanding" => true
                ]
            ]);

        $data = $response->json();

        // print_r($data);exit;
        if (!isset($data['id'])) {
            print_r($data); // debug if error
        }

        return $data['id'];
    }

    public function activatePlan($planId)
    {
        $paypal = new \App\Services\PayPalService();
        $token = $paypal->getAccessToken();

        $response = Http::withToken($token)
            ->post(config('services.paypal.base_url') . "/v1/billing/plans/{$planId}/activate");

        return $response->json();
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'type' => 'required',
        ]);


        

        $plan = !empty($request->id)
            ? PackagePlan::find($request->id)
            : new PackagePlan();

        $plan->name = $request->title;
        $plan->type = $request->type;
        $plan->price = $request->price[0];
        $plan->payment_type = $request->payment_type[0];
        $plan->short_desc = $request->short_desc;
        $plan->status = $request->status;
        $plan->save();

        // 🔥 Get existing prices (important)
        $existingPrices = PlanPrice::where('plan_id', $plan->id)->get()->keyBy('payment_type');


        // print_r($existingPrices);exit;

        foreach ($request->payment_type as $key => $type) {

            $price = $request->price[$key];

            $existing = $existingPrices->get($type);

            // ✅ Check: price changed?
            if ($existing && $existing->price == $price) {
                // No change → skip
                continue;
            }

            // 🔥 Create NEW PayPal Plan
            $paypalPlanId = $this->createPaypalPlan($plan, $type, $price);
            // $this->activatePlan($paypalPlanId);

            // ❌ OLD ko delete nahi karna → inactive karo
            if ($existing) {
                $existing->update([
                    'status' => 0
                ]);
            }


            $days = 30;

            // ✅ NEW version insert
            PlanPrice::create([
                'plan_id' => $plan->id,
                'payment_type' => $type,
                'price' => $price,
                'paypal_plan_id' => $paypalPlanId,
                'status' => 1,
                'days' => $type == 'one_day' ? $days / $days * 1 : ($type == 'monthly' ? $days : ($type == 'quarterly' ? $days * 3 : ($type == 'half_yearly' ? $days * 6 : $days * 12)))
            ]);
        }

        // -------------------------------
        // FEATURES (safe update)
        // -------------------------------
        PackageFeaturesRelation::where('package_id', $plan->id)->delete();

        if (!empty($request->features)) {
            foreach ($request->features as $key => $feature) {

                PackageFeaturesRelation::create([
                    'package_id' => $plan->id,
                    'feature_id' => $feature,
                    'short_desc' => $request->feature_desc[$key] ?? null
                ]);
            }
        }

        return back()->with('message', 'Plan Saved Successfully!');
    }


    public function updateStatus(Request $request, $id){
        
        $feature = PackagePlan::find(base64_decode($id));

        if ($feature) {
            $feature->status = $feature->status  == 1 ? 0 : 1;

            if ($feature->save()) {
                $paypal = new PayPalService();
                if($feature->status == 1){


                    // print_r('activate');exit;
                    // activate Paypal Plan
                    $prices = PlanPrice::where('plan_id', $feature->id)->where('status', 1)->get();

                    foreach($prices as $price){
                        $paypal->activatePaypalPlan($price->paypal_plan_id);
                    }
                }
                else{
                    // print_r('deactivate');exit;
                    // deactivate Paypal Plan
                    $prices = PlanPrice::where('plan_id', $feature->id)->where('status', 1)->get();

                    foreach($prices as $price){
                        $paypal->deactivatePaypalPlan($price->paypal_plan_id);
                    }
                }
                // activate Paypal Plas
            }

            return response()->json([
                'message' => 'Plan Updated Successfully !'
            ]);
        }
        else{
            return response()->json([
                'message' => 'Something went wrong !'
            ]);
        }
    }


    public function delete(Request $request){
        $feature = PackagePlan::where('id',base64_decode($request->id))->first();

        
        $feature->deleted_at = time();

        if ($feature->save()) {
            return response()->json([
                'message' => 'Plan Deleted Successfully !'
            ]);            
        }
        else{
            return response()->json([
                'message' => 'Something went wrong !'
            ]);
        }
    }
}
