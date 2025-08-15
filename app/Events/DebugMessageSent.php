<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Queue\SerializesModels;

class DebugMessageSent implements ShouldBroadcast
{
    use InteractsWithSockets, SerializesModels;

    public string $message;
    public $connection = 'sync';

    public function __construct($message)
    {
        $this->message = $message;
    }

    public function broadcastOn(): Channel
    {
        return new Channel('debug-message'); // channel publik
    }

    public function broadcastAs(): string
    {
        return 'debug-message-event';
    }
}
