<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RideRequest;
use App\DataTables\RideRequestDataTable;
use App\Http\Requests\RideRequestRequest;
use App\Models\Coupon;
use App\Models\Payment;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use App\Traits\PaymentTrait;
use App\Traits\RideRequestTrait;
use App\Jobs\NotifyViaMqtt;
use App\Http\Resources\RideRequestResource;
use App\Models\Notification;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Exception\FirebaseException;
use App\Services\FCMService;
use Illuminate\Support\Facades\Log;

class RideRequestController extends Controller
{
    use PaymentTrait, RideRequestTrait;
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(RideRequestDataTable $dataTable)
    {
        $pageTitle = __('message.list_form_title',['form' => __('message.riderequest')] );
        $auth_user = authSession();
        $assets = ['datatable'];
        $button = '';
        return $dataTable->render('global.datatable', compact('pageTitle','button','auth_user'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.riderequest')]);
        
        return view('riderequest.form', compact('pageTitle'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->all();
        
    
        // Check if the rider has registred a riderequest already
        $rider_exists_riderequest = RideRequest::whereNotIn('status', ['canceled', 'completed'])->where('rider_id', auth()->user()->id)->where('is_schedule', 0)->exists();
        
        if($rider_exists_riderequest) {
            //return json_message_response(__('message.rider_already_in_riderequest'), 400);
            return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Rider has already in ride.'
                ],
            'error_description_key' => 'Ride requested',
            'error_description' => 'Already requested to ride.'
            ], 400);
        }
        
        $coupon_code = $request->coupon_code;

        if( $coupon_code != null ) {
            $coupon = Coupon::where('code', $coupon_code)->first();
            $status = isset($coupon_code) ? 400 : 200;
        
            if($coupon != null) {
                $status = Coupon::isValidCoupon($coupon);
            }
            if( $status != 200 ) {
                $response = couponVerifyResponse($status);
                return json_custom_response($response,$status);
            } else {
                $data['coupon_code'] = $coupon->id;
                $data['coupon_data'] = $coupon;
            }
        }

        $service = Service::with('region')->where('id',$request->service_id)->first();
        $data['distance_unit'] = $service->region->distance_unit ?? 'km';
        
        if ((int) $request->is_schedule === 1) {
            $data['status'] = 'schedule';
        }

        
        $result = RideRequest::create($data);

        // Fare drift check (log only): the stored and charged amount is never changed here.
        if ($service) {
            $coupon_for_check = isset($coupon) ? $coupon : null;

            app(\App\Http\Controllers\API\RideRequestController::class)->logFareDrift(
                $service,
                (float) ($request->distance ?? 0),
                0,
                0,
                (float) ($request->extra_charges_amount ?? 0),
                $coupon_for_check,
                $request->total_amount ?? $request->subtotal,
                ['stage' => 'store', 'ride_request_id' => $result->id, 'rider_id' => $result->rider_id]
            );
        }

        if ($result->total_amount === null || (float) $result->total_amount <= 0 || (float) ($result->distance ?? 0) <= 0) {
            try {
                \Log::channel('fares')->warning('ride stored without a fare or with zero distance', [
                    'time'            => now()->toDateTimeString(),
                    'ride_request_id' => $result->id,
                    'rider_id'        => $result->rider_id,
                    'service_id'      => $result->service_id,
                    'distance_app'    => $result->distance,
                    'total_amount'    => $result->total_amount,
                    'subtotal'        => $result->subtotal,
                ]);
            } catch (\Throwable $e) {
                // Logging must never break ride creation.
            }
        }

        $message = __('message.save_form', ['form' => __('message.riderequest')]);

        if( $result->status == 'new_ride_requested' ) {

            $history_data = [
                'ride_request_id'   => $result->id,
                'history_type'      => $result->status,
                'ride_request'      => $result,
            ];
            saveRideHistory($history_data);
            $this->acceptDeclinedRideRequest($result,$request->all());
        } else {
            $history_data = [
                'history_type'      => $result->status,
                'ride_request_id'   => $result->id,
                'ride_request'      => $result,
            ];
    
            saveRideHistory($history_data);
        }
        if($request->is('api/*')) {
            $response = [
                'riderequest_id' => $result->id,
                'message' => $message
            ];

            // The push result is only filled in the pending branch below, and
            // it is part of the response whatever the status. Without this the
            // response touched an undefined variable, which Laravel turns into
            // an exception after the ride was already written.
            $fcmresult = null;

            if($request->status == "pending"){
                
                $deviceTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('users.user_type', 'driver')
                    ->where('users.service_id', $result->service_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
                
                $title = 'New Ride Request';
                $body = 'A new ride request is available. Respond now to accept the ride.';
                
            //return $deviceTokens;
                $fcmresult=null;
                $FcmToken = array_merge($deviceTokens);
                
            if ((int) $request->is_schedule === 0) {
                
                if (!empty($FcmToken)) {
                    // $result = FCMService::pushNotificationsToTokens(
                    //     $FcmToken,
                    //     'New Ride Request',
                    //     'A new ride request is available. Respond now to accept the ride.',
                    // );
                    $fcmresult = FCMService::pushNotificationsToTokens(
                        $FcmToken,
                        $title,
                        $body,
                        [
                            'ride_request_id' => $result->id,
                        ]
                    );
                }
                
                }
                
                
                
            }
            
            Log::info('Ride request :', $data);
        
            //return json_custom_response($response);
            return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'FCM_Response' => $fcmresult,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
		}
		
		
		
	
        return redirect()->route('riderequest.index')->withSuccess($message);
    }

    public function acceptRideRequest(Request $request)
    {
        $riderequest = RideRequest::find($request->id);

        if($riderequest == null) {
            $message = __('message.not_found_entry', ['name' => __('message.riderequest')]);
            //return json_message_response($message);
            return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Not found entry'
                ],
            'error_description_key' => 'Not found request',
            'error_description' => 'This ride request not found'
            ], 400);
        }

