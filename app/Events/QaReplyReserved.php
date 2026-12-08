<?php

declare(strict_types=1);

namespace App\Events;

use App\Models\QaReply;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class QaReplyReserved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(
        public readonly QaReply $reply
    ) {}

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): PrivateChannel
    {
        return new PrivateChannel('qa-thread.index');
    }

    public function broadcastAs(): string
    {
        return 'ReplyReserved';
    }
}
