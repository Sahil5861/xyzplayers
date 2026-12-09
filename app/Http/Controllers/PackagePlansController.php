<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageFeatures;
use App\Models\PackagePlan;
use App\Models\PlanPrice;
use App\Models\PackageFeaturesRelation;
use App\Services\PayPalService;
use App\Services\SyncPlanService;
use Illuminate\Support\Facades\DB;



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
        $plan_features = [];
        return view('admin.packages_plan.add', compact('features', 'plan_features'));
    }

    public function edit($id)
    {
        $id = base64_decode($id);
        $plan         = PackagePlan::findOrFail($id);
        $plan_prices  = PlanPrice::where('plan_id', $id)->where('status', 1)->with('features')->get();
        $features     = PackageFeatures::where('status', 1)->whereNull('deleted_at')->get();

        // Group features by payment_type for the view
        $plan_features = PackageFeaturesRelation::where('package_id', $id)->get();

        return view('admin.packages_plan.add', compact(
            'plan', 'plan_prices', 'features', 'plan_features'
        ));
    }


    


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

            exit;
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

    // public function store(Request $request)
    // {
    //     $request->validate([
    //         'title'          => 'required|string|max:255',
    //         'type'           => 'required|string',
    //         'payment_type'   => 'required|array|min:1',
    //         'price'          => 'required|array|min:1',
    //         'price.*'        => 'required|numeric|min:0',
    //     ]);

    //     // ── Save / update plan ──────────────────────────────

    //     $isUpdate = !empty($request->id);
    //     $plan = $isUpdate
    //         ? PackagePlan::findOrFail($request->id)
    //         : new PackagePlan();

    //     $plan->name       = $request->title;
    //     $plan->type       = $request->type;
    //     $plan->short_desc = $request->short_desc;
    //     $plan->status     = $request->status ?? 1;
    //     // Keep backward-compat columns if your table still has them
    //     $plan->price        = $request->price[0];
    //     $plan->payment_type = $request->payment_type[0];
    //     $plan->save();

    //     // ── Pricing tiers ───────────────────────────────────
    //     $existingPrices = PlanPrice::where('plan_id', $plan->id)
    //         ->get()
    //         ->keyBy('payment_type');

    //     foreach ($request->payment_type as $key => $type) {

    //         $price    = $request->price[$key];
    //         $duration = $this->getDuration($type);
    //         $existing = $existingPrices->get($type);


    //         // print_r($type);exit;
    //         if ($existing && $existing->price == $price) {
    //             // Price unchanged — keep existing PayPal plan, just re-link features below
    //             continue;
    //         }

    //         // New PayPal billing plan
    //         $paypalPlanId = $this->createPaypalPlan($plan, $type, $price);
    //         // $paypalPlanId = 100;

    //         // Soft-deactivate old price row
    //         if ($existing) {
    //             $existing->update(['status' => 0]);
    //         }

    //         PlanPrice::create([
    //             'plan_id'        => $plan->id,
    //             'payment_type'   => $type,
    //             'price'          => $price,
    //             'paypal_plan_id' => $paypalPlanId,
    //             'status'         => 1,
    //             'days'           => $duration,
    //         ]);
    //     }

    //     // ── Features per pricing type ───────────────────────
    //     // Delete old feature relations for this plan
    //     PackageFeaturesRelation::where('package_id', $plan->id)->delete();

    //     // $request->features is: features[0][] = [id, id], features[1][] = [id]
    //     // payment_type[0] = monthly, payment_type[1] = quarterly ...
    //     if (!empty($request->features)) {
    //         foreach ($request->features as $pricingIndex => $featureIds) {

    //             $paymentType = $request->payment_type[$pricingIndex] ?? null;

    //             if (!$paymentType || empty($featureIds)) continue;

    //             foreach ($featureIds as $featureId) {
    //                 PackageFeaturesRelation::create([
    //                     'package_id'   => $plan->id,
    //                     'feature_id'   => $featureId,
    //                     'payment_type' => $paymentType,   // ← new column
    //                     'short_desc'   => null,            // no longer used
    //                 ]);
    //             }
    //         }
    //     }

    //     $syncPlanService = new SyncPlanService();

    //     $syncPlanService->syncPackagePlan(
    //         $plan->fresh(),
    //         $isUpdate ? 'update' : 'create'
    //     );

    //     return back()->with('message', 'Plan saved successfully!');
    // }


    public function store(Request $request)
    {
        $request->validate([
            'id'             => 'nullable|integer',
            'title'          => 'required|string|max:255',
            'type'           => 'required|string',

            'payment_type'   => 'required|array|min:1',
            'payment_type.*' => 'required|string',

            'plan_price_id'   => 'nullable|array',
            'plan_price_id.*' => 'nullable|integer',

            'price'          => 'required|array|min:1',
            'price.*'        => 'required|numeric|min:0',

            'features'       => 'nullable|array',
            'features.*'     => 'nullable|array',
            'features.*.*'   => 'integer|exists:package_features,id',
        ]);

        $isUpdate = !empty($request->id);

        
        foreach ($request->payment_type as $key => $type) {
            $duration = $this->getDuration($type);
            return response()->json([
                'data' => $request->payment_type,
                'duration' => $duration
            ]);
        }

        DB::transaction(function () use ($request, $isUpdate) {

            // ── Save / update plan ──────────────────────────────

            $plan = $isUpdate
                ? PackagePlan::findOrFail($request->id)
                : new PackagePlan();

            $plan->name       = $request->title;
            $plan->type       = $request->type;
            $plan->short_desc = $request->short_desc;
            $plan->status     = $request->status ?? 1;

            // Backward compatibility
            $plan->price        = $request->price[0];
            $plan->payment_type = $request->payment_type[0];


            $plan->save();


            


            // ── Pricing tiers ───────────────────────────────────

            $activePriceIds = [];

            $planPrices = [];

            foreach ($request->payment_type as $key => $type) {

                $planid = $plan->id;

                $price    = $request->price[$key];
                $duration = $this->getDuration($type);

                // Existing pricing row ID from edit form
                $priceId = $request->plan_price_id[$key] ?? null;

                $existing = null;

                if ($priceId) {
                    $existing = PlanPrice::where('id', $priceId)
                        ->where('plan_id', $plan->id)
                        ->where('status', 1)
                        ->first();
                }

                // ── Existing price unchanged ─────────────────────

                if ($existing && (float) $existing->price == (float) $price) {

                    $planPrice = $existing;

                    $planPrice->update([
                        'payment_type' => $type,
                        'days'         => $duration,
                    ]);

                } else {

                    // ── Price changed: deactivate old price ──────

                    if ($existing) {
                        $existing->update([
                            'status' => 0,
                        ]);
                    }

                    // Create new PayPal billing plan if required
                    $paypalPlanId = $this->createPaypalPlan($plan, $type, $price);

                    // ── Create new pricing row ───────────────────

                    $planPrice = PlanPrice::create([
                        'plan_id'        => $planid,
                        'payment_type'   => $type,
                        'price'          => $price,
                        'paypal_plan_id' => $paypalPlanId,
                        'status'         => 1,
                        'days'           => $duration,
                    ]);
                }

                // Store active pricing row IDs
                $activePriceIds[] = $planPrice->id;
                $planPrices[] = $planPrice;


                // ── Features for this pricing tier ──────────────

                // Delete existing features for this specific price
                PackageFeaturesRelation::where(
                    'plan_price_id',
                    $planPrice->id
                )->delete();

                // Features submitted for current pricing block
                $featureIds = $request->input("features.$key", []);

                foreach ($featureIds as $featureId) {

                    PackageFeaturesRelation::create([
                        'package_id'    => $plan->id,
                        'plan_price_id' => $planPrice->id,
                        'feature_id'    => $featureId,
                        'payment_type'  => $type,
                        'short_desc'    => null,
                    ]);
                }
            }

            return response()->json([
                'planPrice' => $planPrices
            ]);


            // ── Deactivate removed pricing tiers ────────────────

            PlanPrice::where('plan_id', $plan->id)
                ->where('status', 1)
                ->whereNotIn('id', $activePriceIds)
                ->update([
                    'status' => 0,
                ]);


            // ── Sync plan ──────────────────────────────────────

            $syncPlanService = new SyncPlanService();

            $syncPlanService->syncPackagePlan(
                $plan->fresh(),
                $isUpdate ? 'update' : 'create'
            );

        });

        return back()->with('message', 'Plan saved successfully!');
    }

    // ── Helper ──────────────────────────────────────────────
    private function getDuration(string $type): int
    {
        switch ($type) {

            case 'one_day':
                return 1;

            case 'monthly':
                return 30;

            case 'quarterly':
                return 90;

            case 'half_yearly':
                return 180;

            case 'yearly':
                return 360;

            default:
                return 30;
        }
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
        $plan = PackagePlan::where('id',base64_decode($request->id))->first();

        
        $plan->deleted_at = time();

        $syncPlanService->syncPackagePlan(
            $plan->fresh(),
            'delete'
        );

        if ($plan->save()) {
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
