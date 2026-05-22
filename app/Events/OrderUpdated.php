<?php

namespace App\Events;

use App\Broadcasting\BroadcastsWithMessagePack;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class OrderUpdated implements ShouldBroadcast
{
    use BroadcastsWithMessagePack;

    public function __construct(
        public array $order,
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('orders')];
    }

    public function broadcastAs(): string
    {
        return 'order.updated';
    }

    public function broadcastPayload(): array
    {
        return $this->order;
    }
}
