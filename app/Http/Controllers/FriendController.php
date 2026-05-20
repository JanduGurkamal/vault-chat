<?php

namespace App\Http\Controllers;

use App\Models\Friendship;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FriendController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $friendIds = Friendship::query()
            ->where('status', 'accepted')
            ->where(fn ($q) => $q->where('user_id', $userId)->orWhere('friend_id', $userId))
            ->get()
            ->map(fn (Friendship $f) => $f->user_id === $userId ? $f->friend_id : $f->user_id);

        $friends = User::query()
            ->whereIn('id', $friendIds)
            ->get(['id', 'vault_id', 'display_name', 'name', 'avatar_path', 'bio'])
            ->map(fn (User $u) => [
                'id' => $u->id,
                'vault_id' => $u->vault_id,
                'display_name' => $u->display_name ?? $u->name,
                'avatar_url' => $u->avatar_url,
                'bio' => $u->bio,
            ]);

        return response()->json(['friends' => $friends]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'vault_id' => 'required|string|exists:users,vault_id',
        ]);

        $friend = User::where('vault_id', $validated['vault_id'])->firstOrFail();

        if ($friend->id === $request->user()->id) {
            return response()->json(['error' => 'Cannot add yourself.'], 422);
        }

        $friendship = Friendship::firstOrCreate(
            ['user_id' => $request->user()->id, 'friend_id' => $friend->id],
            ['status' => 'accepted']
        );

        Friendship::firstOrCreate(
            ['user_id' => $friend->id, 'friend_id' => $request->user()->id],
            ['status' => 'accepted']
        );

        return response()->json([
            'friend' => [
                'id' => $friend->id,
                'vault_id' => $friend->vault_id,
                'display_name' => $friend->display_name ?? $friend->name,
            ],
            'status' => $friendship->status,
        ], 201);
    }

    public function destroy(Request $request, User $user): JsonResponse
    {
        Friendship::query()
            ->where(function ($q) use ($request, $user) {
                $q->where('user_id', $request->user()->id)->where('friend_id', $user->id);
            })
            ->orWhere(function ($q) use ($request, $user) {
                $q->where('user_id', $user->id)->where('friend_id', $request->user()->id);
            })
            ->delete();

        return response()->json(['removed' => true]);
    }
}
