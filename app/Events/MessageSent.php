<?php

namespace App\Events;

use App\Models\ChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public ChatMessage $message)
    {
        $this->message->loadMissing('sender', 'conversation.participants');
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [new PrivateChannel('conversation.'.$this->message->conversation_id)];

        $recipients = $this->message->conversation->participants
            ->where('id', '!==', $this->message->sender_id);

        foreach ($recipients as $recipient) {
            $channels[] = new PrivateChannel('App.Models.User.'.$recipient->id);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'MessageSent';
    }

    /**
     * @return array<string, mixed>
     */
    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'body' => $this->message->body,
                'sender_id' => $this->message->sender_id,
                'sender_name' => $this->message->sender?->name,
                'created_at' => $this->message->created_at->toIso8601String(),
                'created_at_human' => $this->message->created_at->diffForHumans(),
            ],
        ];
    }
}
