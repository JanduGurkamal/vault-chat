<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\MessageRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $pendingRequests = MessageRequest::query()
            ->where('to_user_id', $request->user()->id)
            ->where('status', 'pending')
            ->count();

        return view('chat.index', [
            'pendingRequests' => $pendingRequests,
        ]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        Gate::authorize('view', $conversation);

        $other = $conversation->otherUser($request->user());
        $other?->load('publicKey');

        return view('chat.show', [
            'conversation' => $conversation,
            'otherUser' => $other,
        ]);
    }

    public function requests(Request $request)
    {
        return view('chat.requests');
    }

    public function snaps(Request $request)
    {
        return view('chat.snaps');
    }

    public function discover(Request $request)
    {
        return view('chat.discover');
    }

    public function profile(Request $request, ?string $vaultId = null)
    {
        $profileUser = $vaultId
            ? \App\Models\User::where('vault_id', $vaultId)->firstOrFail()
            : $request->user();

        return view('chat.profile', [
            'profileUser' => $profileUser,
            'isOwnProfile' => $profileUser->id === $request->user()->id,
        ]);
    }
}
