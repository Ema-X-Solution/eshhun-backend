<?php

namespace App\Events;

use App\Models\RideRequest;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

/**
 * A ride moved: created, accepted, arrived, started, completed or canceled.
 *
 * Fired where the ride's state actually changes. The queued listener owns the
 * notifications, so the request that changed the ride never waits for a push
 * provider, and a slow provider can no longer hold up a rider or a driver.
 */
class RideStatusChanged
{
    use Dispatchable, SerializesModels;

    /** @var RideRequest */
    public $ride;

    /** @var string created|accepted|arrived|started|completed|canceled */
    public $change;

    /** @var array Extra facts the listener cannot read back from the ride. */
    public $context;

    public function __construct(RideRequest $ride, string $change, array $context = [])
    {
        $this->ride = $ride;
        $this->change = $change;
        $this->context = $context;
    }
}
