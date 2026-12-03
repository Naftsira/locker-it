<?php

namespace App\Events;

class PaymentVerified extends BookingEvent
{
    public function broadcastAs(): string
    {
        return 'payment.verified';
    }
}
