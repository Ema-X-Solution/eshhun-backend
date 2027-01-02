<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Events\RideStatusChanged;
use App\Models\RideRequest;
use App\Models\RideRequestRating;
use App\Models\Coupon;
use App\Http\Resources\RideRequestResource;
use App\Http\Resources\ComplaintResource;
use Carbon\Carbon;
use App\Models\Payment;
use App\Models\User;
use App\Jobs\NotifyViaMqtt;
use Illuminate\Support\Facades\Http;
use Validator;
use DB;
use Kreait\Firebase\Factory;
use Kreait\Firebase\Messaging\CloudMessage;
use Kreait\Firebase\Exception\MessagingException;
use Kreait\Firebase\Exception\FirebaseException;
use App\Traits\RideRequestTrait;
use App\Traits\PaymentTrait;

class RideRequestController extends Controller
{
    use RideRequestTrait, PaymentTrait;

    public function getList(Request $request)
    {
        // $riderequest = RideRequest::query();
        
        $riderequest = RideRequest::query()
        //->where('status', 'completed')
        ;

        // A user only ever lists their own rides. Admins may filter freely.
        $current_user = auth()->user();
        $is_admin = $current_user && method_exists($current_user, 'hasRole') && $current_user->hasRole('admin');

        if (!$is_admin) {
            $riderequest->where(function ($q) use ($current_user) {
                $q->where('rider_id', $current_user->id)
                    ->orWhere('driver_id', $current_user->id);
            });
        }


        $riderequest->when(request('service_id'), function ($q) {
            return $q->where('service_id', request('service_id'));
        });

        $riderequest->when(request('is_schedule'), function ($q) {
            return $q->where('is_schedule', request('is_schedule'));
        });

        $riderequest->when($is_admin && request('rider_id'), function ($q) {
            return $q->where('rider_id',request('rider_id'));
        });

        $riderequest->when($is_admin && request('driver_id'), function ($query) {
            return $query->whereHas('driver',function ($q) {
                $q->where('driver_id',request('driver_id'));
            });
        });
        $order = 'desc';
        $riderequest->when(request('status'), function ($query) {
            if( request('status') == 'upcoming' ) {
                return $query->where('datetime', '>=', Carbon::now()->format('Y-m-d H:i:s'));
            } else if( request('status') == 'canceled' ) {
                return $query->whereIn('status',['canceled']);
            } else {
                return $query->where('status', request('status'));
            }
        });

        if( request('from_date') != null && request('to_date') != null ){
            $riderequest = $riderequest->whereBetween('datetime',[ request('from_date'), request('to_date')]);
        }

        $per_page = config('constant.PER_PAGE_LIMIT');
        if( $request->has('per_page') && !empty($request->per_page)){
            if(is_numeric($request->per_page))
            {
                $per_page = $request->per_page;
            }
            if($request->per_page == -1 ){
                $per_page = $riderequest->count();
            }
        }
        if( request('status') == 'upcoming' ) {
            $order = 'asc';
        }
        $riderequest = $riderequest->orderBy('datetime',$order)->paginate($per_page);
        $items = RideRequestResource::collection($riderequest);

        $response = [
            'pagination' => json_pagination_response($items),
            'data' => $items,
        ];
        
        //return json_custom_response($response);
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        
        //$items = RideRequestResource::collection($riderequest);

        // // paginator from DB
        // $paginator = $riderequest;
        
        // // detect schedule
        // $isSchedule = $paginator->first()->is_schedule ?? 0;
        
        // $title = $isSchedule == 1 ? 'My Schedule Trips' : 'My Trips';
        // $emptyMessage = $isSchedule == 1 ? 'No Schedules Found' : 'No Trips Found';
        
        // // convert each item from resource → then add title + empty_message
        // $data = RideRequestResource::collection($paginator)->map(function($item) use ($title, $emptyMessage) {
        
        //     $itemArray = $item->toArray(request());
        
        //     return array_merge($itemArray, [
        //         'title' => $title,
        //         'empty_message' => $emptyMessage,
        //     ]);
        // });
        
        // // pagination must use paginator, not modified collection
        // $pagination = [
        //     'total_items'  => $paginator->total(),
        //     'per_page'     => $paginator->perPage(),
        //     'currentPage'  => $paginator->currentPage(),
        //     'totalPages'   => $paginator->lastPage(),
        // ];
        
        // $response = [
        //     'pagination' => $pagination,
        //     'data' => $data,
        // ];
        
        // return response()->json([
        //     'is_succeeded' => true,
        //     'response_data' => $response,
        //     'error_description_key' => null,
        //     'error_description' => null
        // ], 200);

    }

