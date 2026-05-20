@extends('layouts.vault', ['title' => 'Discover'])

@section('content')
<header class="vault-glass sticky top-0 z-40 px-6 py-5">
    <h1 class="vault-display text-3xl vault-gold-text">Discover</h1>
    <p class="text-sm text-[var(--vault-muted)] mt-1">Find anyone globally by Vault ID</p>
</header>

<main class="px-4 pb-28" x-data="discoverApp" x-init="init()">
    <div class="vault-glass rounded-2xl p-2 flex gap-2 mb-6">
        <span class="text-[var(--vault-gold)] pl-3 self-center">@</span>
        <input type="text" x-model="query" @input.debounce.300ms="search()" class="vault-input border-0 bg-transparent flex-1" placeholder="vault_id">
    </div>

    <template x-for="user in results" :key="user.id">
        <div class="vault-glass rounded-2xl p-4 mb-3 flex items-center justify-between">
            <a :href="`/u/${user.vault_id}`" class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-full bg-[var(--vault-elevated)] flex items-center justify-center vault-gold-text vault-display" x-text="user.vault_id[0].toUpperCase()"></div>
                <div>
                    <p class="font-medium" x-text="user.display_name"></p>
                    <p class="text-sm text-[var(--vault-muted)]">@<span x-text="user.vault_id"></span></p>
                </div>
            </a>
            <button type="button" @click="startChat(user.vault_id)" class="vault-btn vault-btn-primary text-xs px-4 py-2">Message</button>
        </div>
    </template>

    <div x-show="requestModal" x-cloak class="fixed inset-0 z-[100] flex items-end justify-center bg-black/70 px-4 pt-4 pb-28">
        <div class="vault-glass w-full max-w-lg rounded-3xl p-6 shadow-2xl">
            <h2 class="vault-display text-2xl mb-2">Message request</h2>
            <p class="text-sm text-[var(--vault-muted)] mb-4">Your intro is end-to-end encrypted.</p>
            <textarea x-model="requestText" class="vault-input h-28 mb-4" placeholder="Hi…"></textarea>
            <div class="flex gap-3">
                <button type="button" @click="requestModal = false" class="vault-btn vault-btn-ghost flex-1">Cancel</button>
                <button type="button" @click="sendRequest()" class="vault-btn vault-btn-primary flex-1">Send</button>
            </div>
        </div>
    </div>
</main>

@endsection
