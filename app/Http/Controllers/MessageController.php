<?php

namespace App\Http\Controllers;

use App\Events\MessageSent;
use App\Models\Conversation;
use App\Models\Message;
use App\Services\ConversationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class MessageController extends Controller
{
    public function __construct(private ConversationService $conversations) {}

    public function index(Request $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('view', $conversation);

        $query = $conversation->messages()
            ->with('sender:id,vault_id,display_name,name,avatar_path')
            ->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>', now());
            });

        if ($request->filled('after')) {
            $query->where('id', '>', (int) $request->input('after'));
        }

        $messages = $query
            ->orderBy('created_at')
            ->limit($request->filled('after') ? 50 : 100)
            ->get()
            ->map(fn (Message $m) => $this->formatMessage($m));

        $conversation->users()->updateExistingPivot($request->user()->id, [
            'last_read_at' => now(),
        ]);

        return response()->json(['messages' => $messages]);
    }

    public function store(Request $request, Conversation $conversation): JsonResponse
    {
        Gate::authorize('send', $conversation);

        $validated = $request->validate([
            'ciphertext' => 'required|string',
            'iv' => 'required|string|max:64',
            'type' => 'required|in:text,image,video,file',
            'disappear_seconds' => 'nullable|integer|min:5|max:604800',
            'is_view_once' => 'boolean',
            'file' => 'nullable|file|max:102400',
            'file_name' => 'nullable|string|max:255',
        ]);

        $mediaPath = null;
        $mediaMime = null;
        $mediaSize = null;
        $fileName = $validated['file_name'] ?? null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $mediaPath = $file->store('vault-media/'.auth()->id(), 'local');
            $mediaMime = $file->getMimeType();
            $mediaSize = $file->getSize();
            $fileName = $fileName ?? $file->getClientOriginalName();
        }

        $expiresAt = null;
        if (! empty($validated['disappear_seconds'])) {
            $expiresAt = now()->addSeconds((int) $validated['disappear_seconds']);
        }

        $message = $conversation->messages()->create([
            'sender_id' => $request->user()->id,
            'type' => $validated['type'],
            'ciphertext' => $validated['ciphertext'],
            'iv' => $validated['iv'],
            'media_path' => $mediaPath,
            'media_mime' => $mediaMime,
            'media_size' => $mediaSize,
            'file_name' => $fileName,
            'disappear_seconds' => $validated['disappear_seconds'] ?? null,
            'expires_at' => $expiresAt,
            'is_view_once' => $validated['is_view_once'] ?? false,
        ]);

        $conversation->update(['last_message_at' => now()]);
        $message->load('sender:id,vault_id,display_name,name');

        broadcast(new MessageSent($message))->toOthers();

        return response()->json([
            'message' => $this->formatMessage($message),
        ], 201);
    }

    public function download(Message $message)
    {
        Gate::authorize('view', $message->conversation);

        if (! $message->media_path || ! Storage::disk('local')->exists($message->media_path)) {
            abort(404);
        }

        if ($message->is_view_once) {
            if ($message->viewed_at && $message->viewed_at->lt(now()->subMinute())) {
                abort(410, 'This media has expired.');
            }
            if (! $message->viewed_at) {
                $message->update(['viewed_at' => now()]);
            }
        }

        return Storage::disk('local')->download(
            $message->media_path,
            $message->file_name ?? basename($message->media_path)
        );
    }

    private function formatMessage(Message $message): array
    {
        return [
            'id' => $message->id,
            'conversation_id' => $message->conversation_id,
            'sender_id' => $message->sender_id,
            'type' => $message->type,
            'ciphertext' => $message->ciphertext,
            'iv' => $message->iv,
            'media_url' => $message->media_path ? route('messages.media', $message) : null,
            'media_mime' => $message->media_mime,
            'file_name' => $message->file_name,
            'disappear_seconds' => $message->disappear_seconds,
            'expires_at' => $message->expires_at?->toIso8601String(),
            'is_view_once' => $message->is_view_once,
            'created_at' => $message->created_at->toIso8601String(),
            'sender' => $message->sender ? [
                'id' => $message->sender->id,
                'vault_id' => $message->sender->vault_id,
                'display_name' => $message->sender->display_name ?? $message->sender->name,
            ] : null,
        ];
    }
}
