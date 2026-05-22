<?php

namespace App\Broadcasting;

use MessagePack\MessagePack;

trait BroadcastsWithMessagePack
{
    public function broadcastWith(): array
    {
        $payload = method_exists($this, 'broadcastPayload')
            ? $this->broadcastPayload()
            : [];

        return ['_mp' => base64_encode(MessagePack::pack($payload))];
    }
}
