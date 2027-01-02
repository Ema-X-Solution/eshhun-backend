<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\RideStatusChanged;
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
        // A ride that ended, or that found no driver, no longer holds the rider
        // back from ordering again.
        $rider_exists_riderequest = RideRequest::whereNotIn('status', ['canceled', 'completed', 'no_drivers_available'])->where('rider_id', auth()->user()->id)->where('is_schedule', 0)->exists();
        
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

        if ($request->is('api/*')) {
            // The device does not decide who booked the ride or what state it
            // starts in: the rider comes from the token and the status from
            // whether this is a scheduled ride.
            $data['rider_id'] = auth()->id();
            $data['status'] = ((int) $request->is_schedule === 1) ? 'schedule' : 'pending';

            // The app measures the trip with its own copy of the legacy
            // Distance Matrix call, which Google has retired, so it can post a
            // zero distance and a fare built on nothing. When the posted
            // distance is missing the server measures the trip itself and
            // prices the ride from that measurement. A client that does send a
            // distance is checked exactly as before.
            $posted_distance = $this->postedDistanceInKm($request);

            if ($posted_distance === null) {
                $measurement = $this->measuredTrip($request);

                if ($measurement === null) {
                    return response()->json([
                        'is_succeeded' => false,
                        'response_data' => [
                            'message' => __('message.estimate_unavailable'),
                        ],
                        'error_description_key' => 'ESTIMATE_UNAVAILABLE',
                        'error_description' => __('message.estimate_unavailable'),
                    ], 400);
                }

                $fare = calculateRideFares($measurement['distance_in_unit'], $measurement['seconds'], [
                    'distance_unit'    => $data['distance_unit'],
                    'minimum_distance' => $service->minimum_distance,
                    'base_fare'        => $service->base_fare,
                    'per_distance'     => $service->per_distance,
                    'per_minute_drive' => $service->per_minute_drive,
                ], $coupon ?? null);

                // Store the trip the server measured, and the fare it priced,
                // instead of the zeros the device sent.
                $data['distance']          = $measurement['distance_in_unit'];
                $data['duration']          = $measurement['seconds'] / 60;
                $data['total_amount']      = $fare['total_amount'];
                $data['subtotal']          = $fare['subtotal'];
                $data['base_fare']         = $service->base_fare;
                $data['minimum_fare']      = $service->minimum_fare;
                $data['per_distance']      = $service->per_distance;
                $data['per_minute_drive']  = $service->per_minute_drive;

                // Everything downstream reads the request, not $data: the
                // fare-drift log and the response should see the same numbers.
                $request->merge([
                    'distance'                   => $measurement['distance_in_unit'],
                    'distance_in_unit'           => $measurement['distance_in_unit'],
                    'dropoff_distance_in_meters' => (int) round($measurement['distance_in_unit'] * 1000),
                    'dropoff_time_in_seconds'    => $measurement['seconds'],
                    'total_amount'               => $fare['total_amount'],
                    'subtotal'                   => $fare['subtotal'],
                ]);

                $fare_check = true;
            } else {
                // The fare is the server's. A posted amount that does not match
                // the server's own estimate for the same service, distance and
                // time is refused instead of being stored.
                $fare_check = $this->postedFareMatches($request, $service, $coupon ?? null);
            }

            // No usable distance means the ride was never priced: the app is
            // booking a trip the server cannot measure. That is not the rider
            // rewriting a fare, so it gets its own answer instead of a
            // FARE_MISMATCH they cannot act on.
            if ($fare_check === 'estimate_unavailable') {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.estimate_unavailable'),
                    ],
                    'error_description_key' => 'ESTIMATE_UNAVAILABLE',
                    'error_description' => __('message.estimate_unavailable'),
                ], 400);
            }

            if ($fare_check !== true) {
                return response()->json([
                    'is_succeeded' => false,
                    'response_data' => [
                        'message' => __('message.fare_mismatch'),
                    ],
                    'error_description_key' => 'FARE_MISMATCH',
                    'error_description' => __('message.fare_mismatch'),
                ], 400);
            }
        } elseif ((int) $request->is_schedule === 1) {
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

                // The push goes out from the queue now: the ride is written,
                // the rider gets their answer, and only then does a worker
                // talk to the push provider.
                RideStatusChanged::dispatch($result, 'created');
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

    /**
     * Does the posted total match what the server would charge for this ride?
     *
     * The app books the fare the estimate endpoint gave it, and the estimate is
     * computed by calculateRideFares(), the same formula used here, so a
     * legitimate booking matches exactly. Extra charges and helper fees are
     * posted separately and are taken off before the comparison.
     */
    protected function postedFareMatches(Request $request, $service, $coupon = null)
    {
        $posted = $request->total_amount;

        if ($posted === null || $posted === '' || !$service) {
            return true;
        }

        // The app sends distance_in_unit as a whole number of kilometres, so
        // it has already lost its decimals; dropoff_distance_in_meters is the
        // same distance to the metre and is what the estimate was built from.
        $distance = $this->postedDistanceInKm($request);

        // Zero metres is what a failed map lookup looks like, and nothing in
        // this app books a ride of no length.
        if ($distance === null) {
            return 'estimate_unavailable';
        }

        $seconds = (float) ($request->dropoff_time_in_seconds ?? 0);

        $service_data = [
            'distance_unit'    => optional($service->region)->distance_unit ?? 'km',
            'minimum_distance' => $service->minimum_distance,
            'base_fare'        => $service->base_fare,
            'per_distance'     => $service->per_distance,
            'per_minute_drive' => $service->per_minute_drive,
        ];

        $fare = calculateRideFares((float) $distance, $seconds, $service_data, $coupon);

        $server_total = (float) $fare['total_amount'];
        $server_subtotal = (float) $fare['subtotal'];

        $extra = (float) ($request->extra_charges_amount ?? 0);
        $helper = (float) ($request->total_helper_fee ?? 0);

        // The app may or may not fold the extra charges and the helper fee
        // into the total it posts, so every honest reading of the number is
        // accepted. A fare rewritten on the device matches none of them.
        $candidates = [
            (float) $posted,
            (float) $posted - $extra,
            (float) $posted - $extra - $helper,
        ];

        // A baisa of rounding either way is not a mismatch.
        $tolerance = max(0.05, $server_total * 0.01);

        foreach ($candidates as $posted_net) {
            if (abs($posted_net - $server_total) <= $tolerance
                || abs($posted_net - $server_subtotal) <= $tolerance) {
                return true;
            }
        }

        $posted_net = (float) $posted;

        try {
            \Log::channel('fares')->warning('booking refused: posted fare does not match the server estimate', [
                'time'            => now()->toDateTimeString(),
                'rider_id'        => auth()->id(),
                'service_id'      => $service->id ?? null,
                'distance_app'    => $distance,
                'seconds_app'     => $seconds,
                'client_amount'   => (float) $posted,
                'client_net'      => round($posted_net, 3),
                'server_total'    => round($server_total, 3),
                'server_subtotal' => round($server_subtotal, 3),
            ]);
        } catch (\Throwable $e) {
            // Logging must never change the answer.
        }

        return false;
    }

    /**
     * The distance the client posted, in kilometres, or null when it posted
     * none. Both the fare check and the store path read it through here, so
     * "the app did not measure this trip" means the same thing in both.
     */
    protected function postedDistanceInKm(Request $request)
    {
        $meters = $request->dropoff_distance_in_meters;

        if ($meters !== null && (float) $meters > 0) {
            return (float) $meters / 1000;
        }

        foreach (['distance_in_unit', 'distance'] as $field) {
            $value = $request->$field;

            if ($value !== null && (float) $value > 0) {
                return (float) $value;
            }
        }

        return null;
    }

    /**
     * Measure the trip on the server, for a booking whose client could not.
     *
     * Uses the same helper the estimate endpoint prices from, so a ride booked
     * without a client measurement is priced from the same kind of number the
     * rider was shown. Null when Google answers with no route, which the caller
     * answers as ESTIMATE_UNAVAILABLE rather than booking an unpriced ride.
     */
    protected function measuredTrip(Request $request)
    {
        $start_lat = $request->start_latitude;
        $start_lng = $request->start_longitude;
        $end_lat   = $request->end_latitude;
        $end_lng   = $request->end_longitude;

        if ($start_lat === null || $start_lng === null || $end_lat === null || $end_lng === null) {
            return null;
        }

        $matrix = mighty_get_distance_matrix($start_lat, $start_lng, $end_lat, $end_lng);
        $meters = distance_value_from_distance_matrix($matrix);

        if ($meters === null || (float) $meters <= 0) {
            return null;
        }

        return [
            'distance_in_unit' => (float) $meters / 1000,
            'seconds'          => (int) (duration_value_from_distance_matrix($matrix) ?? 0),
        ];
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

        // A ride can only be taken while it is still open and nobody is on it.
        // Without this a second driver could take a ride already assigned, and
        // the first driver's accept would be silently replaced.
        if (!in_array($riderequest->status, ['pending', 'new_ride_requested', 'schedule'], true) || !empty($riderequest->driver_id)) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.ride_already_taken'),
                ],
                'error_description_key' => 'RIDE_ALREADY_TAKEN',
                'error_description' => __('message.ride_already_taken'),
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
            
            // The rider's push and the other drivers' "already taken" push
            // are the listener's job now, off the request.
            RideStatusChanged::dispatch($riderequest, 'accepted');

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

            // completed is deliberately absent: a ride is finished through
            // complete-riderequest, which does the payment and the accounting.
            if ($request->filled('status') && ! in_array($request->status, [
                'pending', 'new_ride_requested', 'schedule', 'accepted',
                'arrived', 'started', 'end_ride', 'canceled',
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

            // Arrived and started both tell the rider, from the listener.
            if (in_array($request->status, ['arrived', 'started'], true)) {
                RideStatusChanged::dispatch($riderequest, $request->status);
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
