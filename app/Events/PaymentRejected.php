<?php

namespace App\Events;

class PaymentRejected extends BookingEvent
{
    public function broadcastAs(): string
    {
        return 'payment.rejected';
    }
}
