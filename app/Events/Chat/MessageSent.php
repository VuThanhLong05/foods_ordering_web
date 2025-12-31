<?php

namespace App\Events\Chat;

use App\Models\Message;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use SerializesModels;

    public Message $message;

    public function __construct(Message $message)
    {
        $this->message = $message->fresh();
        $this->message->load('conversation');
    }

    public function broadcastOn()
    {
        $channels = [];

        // Guest (authenticated or not) → public channel theo UUID
        if (!$this->message->conversation->user_id) {
            $channels[] = new Channel(
                'chat.uuid.' . $this->message->conversation->uuid
            );
        }

        // User đã auth → private channel theo user_id
        if ($this->message->conversation->user_id) {
            $channels[] = new PrivateChannel(
                'chat.user.' . $this->message->conversation->user_id
            );
        }

        // Admin luôn nghe
        $channels[] = new PrivateChannel('admin.chat');

        return $channels;
    }

    public function broadcastWith()
    {
        $conversation = $this->message->conversation;

        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'content' => $this->message->content,
                'image' => $this->message->image,
                'sender_type' => $this->message->sender_type,
                'created_at_formatted' => $this->message->created_at->format('H:i d/m'),
            ],
            'conversation' => [
                'id' => $conversation->id,
                'name' => $conversation->user
                    ? $conversation->user->name
                    : 'Khách vãng lai',
            ]
        ];
    }

    public function broadcastAs()
    {
        return 'message.sent';
    }
}
