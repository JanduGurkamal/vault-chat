@extends('layouts.vault', ['title' => 'Message Requests'])

@section('content')
<header class="vault-glass sticky top-0 z-40 px-6 py-5">
    <a href="{{ route('chat.index') }}" class="text-[var(--vault-muted)] text-sm mb-2 inline-block">← Back</a>
    <h1 class="vault-display text-3xl vault-gold-text">Requests</h1>
</header>

<main class="px-4 pb-28" x-data="requestsApp" x-init="load()">
    <template x-for="req in requests" :key="req.id">
        <div class="vault-glass rounded-2xl p-5 mb-4 vault-fade-in">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 rounded-full bg-[var(--vault-elevated)] flex items-center justify-center vault-display vault-gold-text" x-text="req.from_user.vault_id[0].toUpperCase()"></div>
                <div>
                    <p class="font-medium" x-text="req.from_user.display_name"></p>
                    <p class="text-sm text-[var(--vault-muted)]">@<span x-text="req.from_user.vault_id"></span></p>
                </div>
            </div>
            <p class="text-sm leading-relaxed mb-4 p-3 rounded-xl bg-[var(--vault-elevated)] border border-[var(--vault-border)]" x-text="req.preview || 'Decrypting…'"></p>
            <div class="flex gap-3">
                <button type="button" @click="decline(req.id)" class="vault-btn vault-btn-ghost flex-1">Decline</button>
                <button type="button" @click="accept(req.id)" class="vault-btn vault-btn-primary flex-1">Accept</button>
            </div>
        </div>
    </template>
    <p x-show="!loading && requests.length === 0" class="text-center text-[var(--vault-muted)] py-20">No pending requests</p>
</main>

@endsection
