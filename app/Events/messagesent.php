<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class messageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $receiver_id;
    public $content;

    public function __construct($receiver_id, $content)
    {
        $this->receiver_id = $receiver_id;
        $this->content = $content;
    }

    public function broadcastOn()
    {
        return new PrivateChannel('akar.' . $this->receiver_id);
    }

    public function broadcastWith()
    {
        return [
            'content' => $this->content,
            'receiver_id' => $this->receiver_id,
        ];
    }
}

