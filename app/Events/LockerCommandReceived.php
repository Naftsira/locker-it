<?php

namespace App\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;

class LockerCommandReceived implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public int $lockerId,
        public int $userId,
        public string $command,
        public string $door,
    ) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('locker.' . $this->lockerId),
            new PrivateChannel('user.' . $this->userId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'locker.command';
    }

    public function broadcastWith(): array
    {
        return [
            'locker_id' => $this->lockerId,
            'command' => $this->command,
            'door' => $this->door,
        ];
    }
}
