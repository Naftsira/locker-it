<?php

namespace App\Events;

class BookingCompleted extends BookingEvent
{
    public function broadcastAs(): string
    {
        return 'booking.completed';
    }
}
