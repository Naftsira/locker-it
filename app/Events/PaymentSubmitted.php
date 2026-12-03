<?php

namespace App\Events;

class PaymentSubmitted extends BookingEvent
{
    public function broadcastAs(): string
    {
        return 'payment.submitted';
    }
}