        if( request()->has('is_accept') && request('is_accept') == 1 ) {
            $actor = auth()->user();
            $isAdmin = $actor && method_exists($actor, 'hasRole') && $actor->hasRole('admin');

            // The accepting driver is the authenticated driver, never a client-supplied id.
            // An admin may still accept on behalf of a driver from the panel.
            $driverId = $isAdmin ? request('driver_id') : ($actor ? $actor->id : null);
            $driver = $driverId ? User::find($driverId) : null;

            if (!$driver) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => 'Driver not found'
                    ],
                    'error_description_key' => 'INVALID_DRIVER',
                    'error_description' => 'The accepting driver could not be resolved.'
                ], 403);
            }

            if (!$isAdmin) {
                if ($driver->user_type !== 'driver' || !$driver->is_verified_driver) {
                    return response()->json([
                        'is_succeeded' => false,
                        'response_data' => [
                            'message' => 'Driver is not verified'
                        ],
                        'error_description_key' => 'DRIVER_NOT_VERIFIED',
                        'error_description' => 'Only a verified driver can accept a ride request.'
                    ], 403);
                }

                if ($driver->is_available !== null && (int) $driver->is_available === 0) {
                    Log::warning('riderequest-respond blocked: driver not available', [
                        'driver_id' => $driver->id,
                        'ride_request_id' => $riderequest->id,
                    ]);

                    return response()->json([
                        'is_succeeded' => false,
                        'response_data' => [
                            'message' => 'Driver is not available'
                        ],
                        'error_description_key' => 'DRIVER_NOT_AVAILABLE',
                        'error_description' => 'Set the driver as available before accepting a ride request.'
                    ], 400);
                }
            }

            $riderequest->driver_id = $driverId;
            $riderequest->status = 'accepted';
            $riderequest->max_time_for_find_driver_for_ride_request = 0;
            $riderequest->otp = rand(1000, 9999);
            $riderequest->riderequest_in_driver_id = null;
            $riderequest->riderequest_in_datetime = null;
            $riderequest->save();
            $result = $riderequest;

            $history_data = [
                'history_type'      => 'accepted',
                'ride_request_id'   => $result->id,
                'ride_request'      => $result,
            ];
    
            saveRideHistory($history_data);
            $riderequest->driver->update(['is_available' => 0]);
        } else {
            $result = $this->acceptDeclinedRideRequest($riderequest, $request->all());
        }

        $message = __('message.updated');
        if( $result->driver_id == null ) {
            $message = __('message.save_form',[ 'form' => __('message.riderequest') ] );
        }
        if($request->is('api/*')) {
            
            $response = [
                'ride_request_id' => $result->id,
                'message' => 'Ride Request Accepted'
            ];
            
            $url = 'https://fcm.googleapis.com/fcm/send';
                $deviceTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('user_fcm_tokens.user_id', $riderequest->rider_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
                    
                $FcmToken = array_merge($deviceTokens);
                $accepted_ride_id = $riderequest->id;

                // One HTTP call per device, and the driver is waiting for the
                // accept. Answer first, push once the response is on its way.
                app()->terminating(function () use ($FcmToken, $accepted_ride_id) {
                    if (!empty($FcmToken)) {
                        FCMService::pushNotificationsToTokens(
                            $FcmToken,
                            'Ride Request Accepted',
                            'Your ride request is accepted by driver',
                            [
                                'ride_request_id' => $accepted_ride_id,
                            ]
                        );
                    }
                });
                
         
                
             $otherDriverTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('users.user_type', 'driver')
                    ->where('users.id', '!=', request('driver_id'))
                    ->where('users.service_id', $riderequest->service_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
          
            $taken_ride_id = $riderequest->id;
            app()->terminating(function () use ($otherDriverTokens, $taken_ride_id) {
                if (!empty($otherDriverTokens)) {
                    FCMService::pushNotificationsToTokens(
                        $otherDriverTokens,
                        'Ride Request Taken',
                        'This ride request has already been accepted by another driver',
                        [
                            'ride_request_id' => $taken_ride_id,
                        ]
                    );
                }
            });
            
            //return json_custom_response($response);
            return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
		}
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        if (!auth()->user()->can('riderequest show')) {
            abort(403, __('message.action_is_unauthorized'));
        }
        $pageTitle = __('message.add_form_title',[ 'form' => __('message.riderequest')]);
        $data = RideRequest::findOrFail($id);

        if( $data != null ) {
            $auth_user = auth()->user();
            if (count($auth_user->unreadNotifications) > 0) {
                $auth_user->unreadNotifications->where('data.type','!=', 'complaintcomment')->where('data.id', $id)->markAsRead();
            }
        }
        return view('riderequest.show', compact('data'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $pageTitle = __('message.update_form_title',[ 'form' => __('message.riderequest')]);
        $data = RideRequest::findOrFail($id);
        
        return view('riderequest.form', compact('data', 'pageTitle', 'id'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(RideRequestRequest $request, $id)
    {
        $riderequest = RideRequest::findOrFail($id);

        // Only the rider who booked the ride and the driver it was offered to
        // or taken by may change it.
        if (! $this->canAccessRide($riderequest)) {
            if ($request->is('api/*')) {
                return $this->rideNotAuthorizedResponse();
            }

            abort(403, __('message.ride_not_authorized'));
        }

        // if( $request->has('otp') ) {
        //     if($riderequest->otp != $request->otp) {
        //         //return json_message_response(__('message.otp_invalid'), 400);
        //         return response()->json([
        //             'is_succeeded' => false,
        //             'response_data' => [
        //                 'message' => 'OTP is invalid!'
        //                 ],
        //             'error_description_key' => 'Invalid Otp',
        //             'error_description' => 'Wrong otp, please provide valid otp'
        //             ], 400);
        //     }
        // }
        // RideRequest data...
        if ($request->is('api/*')) {
            // A finished ride stays finished, and the app may only change the
            // fields it owns. Identity, assignment and money columns are not
            // set through this route, whatever the request carries.
            if (in_array($riderequest->status, ['completed', 'canceled'], true)) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.ride_already_finished'),
                    ],
                    'error_description_key' => 'ride_already_finished',
                    'error_description' => __('message.ride_already_finished'),
                ], 400);
            }

            if ($request->filled('status') && ! in_array($request->status, [
                'pending', 'new_ride_requested', 'schedule', 'accepted',
                'arrived', 'started', 'end_ride', 'completed', 'canceled',
            ], true)) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.ride_status_invalid'),
                    ],
                    'error_description_key' => 'ride_status_invalid',
                    'error_description' => __('message.ride_status_invalid'),
                ], 400);
            }

            // Cancelling has its own rules: who may, until when, what it
            // costs and who has to be told. Setting the status here skipped
            // all of them.
            if ($request->filled('status') && $request->status === 'canceled') {
                $current_user = auth()->user();
                $role = ((int) $riderequest->rider_id === (int) $current_user->id) ? 'rider' : 'driver';

                if (! $this->canCancelRide($riderequest, $role)) {
                    $key = in_array($riderequest->status, ['started', 'in_progress'], true)
                        ? 'ride_already_started'
                        : 'ride_cannot_cancel_now';

                    return response()->json([
                        'is_succeeded' => false,
                        'response_data' => [
                            'message' => __('message.' . $key),
                        ],
                        'error_description_key' => 'INVALID_STATUS',
                        'error_description' => __('message.' . $key),
                    ], 400);
                }

                $fee = $this->cancelRideRequest($riderequest, $role, $request->reason);

                return response()->json([
                    'is_succeeded' => true,
                    'response_data' => [
                        'message' => __('message.ride.canceled'),
                        'cancel_by' => $role,
                        'cancelation_charges' => $fee,
                    ],
                    'error_description_key' => null,
                    'error_description' => null,
                ], 200);
            }

            $riderequest->fill($request->only([
                'status', 'payment_type', 'datetime', 'seat_count',
                'start_latitude', 'start_longitude', 'start_address',
                'end_latitude', 'end_longitude', 'end_address',
                'coupon_code', 'otp', 'is_change_payment_type', 'is_accept',
            ]))->update();
        } else {
            $riderequest->fill($request->all())->update();
        }
        $message = __('message.update_form',[ 'form' => __('message.riderequest') ] );
        if($riderequest->status == 'new_ride_requested') {
            if($riderequest->riderequest_in_driver_id == null) {
                $this->acceptDeclinedRideRequest($riderequest, $request->all());
            }
            if($request->is('api/*')) {
            
                //return json_message_response($message);
                return response()->json([
                'is_succeeded' => true,
                'response_data' => [
                    'message' => $message
                    ],
                'error_description_key' => null,
                'error_description' => null
                ], 200);
            }
        }
        $payment = Payment::where('ride_request_id',$id)->first();

        if( $request->has('is_change_payment_type') && request('is_change_payment_type') == 1 )
        {
            $payment->update(['payment_type' => request('payment_type')]);

            $message = __('message.change_payment_type');
            $notify_data = new \stdClass();
            $notify_data->success = true;
            $notify_data->success_type = 'change_payment_type';
            $notify_data->success_message = $message;
            $notify_data->result = new RideRequestResource($riderequest);
            
            dispatch(new NotifyViaMqtt('ride_request_status_'.$riderequest->driver_id, json_encode($notify_data)));

            return json_message_response($message);
        }
        
        $history_data = [
            'history_type'      => request('status'),
            'ride_request_id'   => $id,
            'ride_request'      => $riderequest,
        ];

        saveRideHistory($history_data);

        if($request->is('api/*')) {
            
            $url = 'https://fcm.googleapis.com/fcm/send';
            
            if($request->status == "canceled"){
                
                 $deviceTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('users.user_type', 'driver')
                    ->where('users.service_id', $request->service_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
                
            //   $deviceTokens = DB::table('users')
            //         ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
            //         ->where('users.user_type', 'driver')
            //         ->whereNotNull('user_fcm_tokens.token')
            //         ->pluck('user_fcm_tokens.token')
            //         ->all();
                    
                $title = 'Canceled Ride Request';
                $body = 'A ride request was canceled.';
           
                
            }
            
            if($request->status == "started"){
                
                $deviceTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('users.id', $riderequest->rider_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
                    
                $title = 'Ride Started';
                $body = 'Your ride has started. You can track your driver live in the app.';
                
               
                
            }
            
             if($request->status == "arrived"){
                
                $deviceTokens = DB::table('users')
                    ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
                    ->where('users.id', $riderequest->rider_id)
                    ->whereNotNull('user_fcm_tokens.token')
                    ->pluck('user_fcm_tokens.token')
                    ->all();
                    
                $title = 'Truck Arrived';
                $body = 'The truck has arrived at your location. Please proceed to load your items and confirm with the driver.';

                
            }
            
              $FcmToken = array_merge($deviceTokens);
                
                if (!empty($FcmToken)) {
                  
                    $result = FCMService::pushNotificationsToTokens(
                        $FcmToken,
                        $title,
                        $body,
                        [
                            'ride_request_id' => $id,
                        ]
                    );
                }
                
            
            //return json_message_response($message);
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
		}

        if(auth()->check()){
            return redirect()->route('riderequest.index')->withSuccess(__('message.update_form',['form' => __('message.riderequest')]));
        }
        return redirect()->back()->withSuccess(__('message.update_form',['form' => __('message.riderequest') ] ));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        if(env('APP_DEMO')){
            $message = __('message.demo_permission_denied');
            if(request()->ajax()) {
                return response()->json(['status' => true, 'message' => $message ]);
            }
            return redirect()->route('riderequest.index')->withErrors($message);
        }
        $riderequest = RideRequest::find($id);

        // Nobody deletes someone else's ride by guessing an id.
        if ($riderequest != null && ! $this->canAccessRide($riderequest)) {
            if (request()->is('api/*')) {
                return $this->rideNotAuthorizedResponse();
            }

            abort(403, __('message.ride_not_authorized'));
        }

        $status = 'errors';
        $message = __('message.not_found_entry', ['name' => __('message.riderequest')]);

        if($riderequest != '') {
            $search = "id".'":'.$id;
            Notification::where('data','like',"%{$search}%")->delete();
            $riderequest->delete();
            $status = 'success';
            $message = __('message.delete_form', ['form' => __('message.riderequest')]);
        }

        if(request()->is('api/*')){
            //return json_message_response( $message );
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        }

        if(request()->ajax()) {
            return response()->json(['status' => true, 'message' => $message ]);
        }

        return redirect()->back()->with($status,$message);
    }
  
}
