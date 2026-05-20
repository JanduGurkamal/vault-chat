@extends('layouts.vault', ['title' => 'Vault Snaps'])

@section('content')
<div x-data="snapsApp" x-init="load()">
<header class="vault-glass sticky top-0 z-40 px-6 py-5 flex justify-between items-end">
    <div>
        <h1 class="vault-display text-3xl vault-gold-text">Snaps</h1>
        <p class="text-sm text-[var(--vault-muted)]">View once · disappears in 24h</p>
    </div>
    <button type="button" @click="$refs.snapInput.click()" class="vault-btn vault-btn-primary text-sm">Send</button>
</header>

<main class="px-4 pb-28">
    <input type="file" x-ref="snapInput" class="hidden" accept="image/*,video/*" @change="sendSnap($event)">

    <div class="grid grid-cols-3 gap-3 mb-8">
        <template x-for="snap in snaps" :key="snap.id">
            <button type="button" @click="openSnap(snap.id)" class="vault-snap-ring aspect-square rounded-full overflow-hidden">
                <div class="w-full h-full bg-[var(--vault-elevated)] flex items-center justify-center text-xs vault-gold-text" x-text="snap.sender.vault_id[0]"></div>
            </button>
        </template>
    </div>

    <div x-show="viewerOpen" class="fixed inset-0 z-50 bg-black flex flex-col items-center justify-center p-6">
        <div id="snap-viewer" class="max-w-full max-h-[70vh] rounded-2xl overflow-hidden"></div>
        <button type="button" @click="viewerOpen = false" class="vault-btn vault-btn-ghost mt-6">Close</button>
    </div>

    <div x-show="sendModal" class="fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-6">
        <div class="vault-glass w-full max-w-sm rounded-3xl p-6">
            <label class="text-sm text-[var(--vault-muted)]">Send snap to Vault ID</label>
            <input type="text" x-model="recipientVaultId" class="vault-input mt-2 mb-4" placeholder="vault_id">
            <div class="flex gap-3">
                <button type="button" @click="sendModal = false" class="vault-btn vault-btn-ghost flex-1">Cancel</button>
                <button type="button" @click="confirmSend()" class="vault-btn vault-btn-primary flex-1">Send</button>
            </div>
        </div>
    </div>
</main>
</div>

@endsection
