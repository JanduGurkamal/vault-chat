<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ConversationController extends Controller
{
    public function __construct(private ConversationService $conversations) {}

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $conversations = $user->conversations()
            ->with(['users' => fn ($q) => $q->where('users.id', '!=', $user->id)])
            ->orderByDesc('last_message_at')
            ->get()
            ->map(function (Conversation $conversation) use ($user) {
                $other = $conversation->otherUser($user);

                return [
                    'id' => $conversation->id,
                    'last_message_at' => $conversation->last_message_at?->toIso8601String(),
                    'other_user' => $other ? [
                        'id' => $other->id,
                        'vault_id' => $other->vault_id,
                        'display_name' => $other->display_name ?? $other->name,
                        'avatar_url' => $other->avatar_url,
                    ] : null,
                ];
            });

        return response()->json(['conversations' => $conversations]);
    }

    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $other = $conversation->otherUser($request->user());

        return response()->json([
            'conversation' => [
                'id' => $conversation->id,
                'other_user' => $other ? [
                    'id' => $other->id,
                    'vault_id' => $other->vault_id,
                    'display_name' => $other->display_name ?? $other->name,
                    'avatar_url' => $other->avatar_url,
                    'bio' => $other->bio,
                ] : null,
            ],
        ]);
    }

    public function start(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vault_id' => 'required|string|exists:users,vault_id',
        ]);

        $recipient = User::where('vault_id', $validated['vault_id'])->firstOrFail();
        $sender = $request->user();

        if ($sender->id === $recipient->id) {
            return response()->json(['error' => 'Cannot message yourself.'], 422);
        }

        if ($this->conversations->needsMessageRequest($sender, $recipient)) {
            return response()->json([
                'requires_request' => true,
                'user' => [
                    'id' => $recipient->id,
                    'vault_id' => $recipient->vault_id,
                    'display_name' => $recipient->display_name ?? $recipient->name,
                    'avatar_url' => $recipient->avatar_url,
                ],
            ]);
        }

        if (! $this->conversations->canMessage($sender, $recipient)) {
            return response()->json(['error' => 'Message request pending.'], 403);
        }

        $conversation = $this->conversations->findOrCreateDirect($sender, $recipient);

        return response()->json([
            'conversation_id' => $conversation->id,
            'redirect' => route('chat.show', $conversation),
        ]);
    }
}