    /**
     * The open requests a driver can take.
     *
     * A request used to reach a driver only as a push, so a missed
     * notification was a missed ride with nothing to fall back on. This lists
     * what is still waiting for a driver in the caller's own service.
     *
     * The payload deliberately carries no rider name, phone or email: a driver
     * has no business with those before taking the ride. The detail endpoint
     * has them once the ride is theirs.
     */
    public function availableRides(Request $request)
    {
        $current_user = auth()->user();

        if ($current_user == null || $current_user->user_type !== 'driver') {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.driver_only'),
                ],
                'error_description_key' => 'driver_only',
                'error_description' => __('message.driver_only'),
            ], 403);
        }

        $per_page = config('constant.PER_PAGE_LIMIT');
        if ($request->has('per_page') && !empty($request->per_page) && is_numeric($request->per_page)) {
            $per_page = (int) $request->per_page;
        }

        $rides = RideRequest::query()
            // Waiting rides, plus scheduled ones close to their time, so a
            // scheduled ride is visible to drivers instead of being push-only.
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->whereIn('status', ['pending', 'new_ride_requested'])->where('is_schedule', 0);
                })->orWhere(function ($q2) {
                    $q2->where('status', 'schedule')
                       ->where('datetime', '<=', now()->addMinutes(15)->format('Y-m-d H:i:s'));
                });
            })
            ->whereNull('driver_id')
            ->where('service_id', $current_user->service_id)
            ->orderBy('created_at', 'desc')
            ->limit(200)
            ->get()
            ->reject(function ($ride) use ($current_user) {
                // A request this driver already declined is not offered again.
                return in_array((int) $current_user->id, (array) ($ride->cancelled_driver_ids ?? []), true);
            })
            ->values();

        $page = max(1, (int) $request->get('page', 1));

        $paginator = new \Illuminate\Pagination\LengthAwarePaginator(
            $rides->forPage($page, $per_page)->values(),
            $rides->count(),
            $per_page,
            $page
        );

        // The card needs the names, not the ids: the app has no service list to
        // resolve them against when it is showing open requests. Same values
        // the detail resource returns. Looked up once per distinct id rather
        // than once per row.
        $serviceNames = [];
        $subServiceNames = [];

        $data = collect($paginator->items())->map(function ($ride) use (&$serviceNames, &$subServiceNames) {
            $serviceId = (int) $ride->service_id;

            if (!array_key_exists($serviceId, $serviceNames)) {
                $serviceNames[$serviceId] = optional(\App\Models\Service::find($serviceId))->name;
            }

            $subServiceId = (int) $ride->sub_service_id;
            $subServiceName = null;

            if ($subServiceId > 0) {
                if (!array_key_exists($subServiceId, $subServiceNames)) {
                    $subServiceNames[$subServiceId] = optional(\App\Models\Service::find($subServiceId))->name;
                }
                $subServiceName = $subServiceNames[$subServiceId];
            }

            return [
                'id'             => $ride->id,
                'service_id'     => $ride->service_id,
                'service_name'   => $serviceNames[$serviceId],
                'sub_service_id' => $ride->sub_service_id,
                'sub_service_name' => $subServiceName,
                'datetime'       => $ride->datetime,
                'is_schedule'    => $ride->is_schedule,
                'status'         => $ride->status,
                'distance'       => $ride->distance,
                'distance_unit'  => $ride->distance_unit,
                'total_amount'   => $ride->total_amount,
                'seat_count'     => $ride->seat_count,
                'load_type_id'   => $ride->load_type_id,
                'payment_type'   => $ride->payment_type,
                'good_value'     => $ride->good_value,
                'helper_count'   => $ride->helper_count,
                'start_latitude' => $ride->start_latitude,
                'start_longitude'=> $ride->start_longitude,
                'start_address'  => $ride->start_address,
                'end_latitude'   => $ride->end_latitude,
                'end_longitude'  => $ride->end_longitude,
                'end_address'    => $ride->end_address,
                'created_at'     => $ride->created_at,
            ];
        });

        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'pagination' => json_pagination_response($paginator),
                'data' => $data,
            ],
            'error_description_key' => null,
            'error_description' => null,
        ], 200);
    }

    public function getDetail(Request $request)
    {
        $id = $request->id;
        $riderequest = RideRequest::where('id',$id)->first();
        
        if( $riderequest == null )
        {
            //return json_message_response( __('message.not_found_entry',['name' => __('message.riderequest') ]) );
            return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Not found entry'
                ],
            'error_description_key' => 'No ride request',
            'error_description' => 'Not found ride rquest data'
            ], 400);
        }
        // A ride is only visible to the rider who booked it and the driver it
        // was offered to or taken by.
        if (! $this->canAccessRide($riderequest)) {
            return $this->rideNotAuthorizedResponse();
        }

        $ride_detail = new RideRequestResource($riderequest);

        $ride_history = optional($riderequest)->rideRequestHistory;
        $rider_rating = optional($riderequest)->rideRequestRiderRating();
        $driver_rating = optional($riderequest)->rideRequestDriverRating();

        $current_user = auth()->user();
        if(count($current_user->unreadNotifications) > 0 ) {
            $current_user->unreadNotifications->where('data.id',$id)->markAsRead();
        }

        $complaint = null;
        if($current_user->hasRole('driver')) {
            $complaint = optional($riderequest)->rideRequestDriverComplaint();
        }

        if($current_user->hasRole('rider')) {
            $complaint = optional($riderequest)->rideRequestRiderComplaint();
        }
        
      
        // if ($ride_detail) {
        //     // Fetch the driver's name
        //     $driver_name = User::where('id', $ride_detail->driver_id)->value('first_name');
        //     $driver_name_l = User::where('id', $ride_detail->driver_id)->value('last_name');
        //     $truck_plate = DB::table('user_details')->where('user_id', $ride_detail->driver_id)->value('car_plate_number');
        //     $truck_color = DB::table('user_details')->where('user_id', $ride_detail->driver_id)->value('car_color');
        //     $truck_model = DB::table('user_details')->where('user_id', $ride_detail->driver_id)->value('car_model');
        //     $truck_year = DB::table('user_details')->where('user_id', $ride_detail->driver_id)->value('car_production_year');


            
        //     $rider_name = User::where('id', $ride_detail->rider_id)->value('first_name');
        //     $rider_name_l = User::where('id', $ride_detail->rider_id)->value('last_name');
            

        // } else {
        //     $driver_name = null;
        // }
        
        $ride_detail = new RideRequestResource($riderequest);

        // Fetch driver details along with vehicle information
        $driver = DB::table('user_details')
        ->join('users', 'user_details.user_id', '=', 'users.id')
        ->where('user_details.user_id', $ride_detail->driver_id)
        ->select('user_details.*', 'users.first_name', 'users.last_name') // Add more fields as needed
        ->first();
        $rider = User::find($ride_detail->rider_id);
        
        // Convert RideRequestResource to an array and merge additional details
        $ride_detail_array = $ride_detail->toArray(request()); 
        
        $ride_detail_array['rider_name'] = trim(($rider->first_name ?? '') . ' ' . ($rider->last_name ?? '')) ?: null;
        $ride_detail_array['driver_name'] = trim(($driver->first_name ?? '') . ' ' . ($driver->last_name ?? '')) ?: null;
        $ride_detail_array['driver_car_plate_number'] = $driver->car_plate_number ?? null;
        $ride_detail_array['driver_car_color'] = $driver->car_color ?? null;
        $ride_detail_array['driver_car_model'] = $driver->car_model ?? null;
        $ride_detail_array['driver_car_production_year'] = $driver->car_production_year ?? null;



        $response = [
            // 'driver_name' => trim($driver_name . ' ' . $driver_name_l),
            // 'truck_plate' => $truck_plate,
            // 'truck_color' => $truck_color,
            // 'truck_model' => $truck_model,
            // 'truck_year' => $truck_year,
            // 'rider_name' => trim($rider_name . ' ' . $rider_name_l),
            'data' => $ride_detail_array,
            'ride_history' => $ride_history,
            'rider_rating' => $rider_rating,
            'driver_rating' => $driver_rating,
            'complaint' => isset($complaint) ? new ComplaintResource($complaint) : null,
            'payment' => optional($ride_detail)->payment,
            // 'region' => optional($ride_detail)->service_data['region'] 
        ];

        //return json_custom_response($response);
        return response()->json([
            'is_succeeded' => true,
            'response_data' => $response,
            'error_description_key' => null,
            'error_description' => null
            ], 200);
    }

    public function completeRideRequest(Request $request)
    {
        $id = $request->id;
        $ride_request = RideRequest::where('id',$id)->first();
        // \Log::info('riderequest:'.json_encode($request->all()));
        if( $ride_request == null ) {
            //return json_message_response( __('message.not_found_entry',['name' => __('message.riderequest') ]) );
            return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Not found entry'
                ],
            'error_description_key' => 'No ride request',
            'error_description' => 'Not found ride rquest data'
            ], 400);
        }

        // Only the rider on the ride or the driver driving it may complete it.
        if (!$this->canAccessRide($ride_request)) {
            return $this->rideNotAuthorizedResponse();
        }

        // A ride has to have started before it can be completed. Without this a
        // driver could take a ride and close it straight away.
        if (!in_array($ride_request->status, ['started', 'in_progress', 'end_ride'], true)) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.ride_not_started'),
                ],
                'error_description_key' => 'RIDE_NOT_STARTED',
                'error_description' => __('message.ride_not_started'),
            ], 400);
        }

        if( $ride_request->status == 'completed' ) {
            
            //return json_message_response( __('message.ride.completed'));
             
            return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => 'Ride Completed'
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        }

        $ride_request->update([
            'end_latitude'  => $request->end_latitude,
            'end_longitude' => $request->end_longitude,
            'end_address'   => $request->end_address,
            'extra_charges' => $request->extra_charges,
            'extra_charges_amount'  => $request->extra_charges_amount
        ]);

        $distance_unit = $ride_request->distance_unit ?? 'km';
        $distance = $request->distance;

        // The app cannot measure the trip any more (its own legacy Distance
        // Matrix call is retired), so it posts zero here as well. Repricing a
        // finished ride from zero would drop it to base fare and leave the
        // ride disagreeing with the payment row, so keep the distance the
        // booking was priced from when the client sends none.
        if ($distance === null || (float) $distance <= 0) {
            $distance = $ride_request->distance;
        }

        if( $distance_unit == 'mile' ) {
            $distance = km_to_mile($distance);
        }
        $service = $ride_request->service;

        // The app writes 'started' when the driver begins the trip; the panel
        // writes 'in_progress'. Reading only one of them left the start time
        // null and every duration and waiting time at zero.
        $start_datetime = $ride_request->rideRequestHistory()->whereIn('history_type', ['in_progress', 'started'])->pluck('datetime')->first();
        
        $duration = calculateRideDuration($start_datetime);

        $arrived_datetime = $ride_request->riderequest_history_data('arrived');

        $waiting_time = calculateRideDuration($start_datetime, $arrived_datetime);

        $waiting_time = $waiting_time - ($service->waiting_time_limit ?? 0);
        $waiting_time = $waiting_time < 0 ? 0 : $waiting_time;

        
        $ride_request->update([
            'status' => 'completed',
            //'distance' => $distance,
            'duration' => $duration,
            'service_data' => $service,
        ]);

        $history_data = [
            'history_type'      => 'completed',
            'ride_request_id'   => $ride_request->id,
            'ride_request'      => $ride_request,
        ];

        $current_date = Carbon::today()->toDateTimeString();
        $coupon = Coupon::where('id', $ride_request->coupon_code)->where('start_date', '<=',$current_date)->where('end_date', '>=',$current_date)->first();
        $extra_charges_amount = $request->has('extra_charges_amount') ? request('extra_charges_amount') : 0;
        $ridefee = $this->calculateRideFares($service, $distance, $duration, $waiting_time, $extra_charges_amount, $coupon);

        $ridefee['waiting_time_limit'] = $service->waiting_time_limit;
        $ridefee['per_minute_drive'] = $service->per_minute_drive;
        $ridefee['per_minute_waiting'] = $service->per_minute_wait;

        // What the rider is actually charged. The app sends total_amount and
        // never sends subtotal, so reading subtotal here left the payment row
        // at zero for every app ride.
        $charged_amount = $ride_request->total_amount ?? $ride_request->subtotal ?? 0;

        // Fare drift check (log only): the stored and charged amount is left untouched.
        $this->logFareDrift(
            $service,
            $distance,
            $duration,
            $waiting_time,
            $extra_charges_amount,
            $coupon,
            $charged_amount,
            ['stage' => 'complete', 'ride_request_id' => $ride_request->id, 'rider_id' => $ride_request->rider_id]
        );
        if( $ride_request->is_ride_for_other == 1 ) {
            $ridefee['is_rider_rated'] = true;
        }
        $ride_request->update($ridefee);

        $payment_type = $ride_request->payment_type ?: 'cash';

        $payment_data = [
            'rider_id'          => $ride_request->rider_id,
            'ride_request_id'   => $ride_request->id,
            'payment_type'      => $payment_type,
            'datetime'          => date('Y-m-d H:i:s'),
            // Cash is settled in the car when the trip ends: the driver has
            // the money and there is nothing left for anyone to confirm. A
            // card ride stays pending until the gateway answers.
            'payment_status'    => $payment_type === 'cash' ? 'paid' : 'pending',
            'total_amount'      => $charged_amount,
        ];

        $payment = Payment::create($payment_data);

        if ($payment->payment_status === 'paid') {
            // The same accounting a confirmed card payment runs: the split
            // between platform, fleet and driver, and the driver's wallet for
            // money the platform collected. For cash the wallet is left alone,
            // because the driver already holds it.
            $this->walletTransaction($ride_request->id);
        }

        saveRideHistory($history_data);
        
        // The rider's "ride completed" push goes out from the queue.
        RideStatusChanged::dispatch($ride_request, 'completed');

        // update driver is_available
        $ride_request->driver->update(['is_available' => 1]);
        //return json_message_response( __('message.ride.completed'));
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => 'Ride Completed'
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
    }

    /**
     * Fare drift check. LOG ONLY: it never changes the stored amount nor what a rider is charged.
     * The server figure comes from the same formula as calculateRideFares().
     */
    public function logFareDrift($service, $distance, $duration, $waiting_time, $extra_charges_amount, $coupon, $client_amount, array $context = [])
    {
        if (!$service) {
            return;
        }

        try {
            $fare = $this->calculateRideFares($service, $distance, $duration, $waiting_time, $extra_charges_amount, $coupon);

            $server_total = $fare['base_fare']
                + $fare['per_distance_charge']
                + $fare['per_minute_drive_charge']
                + $fare['per_minute_waiting_charge']
                + $fare['extra_charges_amount'];

            \Log::channel('fares')->info('fare drift', [
                'time'            => now()->toDateTimeString(),
                'ride_request_id' => $context['ride_request_id'] ?? null,
                'rider_id'        => $context['rider_id'] ?? null,
                'service_id'      => $service->id,
                'stage'           => $context['stage'] ?? null,
                'distance_app'    => $distance,
                'client_amount'   => $client_amount === null ? null : (float) $client_amount,
                'server_total'    => round($server_total, 3),
                'drift'           => round((float) $client_amount - $server_total, 3),
            ]);
        } catch (\Throwable $e) {
            \Log::channel('fares')->warning('fare drift check failed: ' . $e->getMessage());
        }
    }

    public function calculateRideFares($service, $distance, $duration, $waiting_time, $extra_charges_amount, $coupon )
    {
        // distance price
        $per_minute_drive_charge = 0;

        $per_minute_drive_charge = $duration * $service->per_minute_drive;
        if( $distance > $service->minimum_distance ) {
            $distance = $distance - $service->minimum_distance;
        }
        $per_distance_charge = $distance * $service->per_distance;

        $per_minute_waiting_charge = $waiting_time * $service->per_minute_wait;
        
        $base_fare = $service->base_fare;
        $total_amount = $base_fare + $per_distance_charge + $per_minute_drive_charge + $per_minute_waiting_charge + $extra_charges_amount ;

        if( $service->commission_type == 'fixed' ) {
            $commission = $service->admin_commission + $service->fleet_commission;
            if( $total_amount <= $commission) {
                $total_amount += $commission;
            }
        }
        $subtotal = $total_amount;

        // Check for coupon data
        $discount_amount = 0;
        if ($coupon) {
            if ($coupon->minimum_amount < $total_amount) {
                
                if( $coupon->discount_type == 'percentage' ) {
                    $discount_amount = $total_amount * ($coupon->discount/100);
                } else {
                    $discount_amount = $coupon->discount;
                }

                if ($coupon->maximum_discount > 0 && $discount_amount > $coupon->maximum_discount) {
                    $discount_amount = $coupon->maximum_discount;
                }
                $subtotal = $total_amount - $discount_amount;
            }
        }

        return [
            'base_fare'                 => $base_fare,
            'minimum_fare'              => $service->minimum_fare,
            'base_distance'             => $service->minimum_distance,
            'per_distance'              => $service->per_distance,
            'per_distance_charge'       => $per_distance_charge,
            'per_minute_drive_charge'   => $per_minute_drive_charge,
            'waiting_time'              => $waiting_time,
            'per_minute_waiting_charge' => $per_minute_waiting_charge,
            // 'subtotal'                  => $subtotal,
            // 'total_amount'              => $total_amount,
            'extra_charges_amount'      => $extra_charges_amount,
            'coupon_discount'           => $discount_amount,
        ];
    }

    public function verifyCoupon(Request $request)
    {
        $coupon_code = $request->coupon_code;

        $coupon = Coupon::where('code', $coupon_code)->first();
        $status = isset($coupon_code) ? 400 : 200;
        
        if($coupon != null) {
            $status = Coupon::isValidCoupon($coupon);
        }
        
        $response = couponVerifyResponse($status);

        //return json_custom_response($response,$status);
        if($status === 200){
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'message' => 'Valid coupon'
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
            
        }else{
         return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => 'Invalid coupon'
                ],
            'error_description_key' => 'Not found coupon',
            'error_description' => 'Currently coupon is not valid'
            ], 400); 
        }
    }

    public function rideRating(Request $request)
    {
        $ride_request = RideRequest::where('id',request('ride_request_id'))->first();

        $message = __('message.not_found_entry', ['name' => __('message.riderequest')]);

        if($ride_request == '') {
            //return json_message_response( $message );
            return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => $message
                ],
            'error_description_key' => 'Not found request!',
            'error_description' => 'No such as ride request'
            ], 400);
        }
        $data = $request->all();

        // user_type is what every app account carries. The spatie roles are
        // only assigned on the panel paths, so asking for a 'rider' role meant
        // an app rider was never marked as having rated, and the app asked them
        // to rate the same ride forever.
        $rating_user_type = auth()->user()->user_type;
        $is_rider = $rating_user_type === 'rider';
        $is_driver = $rating_user_type === 'driver';

        // Only someone on this ride may rate it.
        $user_id = (int) auth()->id();
        $is_party = ((int) $ride_request->rider_id === $user_id)
            || (!empty($ride_request->driver_id) && (int) $ride_request->driver_id === $user_id);

        if (!$is_party) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => [
                    'message' => __('message.ride_not_authorized'),
                ],
                'error_description_key' => 'not_authorized',
                'error_description' => __('message.ride_not_authorized'),
            ], 403);
        }

        $data['rider_id'] = $is_driver ? $ride_request->rider_id : null;
        $data['driver_id'] = $is_rider ? $ride_request->driver_id : null;
        $msg="";
        $data['rating_by'] = $rating_user_type;

        // One rating per side per ride, found by the ride and the side and
        // never by an id from the request, so a caller cannot overwrite
        // somebody else's rating.
        unset($data['id']);

        $existing = RideRequestRating::where('ride_request_id', $ride_request->id)
            ->where('rating_by', $rating_user_type)
            ->first();

        if ($existing) {
            $existing->fill($data)->update();
        } else {
            RideRequestRating::create($data);
        }

        if($is_rider) {
            $ride_request->update(['is_rider_rated' => true]);
            $msg = __('message.rated_successfully', ['form' => __('message.rider')]);
        }
        if($is_driver) {
            $ride_request->update(['is_driver_rated' => true]);
            $msg = __('message.rated_successfully', ['form' => __('message.driver')]);
        }
        if($is_rider && $request->has('tips') && request('tips') !== null) {
            // A tip is the rider's to give, and only theirs. It used to be
            // stored only while the payment was still pending, so a tip left
            // after paying was dropped and the driver never saw it. Save it
            // whenever the rider sends one, and keep the payment row in step.
            $tips = (float) request('tips');
            if ($tips < 0) {
                $tips = 0;
            }
            $ride_request->update(['tips' => $tips]);
            $this->recordDriverTips($ride_request);
        }

        $notify_data = new \stdClass();
        $notify_data->success = true;
        $notify_data->success_type = 'rating';
        $notify_data->success_message = $msg;
        $notify_data->result = new RideRequestResource($ride_request);

        if( $is_driver ) {
            dispatch(new NotifyViaMqtt('ride_request_status_'.$ride_request->rider_id, json_encode($notify_data)));
        }

        if( $is_rider ) {
            dispatch(new NotifyViaMqtt('ride_request_status_'.$ride_request->driver_id, json_encode($notify_data)));
        }

        $message = __('message.save_form',[ 'form' => __('message.rating') ] );
        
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

    /**
     * Keep the payment row in step with a tip the rider gave.
     *
     * The driver's earnings add up driver_commission, and that figure was
     * written once, when the payment row was created. A tip left afterwards
     * never reached it, so the driver had earned money the books did not show.
     * The tip is recorded, not charged: the ride total, the admin cut and the
     * rider's own balance stay exactly as they were.
     */
    protected function recordDriverTips(RideRequest $ride_request)
    {
        $payment = $ride_request->payment;

        if ($payment == null) {
            // No payment row yet (a cash ride that has not been closed).
            // walletTransaction() reads the ride's tips when it writes one.
            return;
        }

        $tips = (float) ($ride_request->tips ?? 0);

        $payment->driver_tips = $tips;
        // Same shape the payment trait writes: the driver's fee, the tip, and
        // any extra charges.
        $payment->driver_commission = (float) $payment->driver_fee
            + $tips
            + (float) ($ride_request->extra_charges_amount ?? 0);
        $payment->save();
    }

    public function placeAutoComplete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'search_text' => 'required',
            'language' => 'required'
        ]);

        if ( $validator->fails() ) {
            $data = [
                'status' => 'false',
                'message' => $validator->errors()->first(),
                'all_message' =>  $validator->errors()
            ];

            return json_custom_response($data,400);
        }
        
        $google_map_api_key = env('GOOGLE_MAP_KEY');
        
        // Query parameters, not string concatenation: a search text with an
        // & or a ? in it used to rewrite the request that was sent.
        $response = Http::withHeaders([
            'Accept-Language' => request('language'),
        ])->get('https://maps.googleapis.com/maps/api/place/autocomplete/json', [
            'input' => request('search_text'),
            'key'   => $google_map_api_key,
        ]);

        return $response->json();
    }

    public function placeDetail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'placeid' => 'required',
        ]);

        if ( $validator->fails() ) {
            $data = [
                'status' => 'false',
                'message' => $validator->errors()->first(),
                'all_message' =>  $validator->errors()
            ];

            return json_custom_response($data,400);
        }
        
        $google_map_api_key = env('GOOGLE_MAP_KEY');
        $response = Http::get('https://maps.googleapis.com/maps/api/place/details/json?placeid='.$request->placeid.'&key='.$google_map_api_key);

        return $response->json();
    }
    
    public function loadType($id)
    {
        $load_types = DB::table('load_type')->where('service_id', $id)->get();
        
        // if (isset($load_types) && !empty($load_types)) {
        //     return response()->json([
        //     'is_succeeded' => false,
        //     'response_data' => [
        //         'message' => 'Not found load type for this service.'
        //         ],
        //     'error_description_key' => null,
        //     'error_description' => null
        //     ], 400);
        // }
        
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'load_types' => $load_types
                ],
            'error_description_key' => null,
            'error_description' => null
            ], 200);
        
    }
    
   public function getRide($id)
    {
        // Only the driver himself may list his rides (admins may look up any driver).
        $current_user = auth()->user();
        $is_admin = $current_user && method_exists($current_user, 'hasRole') && $current_user->hasRole('admin');

        if (!$is_admin && (int) $id !== (int) $current_user->id) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to list another driver\'s ride requests.',
            ], 403);
        }

        $rideRequests = DB::table('ride_requests')
            ->join('services as sub', 'ride_requests.sub_service_id', '=', 'sub.id')
            ->leftJoin('services as parent', 'sub.parent_id', '=', 'parent.id')
            ->where('ride_requests.driver_id', $id)
            ->select(
                'parent.name as service_name',
                'sub.name as subservice_name',
                'ride_requests.*'
            )
            ->orderByDesc('ride_requests.id')
            ->paginate(10);
    
        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'ride_requests' => $rideRequests->items(),
                'pagination' => [
                    'current_page' => $rideRequests->currentPage(),
                    'last_page' => $rideRequests->lastPage(),
                    'per_page' => $rideRequests->perPage(),
                    'total' => $rideRequests->total(),
                ],
            ],
            'error_description_key' => null,
            'error_description' => null,
        ], 200);
    }


      
    public function cancelRide($id)
    {
        $ride = RideRequest::where('id', $id)->first();

        if (!$ride) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'INVALID_STATUS',
                'error_description' => 'Ride not found',
            ], 400);
        }

        // Only the rider who booked the ride, or the driver on it, may cancel.
        $current_user = auth()->user();
        $is_rider = $current_user && (int) $ride->rider_id === (int) $current_user->id;
        $is_driver = $current_user && !empty($ride->driver_id) && (int) $ride->driver_id === (int) $current_user->id;

        if (!$is_rider && !$is_driver) {
            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => 'FORBIDDEN',
                'error_description' => 'You are not allowed to cancel this ride request.',
            ], 403);
        }

        $role = $is_rider ? 'rider' : 'driver';

        // The rider may cancel until the driver arrives, the driver until the
        // trip starts. After that the ride has to be completed.
        if (!$this->canCancelRide($ride, $role)) {
            // A distinct key per reason, so the app can say "the trip has
            // already started" instead of a generic state-changed line.
            if (in_array($ride->status, ['started', 'in_progress'], true)) {
                $key = 'ride_already_started';
                $error_key = 'RIDE_ALREADY_STARTED';
            } elseif ($ride->status === 'canceled') {
                $key = 'ride_already_canceled';
                $error_key = 'RIDE_ALREADY_CANCELED';
            } else {
                $key = 'ride_cannot_cancel_now';
                $error_key = 'INVALID_STATUS';
            }

            return response()->json([
                'is_succeeded' => false,
                'response_data' => null,
                'error_description_key' => $error_key,
                'error_description' => __('message.' . $key),
            ], 400);
        }

        $fee = $this->cancelRideRequest($ride, $role, request('reason'));

        // The other side hears about it from the listener, off the request.
        // Only the other side: the old code pushed to every driver of the
        // service.
        RideStatusChanged::dispatch($ride, 'canceled', [
            'cancel_by'      => $role,
            'notify_user_id' => $is_rider ? $ride->driver_id : $ride->rider_id,
        ]);

        return response()->json([
            'is_succeeded' => true,
            'response_data' => [
                'ride_request_id' => $ride->id,
                'cancel_by' => $role,
                'cancelation_charges' => $fee,
                'message' => 'Ride canceled successfully',
            ],
            'error_description_key' => null,
            'error_description' => null,
        ], 200);
    }

}
