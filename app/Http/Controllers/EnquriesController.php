<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enquiry;
use App\Models\ClientUser;


class EnquriesController extends Controller
{
    //

    public function index(){
        
        return view('admin.enquries.index');
    }



    public function getEnquries(Request $request)
    {
        $draw = $request->draw;
        $start = $request->start;
        $rowperpage = $request->length;

        $columnIndex = $request->order[0]['column'] ?? 0;
        $columnName = $request->columns[$columnIndex]['data'] ?? 'id';
        $columnSortOrder = $request->order[0]['dir'] ?? 'desc';

        $searchValue = $request->search['value'] ?? '';

        /*
        |--------------------------------------------------------------------------
        | BASE QUERY
        |--------------------------------------------------------------------------
        */

        $query = Enquiry::query();


        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */

        if (!empty($searchValue)) {

            $query->where(function ($q) use ($searchValue) {

                $q->where('name', 'like', "%{$searchValue}%")
                    ->orWhere('phone', 'like', "%{$searchValue}%")
                    ->orWhere('email', 'like', "%{$searchValue}%")
                    ->orWhere('message', 'like', "%{$searchValue}%");
            });
        }


        /*
        |--------------------------------------------------------------------------
        | COUNTS
        |--------------------------------------------------------------------------
        */

        $totalRecords = Enquiry::count();

        $totalRecordswithFilter = $query->count();


        /*
        |--------------------------------------------------------------------------
        | RECORDS
        |--------------------------------------------------------------------------
        */

        $records = $query
            ->orderBy($columnName, $columnSortOrder)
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

            $id = base64_encode($record->id);

            $action = '
                <button type="button"
                        class="btn btn-sm btn-primary view-enquiry"
                        data-id="' . $id . '"
                        data-toggle="tooltip"
                        data-placement="top"
                        title="View Enquiry">

                    <i class="fas fa-eye"></i>

                </button>
            ';

            $status = match ($record->status) {

                'pending' => '
                    <span class="enquiry-status enquiry-status-pending">
                        <span class="status-dot"></span>
                        Pending
                    </span>
                ',
            
                'viewed' => '
                    <span class="enquiry-status enquiry-status-viewed">
                        <span class="status-dot"></span>
                        Viewed
                    </span>
                ',
            
                default => '
                    <span class="enquiry-status enquiry-status-default">
                        <span class="status-dot"></span>
                        ' . e(ucfirst($record->status ?? 'Unknown')) . '
                    </span>
                ',
            };
        
            $data_arr[] = [
        
                's_no' => $start + $key + 1,
        
                'name' => e($record->name ?? '-'),
        
                'phone' => e($record->phone ?? '-'),
        
                'email' => e($record->email ?? '-'),
        
                'type' => e($record->type ?? '-'),

                'status' => $status,
                
        
                'created_at' => $record->created_at
                    ? date('j M Y h:i a', strtotime($record->created_at))
                    : '-',
        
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

        ]);
    }

    public function getEnquiryData($id)
    {
        $enquiry = Enquiry::findOrFail(
            base64_decode($id)
        );

        /*
        |--------------------------------------------------------------------------
        | Mark as viewed
        |--------------------------------------------------------------------------
        */

        if ($enquiry->status === 'pending') {

            $enquiry->update([
                'status' => 'viewed'
            ]);

        }

        /*
        |--------------------------------------------------------------------------
        | Subject
        |--------------------------------------------------------------------------
        */

        $type = strtolower($enquiry->type ?? '');

        if ($type === 'update_pin') {

            $subject = 'Update PIN Request';

        } elseif ($type === 'enquiry') {

            $subject = 'New Enquiry';

        } else {

            $subject = ucwords(
                str_replace('_', ' ', $enquiry->type ?? 'Enquiry')
            );

        }


        $data = [

            'id' => base64_encode($enquiry->id),

            'name' => $enquiry->name ?? '-',

            'email' => $enquiry->email ?? '-',

            'phone' => $enquiry->phone ?? '-',

            'type' => $enquiry->type ?? '-',

            'subject' => $subject,

            'message' => $enquiry->message ?? '-',

            'status' => $enquiry->status,

            'created_at' => $enquiry->created_at
                ? $enquiry->created_at->format('d M Y h:i A')
                : '-',

        ];

        $user = ClientUser::where('email', $enquiry->email)->first();

        if ($user) {
            $data['user_id'] = base64_encode($user->id);
        }

        



        return response()->json([

            'status' => true,

            'data' => $data,

        ]);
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
