<?php

namespace App\Events;

use App\Models\SmsMessage;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class SmsSent
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public SmsMessage $message;

    /**
     * Create a new event instance.
     */
    public function __construct(SmsMessage $message)
    {
        $this->message = $message;
    }
}
