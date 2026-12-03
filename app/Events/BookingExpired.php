<?php

namespace App\Events;

class BookingExpired extends BookingEvent
{
    public function broadcastAs(): string
    {
        return 'booking.expired';
    }
}
