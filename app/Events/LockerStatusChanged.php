<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class LockerStatusChanged implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $locationId, public int $lockerId) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('location.'.$this->locationId),
            new PrivateChannel('admin'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'locker.status';
    }

    /**
     * @return array{locker_id: int}
     */
    public function broadcastWith(): array
    {
        return ['locker_id' => $this->lockerId];
    }
}
