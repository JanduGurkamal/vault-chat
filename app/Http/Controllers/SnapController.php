<?php

namespace App\Http\Controllers;

use App\Models\Snap;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SnapController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $snaps = Snap::query()
            ->with('sender:id,vault_id,display_name,name,avatar_path')
            ->where('recipient_id', $request->user()->id)
            ->where('expires_at', '>', now())
            ->whereNull('opened_at')
            ->latest()
            ->get()
            ->map(fn (Snap $s) => [
                'id' => $s->id,
                'sender' => [
                    'vault_id' => $s->sender->vault_id,
                    'display_name' => $s->sender->display_name ?? $s->sender->name,
                    'avatar_url' => $s->sender->avatar_url,
                ],
                'duration_seconds' => $s->duration_seconds,
                'expires_at' => $s->expires_at->toIso8601String(),
                'created_at' => $s->created_at->toIso8601String(),
            ]);

        return response()->json(['snaps' => $snaps]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vault_id' => 'required|string|exists:users,vault_id',
            'ciphertext' => 'required|string',
            'iv' => 'required|string|max:64',
            'file' => 'required|file|mimes:jpg,jpeg,png,mp4,webm|max:51200',
            'duration_seconds' => 'nullable|integer|min:1|max:60',
        ]);

        $recipient = User::where('vault_id', $validated['vault_id'])->firstOrFail();
        $file = $request->file('file');
        $path = $file->store('vault-snaps/'.auth()->id(), 'local');
        $duration = $validated['duration_seconds'] ?? 10;

        $snap = Snap::create([
            'sender_id' => $request->user()->id,
            'recipient_id' => $recipient->id,
            'ciphertext' => $validated['ciphertext'],
            'iv' => $validated['iv'],
            'media_path' => $path,
            'media_mime' => $file->getMimeType(),
            'duration_seconds' => $duration,
            'expires_at' => now()->addHours(24),
        ]);

        return response()->json(['snap' => ['id' => $snap->id]], 201);
    }

    public function open(Request $request, Snap $snap): JsonResponse
    {
        if ($snap->recipient_id !== $request->user()->id) {
            abort(403);
        }

        if ($snap->isExpired()) {
            return response()->json(['error' => 'Snap expired'], 410);
        }

        if (! $snap->opened_at) {
            $snap->update(['opened_at' => now()]);
        }

        return response()->json([
            'snap' => [
                'id' => $snap->id,
                'ciphertext' => $snap->ciphertext,
                'iv' => $snap->iv,
                'media_url' => route('snaps.media', $snap),
                'media_mime' => $snap->media_mime,
                'duration_seconds' => $snap->duration_seconds,
            ],
        ]);
    }

    public function media(Request $request, Snap $snap)
    {
        if ($snap->recipient_id !== $request->user()->id && $snap->sender_id !== $request->user()->id) {
            abort(403);
        }

        if ($snap->isExpired()) {
            abort(410);
        }

        return Storage::disk('local')->response($snap->media_path);
    }
}
