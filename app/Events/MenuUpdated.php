<?php

namespace App\Events;

use App\Broadcasting\BroadcastsWithMessagePack;
use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MenuUpdated implements ShouldBroadcast
{
    use BroadcastsWithMessagePack;

    public function __construct(
        public string $action, // created, updated, deleted, reorder
        public array $item,
    ) {}

    public function broadcastOn(): array
    {
        return [new Channel('menu')];
    }

    public function broadcastAs(): string
    {
        return 'menu.updated';
    }

    public function broadcastPayload(): array
    {
        return [
            'a' => $this->action,
            'd' => $this->item,
        ];
    }
}
