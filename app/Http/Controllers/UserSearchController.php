<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserSearchController extends Controller
{
    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => 'required|string|min:2|max:30',
        ]);

        $query = strtolower(ltrim($validated['q'], '@'));

        $users = User::query()
            ->where('vault_id', 'like', $query.'%')
            ->where('id', '!=', $request->user()->id)
            ->limit(12)
            ->get(['id', 'vault_id', 'display_name', 'name', 'avatar_path', 'bio'])
            ->map(fn (User $u) => [
                'id' => $u->id,
                'vault_id' => $u->vault_id,
                'display_name' => $u->display_name ?? $u->name,
                'avatar_url' => $u->avatar_url,
                'bio' => $u->bio,
                'is_friend' => $request->user()->isFriendWith($u),
            ]);

        return response()->json(['users' => $users]);
    }

    public function show(Request $request, string $vaultId): JsonResponse
    {
        $user = User::where('vault_id', $vaultId)->firstOrFail();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'vault_id' => $user->vault_id,
                'display_name' => $user->display_name ?? $user->name,
                'avatar_url' => $user->avatar_url,
                'bio' => $user->bio,
                'is_friend' => $request->user()->isFriendWith($user),
                'public_key' => $user->publicKey?->public_key,
            ],
        ]);
    }

    public function storePublicKey(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'public_key' => 'required|string',
            'algorithm' => 'nullable|string|max:32',
        ]);

        $request->user()->publicKey()->updateOrCreate(
            ['user_id' => $request->user()->id],
            [
                'public_key' => $validated['public_key'],
                'algorithm' => $validated['algorithm'] ?? 'ECDH-P256',
            ]
        );

        return response()->json(['saved' => true]);
    }
}
