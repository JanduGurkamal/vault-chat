<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\MessageRequest;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ConversationService
{
    public function findOrCreateDirect(User $a, User $b): Conversation
    {
        $existing = Conversation::query()
            ->where('type', 'direct')
            ->whereHas('users', fn ($q) => $q->where('users.id', $a->id))
            ->whereHas('users', fn ($q) => $q->where('users.id', $b->id))
            ->first();

        if ($existing) {
            return $existing;
        }

        return DB::transaction(function () use ($a, $b) {
            $conversation = Conversation::create(['type' => 'direct']);
            $conversation->users()->attach([$a->id, $b->id]);

            return $conversation;
        });
    }

    public function canMessage(User $sender, User $recipient): bool
    {
        if ($sender->id === $recipient->id) {
            return false;
        }

        if ($sender->isFriendWith($recipient)) {
            return true;
        }

        if ($sender->hasOpenConversationWith($recipient)) {
            return true;
        }

        return MessageRequest::query()
            ->where('from_user_id', $sender->id)
            ->where('to_user_id', $recipient->id)
            ->where('status', 'accepted')
            ->exists();
    }

    public function needsMessageRequest(User $sender, User $recipient): bool
    {
        if ($sender->isFriendWith($recipient)) {
            return false;
        }

        if ($sender->hasOpenConversationWith($recipient)) {
            return false;
        }

        return ! MessageRequest::query()
            ->where(function ($q) use ($sender, $recipient) {
                $q->where('from_user_id', $sender->id)->where('to_user_id', $recipient->id);
            })
            ->whereIn('status', ['pending', 'accepted'])
            ->exists();
    }
}
