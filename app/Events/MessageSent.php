<?php

namespace App\Events;

use App\Models\Message;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class MessageSent implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Message $message) {}

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('conversation.'.$this->message->conversation_id),
        ];
    }

    public function broadcastAs(): string
    {
        return 'message.sent';
    }

    public function broadcastWith(): array
    {
        return [
            'message' => [
                'id' => $this->message->id,
                'conversation_id' => $this->message->conversation_id,
                'sender_id' => $this->message->sender_id,
                'type' => $this->message->type,
                'ciphertext' => $this->message->ciphertext,
                'iv' => $this->message->iv,
                'media_url' => $this->message->media_path
                    ? route('messages.media', $this->message)
                    : null,
                'media_mime' => $this->message->media_mime,
                'file_name' => $this->message->file_name,
                'disappear_seconds' => $this->message->disappear_seconds,
                'expires_at' => $this->message->expires_at?->toIso8601String(),
                'is_view_once' => $this->message->is_view_once,
                'created_at' => $this->message->created_at->toIso8601String(),
                'sender' => [
                    'id' => $this->message->sender->id,
                    'vault_id' => $this->message->sender->vault_id,
                    'display_name' => $this->message->sender->display_name ?? $this->message->sender->name,
                ],
            ],
        ];
    }
}
