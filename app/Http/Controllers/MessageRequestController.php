<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\MessageRequest;
use App\Models\User;
use App\Services\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MessageRequestController extends Controller
{
    public function __construct(private ConversationService $conversations) {}

    public function index(Request $request): JsonResponse
    {
        $requests = MessageRequest::query()
            ->with(['fromUser:id,vault_id,display_name,name,avatar_path,bio', 'fromUser.publicKey'])
            ->where('to_user_id', $request->user()->id)
            ->where('status', 'pending')
            ->latest()
            ->get()
            ->map(fn (MessageRequest $r) => [
                'id' => $r->id,
                'ciphertext' => $r->ciphertext,
                'iv' => $r->iv,
                'created_at' => $r->created_at->toIso8601String(),
                'from_user' => [
                    'id' => $r->fromUser->id,
                    'vault_id' => $r->fromUser->vault_id,
                    'display_name' => $r->fromUser->display_name ?? $r->fromUser->name,
                    'avatar_url' => $r->fromUser->avatar_url,
                    'bio' => $r->fromUser->bio,
                    'public_key' => $r->fromUser->publicKey?->public_key,
                ],
            ]);

        return response()->json(['requests' => $requests]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vault_id' => 'required|string|exists:users,vault_id',
            'ciphertext' => 'required|string',
            'iv' => 'required|string|max:64',
        ]);

        $recipient = User::where('vault_id', $validated['vault_id'])->firstOrFail();
        $sender = $request->user();

        if ($sender->id === $recipient->id) {
            return response()->json(['error' => 'Invalid recipient.'], 422);
        }

        if (! $this->conversations->needsMessageRequest($sender, $recipient)) {
            $conversation = $this->conversations->findOrCreateDirect($sender, $recipient);

            return response()->json([
                'conversation_id' => $conversation->id,
                'redirect' => route('chat.show', $conversation),
            ]);
        }

        $messageRequest = MessageRequest::updateOrCreate(
            ['from_user_id' => $sender->id, 'to_user_id' => $recipient->id],
            [
                'ciphertext' => $validated['ciphertext'],
                'iv' => $validated['iv'],
                'status' => 'pending',
            ]
        );

        return response()->json([
            'request' => ['id' => $messageRequest->id, 'status' => 'pending'],
        ], 201);
    }

    public function accept(Request $request, MessageRequest $messageRequest): JsonResponse
    {
        if ($messageRequest->to_user_id !== $request->user()->id) {
            abort(403);
        }

        $messageRequest->load('fromUser');

        $conversation = $this->conversations->findOrCreateDirect(
            $messageRequest->fromUser,
            $messageRequest->toUser
        );

        $message = $conversation->messages()->create([
            'sender_id' => $messageRequest->from_user_id,
            'type' => 'text',
            'ciphertext' => $messageRequest->ciphertext,
            'iv' => $messageRequest->iv,
        ]);

        $conversation->update(['last_message_at' => now()]);
        $message->load('sender:id,vault_id,display_name,name');

        broadcast(new MessageSent($message))->toOthers();

        $messageRequest->update([
            'status' => 'accepted',
            'conversation_id' => $conversation->id,
        ]);

        return response()->json([
            'conversation_id' => $conversation->id,
            'redirect' => route('chat.show', $conversation),
        ]);
    }

    public function decline(Request $request, MessageRequest $messageRequest): JsonResponse
    {
        if ($messageRequest->to_user_id !== $request->user()->id) {
            abort(403);
        }

        $messageRequest->update(['status' => 'declined']);

        return response()->json(['status' => 'declined']);
    }
}
