<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

abstract class BookingEvent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(public int $bookingId, public int $userId) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('admin'),
            new PrivateChannel('user.'.$this->userId),
        ];
    }

    /**
     * @return array{booking_id: int}
     */
    public function broadcastWith(): array
    {
        return ['booking_id' => $this->bookingId];
    }

    abstract public function broadcastAs(): string;
}
