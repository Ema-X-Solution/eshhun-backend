<?php

namespace App\Traits;

use Illuminate\Http\Request;
use App\Models\RideRequest;
use App\Models\User;
use App\Models\Setting;
use App\Notifications\CommonNotification;
use App\Jobs\NotifyViaMqtt;
use App\Http\Resources\RideRequestResource;
use Carbon\Carbon;

trait RideRequestTrait {

    /**
     * Whether the signed-in account may see or change this ride.
     *
     * A ride belongs to the rider who booked it and to the driver it was
     * offered to or taken by. Admins keep their panel access. Everything else
     * is a stranger, whatever id it asks for.
     */
    public function canAccessRide($ride_request, $user = null)
    {
        $user = $user ?? auth()->user();

        if ($ride_request == null || $user == null) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('admin')) {
            return true;
        }

        if ((int) $ride_request->rider_id === (int) $user->id) {
            return true;
        }

        foreach (['driver_id', 'riderequest_in_driver_id'] as $column) {
            if ($ride_request->{$column} != null && (int) $ride_request->{$column} === (int) $user->id) {
                return true;
            }
        }

        return false;
    }

    /**
     * Whether this account may cancel this ride right now.
     *
     * The rider may cancel until the driver arrives. The driver may cancel
     * until the trip starts. Once the trip is under way neither may, because
     * the ride has to be finished and paid for.
     */
    public function canCancelRide($ride_request, $role)
    {
        if ($ride_request == null) {
            return false;
        }

        if (in_array($ride_request->status, ['started', 'in_progress', 'completed', 'canceled'], true)) {
            return false;
        }

        if ($role === 'rider') {
            return in_array($ride_request->status, ['pending', 'new_ride_requested', 'schedule', 'accepted'], true);
        }

        return in_array($ride_request->status, ['pending', 'new_ride_requested', 'schedule', 'accepted', 'arrived'], true);
    }

    /**
     * Cancel a ride, from whichever path asked for it.
     *
     * Both the cancel endpoint and a status update from the app end up here, so
     * who cancelled, what it costs and the driver being freed are decided in one
     * place instead of only on the path somebody remembered.
     */
    public function cancelRideRequest($ride_request, $cancel_by = 'rider', $reason = null)
    {
        $was_accepted = in_array($ride_request->status, ['accepted', 'arrived'], true);

        // The service's own cancellation fee, and only once a driver had
        // accepted: cancelling before anyone was on their way costs nothing.
        $fee = 0;
        if ($was_accepted && $ride_request->service) {
            $fee = (float) ($ride_request->service->cancellation_fee ?? 0);
        }

        $ride_request->status = 'canceled';
        $ride_request->cancel_by = $cancel_by;
        $ride_request->cancelation_charges = $fee;
        if ($reason != null) {
            $ride_request->reason = $reason;
        }
        $ride_request->save();

        // The driver is free for the next ride. Nothing used to give them
        // back after a cancel, so a cancelled ride could leave a driver stuck
        // unavailable.
        if (!empty($ride_request->driver_id)) {
            User::where('id', $ride_request->driver_id)->update(['is_available' => 1]);
        }

        saveRideHistory([
            'history_type'    => 'canceled',
            'ride_request_id' => $ride_request->id,
            'ride_request'    => $ride_request,
        ]);

        return $fee;
    }

    /**
     * The answer a stranger gets for someone else's ride. Same envelope as the
     * rest of the API so the app shows the message instead of crashing.
     */
    public function rideNotAuthorizedResponse()
    {
        return response()->json([
            'is_succeeded' => false,
            'response_data' => [
                'message' => __('message.ride_not_authorized'),
            ],
            'error_description_key' => 'not_authorized',
            'error_description' => __('message.ride_not_authorized'),
        ], 403);
    }

    public function acceptDeclinedRideRequest($ride_request,$request_data = null)
    {
        $unit = $ride_request->distance_unit ?? 'km';
        $unit_value = convertUnitvalue($unit);
        $radius = Setting::where('type','DISTANCE')->where('key','DISTANCE_RADIUS')->pluck('value')->first() ?? 50;
                    
        $latitude = $ride_request->start_latitude;
        $longitude = $ride_request->start_longitude;

        $unit_value = convertUnitvalue($unit);
        $cancelled_driver_ids = [];
        $cancelled_driver_ids = $ride_request->cancelled_driver_ids;
        if( request()->has('is_accept') && request('is_accept') == 0 ) {
            array_push($cancelled_driver_ids, auth()->user()->id);
        }
        $minumum_amount_get_ride = SettingData('wallet', 'min_amount_to_get_ride') ?? null;
        $nearby_driver = User::selectRaw("id, user_type, player_id, latitude, longitude, ( $unit_value * acos( cos( radians($latitude) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians($longitude) ) + sin( radians($latitude) ) * sin( radians( latitude ) ) ) ) AS distance")
                        ->where('user_type', 'driver')->where('status', 'active')->where('is_online',1)->where('is_available',1)
                        ->where('service_id', $ride_request->service_id )
                        ->whereNotIn('id', $cancelled_driver_ids)
                        ->having('distance', '<=', $radius)
                        ->orderBy('distance','asc');
        if( $minumum_amount_get_ride != null ) {
            $nearby_driver = $nearby_driver->whereHas('userWallet', function($q) use($minumum_amount_get_ride) {
                $q->where('total_amount', '>=', $minumum_amount_get_ride);
            });
        }
        $nearby_driver = $nearby_driver->first();
        
        // \Log::info('nearby_driver-'.$nearby_driver);

        if( $nearby_driver != null )
        {
            $data['riderequest_in_driver_id'] = $nearby_driver->id;
            $data['riderequest_in_datetime'] = Carbon::now()->format('Y-m-d H:i:s');
            $notification_data = [
                'id' => $ride_request->id,
                'type' => 'new_ride_requested',
                'data' => [
                    'rider_id' => $ride_request->rider_id,
                    'rider_name' => optional($ride_request->rider)->display_name ?? '',
                ],
                'message' => __('message.new_ride_requested'),
                'subject' => __('message.ride.new_ride_requested'),
            ];
            $notify_data = new \stdClass();
            $notify_data->success = true;
            $notify_data->success_type = $ride_request->status;
            $notify_data->success_message = __('message.ride.new_ride_requested');
            $notify_data->result = new RideRequestResource($ride_request);
            
            $nearby_driver->notify(new CommonNotification($notification_data['type'], $notification_data));
            dispatch(new NotifyViaMqtt('new_ride_request_'.$nearby_driver->id, json_encode($notify_data), $nearby_driver->id));
        } else {
            $data['riderequest_in_driver_id'] = null;
            $data['riderequest_in_datetime'] = null;
        }
        
        $data['cancelled_driver_ids'] = $cancelled_driver_ids;
        // $data['cancelled_driver_ids'] = array_key_exists('cancelled_driver_ids',$request_data) ? $request_data['cancelled_driver_ids'] : null;
        $ride_request->fill($data)->update();
        return $ride_request;
    }
}