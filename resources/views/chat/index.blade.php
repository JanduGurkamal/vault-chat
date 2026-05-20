@extends('layouts.vault', ['title' => 'Vault — Chats'])

@section('content')
<header class="vault-glass sticky top-0 z-40 px-6 py-5 flex items-center justify-between">
    <div>
        <p class="text-xs uppercase tracking-[0.2em] text-[var(--vault-muted)]">Private</p>
        <h1 class="vault-display text-3xl vault-gold-text">Vault</h1>
    </div>
    @if($pendingRequests > 0)
    <a href="{{ route('chat.requests') }}" class="relative vault-btn vault-btn-ghost text-xs px-3 py-2">
        Requests
        <span class="absolute -top-1 -right-1 w-5 h-5 rounded-full bg-[var(--vault-danger)] text-[10px] flex items-center justify-center">{{ $pendingRequests }}</span>
    </a>
    @endif
</header>

<main class="flex-1 px-4 pb-28" x-data="chatList" x-init="load()">
    <div class="space-y-2">
        <template x-for="c in conversations" :key="c.id">
            <a :href="`/chat/${c.id}`" class="vault-glass flex items-center gap-4 p-4 rounded-2xl vault-fade-in block">
                <div class="w-12 h-12 rounded-full bg-[var(--vault-elevated)] flex items-center justify-center vault-display text-lg vault-gold-text" x-text="(c.other_user?.vault_id || '?')[0].toUpperCase()"></div>
                <div class="flex-1 min-w-0">
                    <p class="font-medium truncate" x-text="c.other_user?.display_name || c.other_user?.vault_id"></p>
                    <p class="text-sm text-[var(--vault-muted)]">@<span x-text="c.other_user?.vault_id"></span></p>
                </div>
            </a>
        </template>
        <p x-show="!loading && conversations.length === 0" class="text-center text-[var(--vault-muted)] py-16">
            No conversations yet.
            <a href="{{ route('chat.discover') }}" class="vault-gold-text block mt-2">Discover people</a>
        </p>
    </div>
</main>

@endsection
