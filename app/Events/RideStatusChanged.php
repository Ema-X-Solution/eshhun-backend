<?php

namespace App\Events;

use App\Models\RideRequest;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * A ride moved: created, accepted, arrived, started, completed or canceled.
 *
 * Fired where the ride's state actually changes. The queued listener owns the
 * notifications, so the request that changed the ride never waits for a push
 * provider, and a slow provider can no longer hold up a rider or a driver.
 *
 * The event carries the ride's id rather than the model. A queued job that
 * serialises a model is re-read when the worker picks it up, and a ride deleted
 * in between made the whole job fail with ModelNotFoundException and land in
 * failed_jobs. The listener looks the ride up itself and says nothing if it is
 * gone.
 */
class RideStatusChanged
{
    use Dispatchable;

    /** @var int|null */
    public $rideId;

    /** @var string created|accepted|arrived|started|completed|canceled */
    public $change;

    /** @var array Extra facts the listener cannot read back from the ride. */
    public $context;

    public function __construct(RideRequest $ride, string $change, array $context = [])
    {
        $this->rideId = $ride->id;
        $this->change = $change;
        $this->context = $context;
    }
}
