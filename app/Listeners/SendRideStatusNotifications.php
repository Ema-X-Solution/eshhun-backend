<?php

namespace App\Listeners;

use App\Events\RideStatusChanged;
use App\Models\RideRequest;
use App\Services\FCMService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Every push a ride state change sends, in one place, on the queue.
 *
 * Before this, each controller sent its own pushes: some inline, which made a
 * rider or a driver wait on Google's FCM endpoint, some deferred to the end of
 * the response. Moving them here means one code path to read, one place to
 * change the wording, and nothing sent inside the request.
 */
class SendRideStatusNotifications implements ShouldQueue
{
    use InteractsWithQueue;

    /** A push that fails three times is logged and dropped, not retried forever. */
    public $tries = 3;

    /** Room for a few HTTP calls to FCM. */
    public $timeout = 60;

    public $backoff = 10;

    /** A ride deleted before the job ran is not a failure. */
    public $deleteWhenMissingModels = true;

    public function handle(RideStatusChanged $event)
    {
        // The event carries an id, not a model, so a ride deleted between the
        // change and this job is a quiet no-op instead of a failed job.
        $ride = RideRequest::find($event->rideId);

        if ($ride === null) {
            Log::info('ride notification skipped: ride no longer exists', [
                'ride_request_id' => $event->rideId,
                'change'          => $event->change,
            ]);

            return;
        }

        try {
            switch ($event->change) {
                case 'created':
                    $this->newRideRequest($ride);
                    break;
                case 'accepted':
                    $this->rideAccepted($ride);
                    break;
                case 'arrived':
                    $this->pushToUser(
                        $ride->rider_id,
                        'Truck Arrived',
                        'The truck has arrived at your location. Please proceed to load your items and confirm with the driver.',
                        $ride->id
                    );
                    break;
                case 'started':
                    $this->pushToUser(
                        $ride->rider_id,
                        'Ride Started',
                        'Your ride has started. You can track your driver live in the app.',
                        $ride->id
                    );
                    break;
                case 'completed':
                    $this->pushToUser(
                        $ride->rider_id,
                        'Ride Completed',
                        'Your ride is completed by driver',
                        $ride->id
                    );
                    break;
                case 'canceled':
                    $this->rideCanceled($event);
                    break;
                case 'no_drivers_available':
                    $this->pushToUser(
                        $ride->rider_id,
                        'No driver found',
                        __('message.ride.no_driver_found'),
                        $ride->id
                    );
                    break;
                case 'driver_offline':
                    // The driver who took this ride went offline before the
                    // trip started. The ride is back on the board; the rider
                    // needs to know why the driver vanished.
                    $this->pushToUser(
                        $ride->rider_id,
                        'Finding another driver',
                        'Your driver went offline. We are looking for another driver for your ride.',
                        $ride->id
                    );
                    break;
                default:
                    Log::info('ride notification: unknown change, nothing sent', [
                        'ride_request_id' => $ride->id,
                        'change'          => $event->change,
                    ]);
            }
        } catch (\Throwable $e) {
            // A notification must never take the ride down with it.
            Log::error('ride notification failed', [
                'ride_request_id' => $ride->id,
                'change'          => $event->change,
                'error'           => $e->getMessage(),
            ]);
        }
    }

    /**
     * A rider booked. Only the drivers who could actually take this ride are
     * told: the ones online and free, on this service, inside the same radius
     * the finder uses. Before this, every driver on the service got a push for
     * every ride, including drivers two cities away.
     */
    protected function newRideRequest($ride)
    {
        $latitude = (float) $ride->start_latitude;
        $longitude = (float) $ride->start_longitude;

        $unit_value = convertUnitvalue($ride->distance_unit);
        $radius = DB::table('settings')
            ->where('type', 'DISTANCE')
            ->where('key', 'DISTANCE_RADIUS')
            ->value('value');
        $radius = $radius ?: 50;

        $tokens = DB::table('users')
            ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
            ->where('users.user_type', 'driver')
            ->where('users.status', 'active')
            ->where('users.is_online', 1)
            ->where('users.is_available', 1)
            ->where('users.service_id', $ride->service_id)
            ->whereNotNull('user_fcm_tokens.token')
            ->when($latitude && $longitude, function ($query) use ($latitude, $longitude, $unit_value, $radius) {
                // The same haversine the finder ranks drivers by, so a push
                // never reaches a driver the finder would not offer it to.
                $query->whereNotNull('users.latitude')
                    ->whereNotNull('users.longitude')
                    ->whereRaw("( $unit_value * acos( cos( radians($latitude) ) * cos( radians( users.latitude ) ) * cos( radians( users.longitude ) - radians($longitude) ) + sin( radians($latitude) ) * sin( radians( users.latitude ) ) ) ) <= ?", [$radius]);
            })
            ->pluck('user_fcm_tokens.token')
            ->all();

        $body = 'A new ride request is available. Respond now to accept the ride.';

        $helperCount = (int) ($ride->helper_count ?? 0);
        if ($helperCount > 0) {
            $body .= ' Helpers needed: ' . $helperCount . '.';
        }

        $this->push($tokens, 'New Ride Request', $body, $ride->id);
    }

    /**
     * A driver took the ride: the rider hears it, and the other drivers on the
     * service are told it is gone so they stop looking at it.
     */
    protected function rideAccepted($ride)
    {
        $this->pushToUser(
            $ride->rider_id,
            'Ride Request Accepted',
            'Your ride request is accepted by driver',
            $ride->id
        );

        $otherDrivers = DB::table('users')
            ->join('user_fcm_tokens', 'users.id', '=', 'user_fcm_tokens.user_id')
            ->where('users.user_type', 'driver')
            ->where('users.id', '!=', $ride->driver_id)
            ->where('users.service_id', $ride->service_id)
            ->whereNotNull('user_fcm_tokens.token')
            ->pluck('user_fcm_tokens.token')
            ->all();

        $this->push($otherDrivers, 'Ride Request Taken', 'This ride request has already been accepted by another driver', $ride->id);
    }

    /**
     * One side cancelled: only the other side is told.
     */
    protected function rideCanceled(RideStatusChanged $event)
    {
        $ride = $event->ride;
        $cancelBy = $event->context['cancel_by'] ?? null;

        $notifyUserId = $event->context['notify_user_id'] ?? null;

        if (empty($notifyUserId)) {
            $notifyUserId = $cancelBy === 'driver' ? $ride->rider_id : $ride->driver_id;
        }

        if (empty($notifyUserId)) {
            return;
        }

        $message = $cancelBy === 'driver'
            ? __('message.ride.driver_canceled')
            : __('message.ride.rider_canceled');

        $this->pushToUser($notifyUserId, 'Ride canceled', $message, $ride->id);
    }

    protected function pushToUser($userId, $title, $body, $rideId)
    {
        if (empty($userId)) {
            return;
        }

        $tokens = DB::table('user_fcm_tokens')
            ->where('user_id', $userId)
            ->whereNotNull('token')
            ->pluck('token')
            ->toArray();

        $this->push($tokens, $title, $body, $rideId);
    }

    protected function push($tokens, $title, $body, $rideId)
    {
        if (empty($tokens)) {
            return;
        }

        FCMService::pushNotificationsToTokens(
            array_values($tokens),
            $title,
            $body,
            [
                'ride_request_id' => $rideId,
            ]
        );
    }
}
