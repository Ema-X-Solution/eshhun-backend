<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\RideStatusChanged;
use App\Models\RideRequest;
use App\Models\User;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Notifications\CommonNotification;
use App\Jobs\NotifyViaMqtt;
use App\Http\Resources\RideRequestResource;

/**
 * Offer each waiting ride to the nearest free driver, and close the ones nobody
 * takes.
 *
 * Runs on the same one-minute cron as the queue worker. A ride is offered once
 * per pass, ride_attempt counts the passes, and when the search window runs out
 * the ride is closed with a real status so the rider is told and can order
 * again, instead of hanging in pending forever.
 */
class FindDriverForRegularRide extends Command
{
    protected $signature = 'find_driver:for_regular_ride';

    protected $description = 'Find Drivers for Regular Ride';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {
        $now = Carbon::now();

        // How long a rider waits before the ride is closed as no driver found.
        $timeoutMinutes = (int) (SettingData('ride', 'max_time_for_find_drivers_for_regular_ride_in_minute') ?: 10);

        // Scheduled rides are offered ahead of their time, so they are picked up
        // from the moment they are within the lead window rather than from
        // their created_at.
        $scheduleLeadMinutes = 15;

        // A driver who took a ride and then went offline is not coming. Left
        // alone, the rider waits on a phone that has stopped answering: the
        // ride stays 'accepted' forever and no other driver is ever offered
        // it. Put it back on the board instead.
        $this->releaseOfflineDrivers($now);

        $regular = RideRequest::where('is_schedule', 0)
            ->whereIn('status', ['pending', 'new_ride_requested'])
            ->where('created_at', '<=', $now->format('Y-m-d H:i:s'))
            ->get();

        $scheduled = RideRequest::where('is_schedule', 1)
            ->where('status', 'schedule')
            ->where('datetime', '<=', $now->copy()->addMinutes($scheduleLeadMinutes)->format('Y-m-d H:i:s'))
            ->get();

        $rides = $regular->concat($scheduled);

        if ($rides->isEmpty()) {
            $this->info('regular-ride-not-found');
            return 0;
        }

        foreach ($rides as $ride_request) {
            // One pass, one attempt, whichever way this pass ends.
            $ride_request->ride_attempt = (int) $ride_request->ride_attempt + 1;

            // A ride nobody took within the window is closed, not left open.
            // Scheduled rides are not on that clock: theirs starts when the
            // schedule cron turns them into a normal ride.
            if ((int) $ride_request->is_schedule === 0) {
                $ageMinutes = Carbon::parse($ride_request->created_at)->diffInMinutes($now);

                if ($ageMinutes >= $timeoutMinutes) {
                    $ride_request->status = 'no_drivers_available';
                    $ride_request->riderequest_in_driver_id = null;
                    $ride_request->riderequest_in_datetime = null;
                    $ride_request->reason = 'no_driver_found';
                    $ride_request->save();

                    saveRideHistory([
                        'history_type'    => 'no_drivers_available',
                        'ride_request_id' => $ride_request->id,
                        'ride_request'    => $ride_request,
                    ]);

                    // Tell the rider, from the queue.
                    RideStatusChanged::dispatch($ride_request, 'no_drivers_available');

                    $this->info('no-driver-found-timeout ride ' . $ride_request->id);
                    continue;
                }
            }

            $unit = $ride_request->distance_unit;
            $unit_value = convertUnitvalue($unit);
            $radius = Setting::where('type', 'DISTANCE')->where('key', 'DISTANCE_RADIUS')->pluck('value')->first() ?? 50;

            $latitude = $ride_request->start_latitude;
            $longitude = $ride_request->start_longitude;

            $cancelled_driver_ids = $ride_request->cancelled_driver_ids ?? [];

            // A rider can be online and available too; only a driver may be
            // handed a ride.
            $driver = User::selectRaw("id, user_type, player_id, latitude, longitude, ( $unit_value * acos( cos( radians($latitude) ) * cos( radians( latitude ) ) * cos( radians( longitude ) - radians($longitude) ) + sin( radians($latitude) ) * sin( radians( latitude ) ) ) ) AS distance")
                ->where('user_type', 'driver')
                ->where('status', 'active')->where('is_online', 1)->where('is_available', 1)
                ->where('service_id', $ride_request->service_id)
                ->whereNotIn('id', $cancelled_driver_ids)
                ->having('distance', '<=', $radius)
                ->orderBy('distance', 'asc')
                ->first();

            if ($driver != null) {
                $ride_request->riderequest_in_driver_id = $driver->id;
                $ride_request->riderequest_in_datetime = Carbon::now()->format('Y-m-d H:i:s');
                $ride_request->save();

                $notification_data = [
                    'id'        => $ride_request->id,
                    'type'      => 'new_ride_requested',
                    'subject'   => __('message.new_ride_requested'),
                    'message'   => __('message.ride.new_ride_requested'),
                ];

                $driver->notify(new CommonNotification($notification_data['type'], $notification_data));

                $notify_data = new \stdClass();
                $notify_data->success = true;
                $notify_data->success_type = $ride_request->status;
                $notify_data->success_message = __('message.ride.new_ride_requested');
                $notify_data->result = new RideRequestResource($ride_request);

                dispatch(new NotifyViaMqtt('new_ride_request_' . $driver->id, json_encode($notify_data), $driver->id));

                $this->info('driver-offered ride ' . $ride_request->id . ' to ' . $driver->id);
            } else {
                $ride_request->save();
                $this->info('no-driver-found');
            }
        }

        return 0;
    }

    /**
     * Free the rides whose driver has gone offline before the trip started.
     *
     * Only 'accepted' is swept. Once the trip has started the rider is in the
     * truck, and that is a different problem from a driver who never arrived.
     */
    protected function releaseOfflineDrivers(Carbon $now)
    {
        $accepted = RideRequest::where('status', 'accepted')
            ->where('is_schedule', 0)
            ->whereNotNull('driver_id')
            ->get();

        foreach ($accepted as $ride_request) {
            $driver = User::find($ride_request->driver_id);

            $driver_is_gone = $driver == null
                || (int) $driver->is_online !== 1
                || $driver->status !== 'active';

            if (!$driver_is_gone) {
                continue;
            }

            $released_driver_id = $ride_request->driver_id;

            // The driver who dropped the ride is not offered it again.
            $cancelled_driver_ids = $ride_request->cancelled_driver_ids ?? [];
            if (!is_array($cancelled_driver_ids)) {
                $cancelled_driver_ids = [];
            }
            if (!in_array($released_driver_id, $cancelled_driver_ids)) {
                $cancelled_driver_ids[] = $released_driver_id;
            }

            $ride_request->status = 'pending';
            $ride_request->driver_id = null;
            $ride_request->riderequest_in_driver_id = null;
            $ride_request->riderequest_in_datetime = null;
            $ride_request->cancelled_driver_ids = $cancelled_driver_ids;
            // A fresh search window: the rider should not lose the minutes to
            // a driver who dropped them.
            $ride_request->created_at = $now->format('Y-m-d H:i:s');
            $ride_request->save();

            saveRideHistory([
                'history_type'    => 'driver_offline_released',
                'ride_request_id' => $ride_request->id,
                'ride_request'    => $ride_request,
            ]);

            // Tell the rider, from the queue.
            RideStatusChanged::dispatch($ride_request, 'driver_offline');

            $this->info('driver-offline-released ride ' . $ride_request->id . ' from ' . $released_driver_id);
        }
    }
}
