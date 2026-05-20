@extends('layouts.vault', ['title' => 'Chat — @'.$otherUser?->vault_id])

@section('content')
<div class="vault-chat-screen">
    <header class="vault-glass shrink-0 px-4 py-4 flex items-center gap-3 border-b border-[var(--vault-border)]">
        <a href="{{ route('chat.index') }}" class="text-[var(--vault-muted)] hover:text-[var(--vault-gold)]">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <a href="{{ route('profile.show', $otherUser->vault_id) }}" class="flex items-center gap-3 flex-1 min-w-0">
            <div class="w-10 h-10 rounded-full bg-[var(--vault-elevated)] flex items-center justify-center vault-display vault-gold-text shrink-0">
                {{ strtoupper(substr($otherUser->vault_id, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <p class="font-medium truncate">{{ $otherUser->display_name ?? $otherUser->name }}</p>
                <p class="text-xs text-[var(--vault-muted)] truncate"><span>@</span>{{ $otherUser->vault_id }}</p>
            </div>
        </a>
    </header>

    <div id="messages" class="vault-chat-messages flex-1 overflow-y-auto px-4 py-4 space-y-3"></div>

    <form id="chat-form" class="vault-chat-composer vault-glass shrink-0 border-t border-[var(--vault-border)] p-3">
        <div id="disappear-panel" class="hidden mb-2 pb-2 border-b border-[var(--vault-border)]">
            <p class="text-xs text-[var(--vault-muted)] mb-2">Disappearing message</p>
            <select id="disappear-select" class="vault-input text-sm w-full">
                <option value="">Off</option>
                <option value="30">30 seconds</option>
                <option value="300">5 minutes</option>
                <option value="3600">1 hour</option>
                <option value="86400">24 hours</option>
            </select>
        </div>

        <div class="flex items-center gap-2">
            <div class="vault-input-group flex-1">
                <label class="vault-input-group__affix vault-input-group__affix--btn" title="Attach file">
                    <input type="file" id="file-input" class="hidden" accept="image/*,video/*,*/*">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 4 0 108.486 8.486L20.5 13"/></svg>
                </label>
                <input type="text" id="message-input" placeholder="Message" autocomplete="off">
                <button type="button" id="disappear-toggle" class="vault-input-group__affix vault-input-group__affix--btn" title="Disappearing message">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </button>
            </div>
            <button type="submit" class="vault-btn vault-btn-primary px-4 py-3 shrink-0">Send</button>
        </div>
    </form>
</div>

<script>
window.VAULT_CHAT_CONFIG = {
    conversationId: {{ $conversation->id }},
    currentUserId: {{ auth()->id() }},
    otherVaultId: @json($otherUser->vault_id),
    otherUserPublicKey: @json($otherUser->publicKey?->public_key),
};
</script>
@vite('resources/js/chat-show.js')
@endsection
