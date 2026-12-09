<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PackageFeatures;

class PlanFeaturesController extends Controller
{
    //

    public function index(){
        
        return view('admin.package_features.index');
    }



    public function getFeturesList(Request $request)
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
        $totalRecords = PackageFeatures::select('count(*) as allcount')->whereNull('package_features.deleted_at')->count();
        $inactiveRecords = PackageFeatures::select('count(*) as allcount')->where('status','0')->whereNull('package_features.deleted_at')->count();
        $activeRecords = PackageFeatures::select('count(*) as allcount')->where('status','1')->whereNull('package_features.deleted_at')->count();
        $deletedRecords = PackageFeatures::select('count(*) as allcount')->whereNotNull('package_features.deleted_at')->count();


        $totalRecordswithFilter = PackageFeatures::select('count(*) as allcount')->whereNull('package_features.deleted_at')
        ->orWhere('package_features.name', 'like', '%' . $searchValue . '%')
        ->count();

        // Get records, also we have included search filter as well
        $records = PackageFeatures::orderBy($columnName, $columnSortOrder)
            // ->where('package_features.status', '=', 1)
            ->whereNull('package_features.deleted_at')
            ->where('package_features.name', 'like', '%' . $searchValue . '%')           
            ->orWhere(function($query) use ($searchValue)
            {
                $query->whereNull('package_features.deleted_at');

            })
            ->select('package_features.*')
            // ->leftJoin('plans', 'plans.id', '=', 'AdminPlan.AdminPlan_id')
            ->skip($start)
            ->take($rowperpage)
            ->get();

        $data_arr = array();

        foreach ($records as $key => $record) {
            if($record->status == 1){
                $status = '<a onchange="updateStatus(\''.url('plan-features-update-status',base64_encode($record->id)).'\')" href="javascript:void(0);"><label class="switch s-primary mr-2"><input type="checkbox" value="1" checked id="accountSwitch{{$record->id}}"><span class="slider round"></span></label> </a>';
            }else{
                $status = '<a onchange="updateStatus(\''.url('plan-features-update-status',base64_encode($record->id)).'\')" href="javascript:void(0);"><label class="switch s-primary   mr-2"><input type="checkbox" value="0" id="accountSwitch{{$record->id}}"><span class="slider round"></span></label></a>';
            }
            // if($record->discount_type == 'percent'){
            //      $discount = $this->getDiscountValue($record).' <small>(-'.$record->discount.'%)</small>';
            // }else{
            //     $discount = $this->getDiscountValue($record).' <small>(-INR'.$record->discount.')</small>';
            // }
            $data_arr[] = array(
                's_no' => $key + 1,
                "name" => $record->name,
                "description" => $record->description,
                "price" => $record->price.' Credits',
                "total_price" => $record->total_price.' Credits',
                // "discount" => $discount,
                // "max_profit_percentage_for_admin" => $record->max_profit_percentage_for_admin,
                "status" => $status,

                "created_at" => date('j M Y h:i a',strtotime($record->created_at)),
                "action" => '<div class="action-btn">
                        <a  href="plan-features-edit/'.base64_encode($record->id).'"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path></svg></a>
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
