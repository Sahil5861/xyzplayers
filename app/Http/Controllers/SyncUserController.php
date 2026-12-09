<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\ClientUser;
use App\Models\UserPlanDetails;
use Illuminate\Support\Facades\Log;

class SyncUserController extends Controller
{
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Verify Sync Secret
        |--------------------------------------------------------------------------
        */

        if ($request->secret !== env('SYNC_SECRET')) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        $data = $request->data;

        if (empty($data['email'])) {
            return response()->json([
                'success' => false,
                'message' => 'Email is required',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Create / Update User
        |--------------------------------------------------------------------------
        */

        $user = ClientUser::updateOrCreate(
            [
                'email' => $data['email'],
            ],
            [
                'name'          => $data['name'] ?? 'PayPal User',
                'mobile'        => $data['mobile'] ?? null,
                'created_by'    => $data['created_by'] ?? 1,
                'login_pin'     => $data['login_pin'] ?? null,
                'login_pin_app' => $data['login_pin_app'] ?? null,
                'over18_pin'    => $data['over18_pin'] ?? null,
                'has_demo_plam' => $data['remaining_minutes'],
                'demo_minutes'  => $data['demo_minutes'],
                'remaining_minutes' => $data['remaining_minutes'],
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'User synced successfully',
            'user_id' => $user->id,
        ]);
    }


    public function addUser(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Verify Secret
        |--------------------------------------------------------------------------
        */

        if (!hash_equals(
            (string) env('SYNC_SECRET'),
            (string) $request->secret
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized',
            ], 401);
        }

        try {

            $data = $request->input('data', []);

            /*
            |--------------------------------------------------------------------------
            | Basic Validation
            |--------------------------------------------------------------------------
            */

            if (empty($data['login_pin'])) {
                return response()->json([
                    'success' => false,
                    'message' => 'Login PIN is required.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Find Existing User By OLD Login PIN
            |--------------------------------------------------------------------------
            */

            $user = null;

            if (!empty($data['old_login_pin'])) {

                $user = ClientUser::where(
                    'login_pin',
                    $data['old_login_pin']
                )->first();
            }

            /*
            |--------------------------------------------------------------------------
            | Determine Create / Update
            |--------------------------------------------------------------------------
            */

            $isNewUser = false;

            if (!$user) {

                $isNewUser = true;

                $user = new ClientUser();

                $user->current_amount = 0;

                // Add defaults required by ZX24
                $user->created_by = $data['created_by'];
            }


            /*
            |--------------------------------------------------------------------------
            | Basic Details
            |--------------------------------------------------------------------------
            */

            $user->name = $data['name'] ?? '';

            $user->email = $data['email'] ?? '';

            $user->mobile = $data['mobile'] ?? '';

            $user->box_mac_address =
                $data['box_mac_address'] ?? '';

            $user->address =
                $data['address'] ?? '';

            $user->hf_number =
                $data['hf_number'] ?? '';

            $user->street_number =
                $data['street_number'] ?? '';

            $user->landmark =
                $data['landmark'] ?? '';

            $user->country =
                $data['country'] ?? '';

            $user->city =
                $data['city'] ?? '';

            $user->pincode =
                $data['pincode'] ?? '';


            /*
            |--------------------------------------------------------------------------
            | Role / Status
            |--------------------------------------------------------------------------
            */

            $user->role = $data['role'] ?? 4;

            $user->status = $data['status'] ?? 1;


            /*
            |--------------------------------------------------------------------------
            | PINs
            |--------------------------------------------------------------------------
            |
            | User old_login_pin se mil chuka hai.
            | Ab new/current login_pin save kar sakte hain.
            |
            */

            $user->login_pin = $data['login_pin'];

            $user->login_pin_app =
                $data['login_pin_app'] ?? null;

            $user->over18_pin = $data['over18_pin'] ?? null;
            
            $user->has_demo_plan = $data['has_demo_plan'];
            $user->demo_minutes = $data['demo_minutes'];
            $user->remaining_minutes = $data['remaining_minutes'];


            /*
            |--------------------------------------------------------------------------
            | Wallet
            |--------------------------------------------------------------------------
            */

            $user->current_amount = $data['current_amount'] ?? 0;


            /*
            |--------------------------------------------------------------------------
            | Password
            |--------------------------------------------------------------------------
            */

            if (
                array_key_exists('real_password', $data) &&
                !empty($data['real_password'])
            ) {

                $user->real_password = $data['real_password'];

                $user->password = $data['password'];
            }


            /*
            |--------------------------------------------------------------------------
            | Save
            |--------------------------------------------------------------------------
            */

            $user->save();

            if (!empty($data['plan'])) {

                $plan = $data['plan'];
        
                UserPlanDetails::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'plan_id' => $plan['plan_id'],
                    ],
                    [
                        'plan_original_price' => $plan['plan_original_price'] ?? 0,
                        'plan_validity'       => $plan['plan_validity'] ?? 0,
                        'role'                => $plan['role'] ?? 'superadmin',
                        'plan_purchase_price' => $plan['plan_purchase_price'] ?? 0,
                        'plan_purchased_by'   => $plan['plan_purchased_by'],
                        'plan_end_date'       => $plan['plan_end_date'] ?? null,
                        'status'              => $plan['status'] ?? 1,
                    ]
                );
            }


            return response()->json([
                'success' => true,

                'message' => $isNewUser
                    ? 'User created successfully.'
                    : 'User updated successfully.',

                'action' => $isNewUser
                    ? 'created'
                    : 'updated',

                'user_id' => $user->id,

                'old_login_pin' =>
                    $data['old_login_pin'] ?? null,

                'login_pin' => $user->login_pin,
            ]);

        } catch (\Throwable $e) {

            Log::error('ZX24 User Sync Failed', [
                'error' => $e->getMessage(),

                'old_login_pin' =>
                    $request->input('data.old_login_pin'),

                'login_pin' =>
                    $request->input('data.login_pin'),

                'email' =>
                    $request->input('data.email'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'User sync failed.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}