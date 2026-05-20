@extends('layouts.vault', ['title' => '@'.$profileUser->vault_id])

@section('content')
<header class="vault-glass px-6 pt-12 pb-8 text-center">
    <div class="w-24 h-24 mx-auto rounded-full bg-[var(--vault-elevated)] border-2 border-[var(--vault-gold)] flex items-center justify-center vault-display text-4xl vault-gold-text mb-4">
        {{ strtoupper(substr($profileUser->vault_id, 0, 1)) }}
    </div>
    <h1 class="vault-display text-3xl">{{ $profileUser->display_name ?? $profileUser->name }}</h1>
    <p class="vault-gold-text mt-1"><span>@</span>{{ $profileUser->vault_id }}</p>
    @if($profileUser->bio)
    <p class="text-[var(--vault-muted)] mt-4 max-w-xs mx-auto text-sm leading-relaxed">{{ $profileUser->bio }}</p>
    @endif
</header>

<main class="px-6 pb-28">
  @if(!$isOwnProfile)
    <div class="flex flex-col gap-3 max-w-sm mx-auto">
        <button type="button" id="btn-message" data-vault-id="{{ $profileUser->vault_id }}" class="vault-btn vault-btn-primary w-full">Message</button>
        <button type="button" id="btn-friend" data-vault-id="{{ $profileUser->vault_id }}" class="vault-btn vault-btn-ghost w-full">Add friend</button>
    </div>
  @else
    <div class="vault-glass rounded-2xl p-6 max-w-sm mx-auto text-center">
        <p class="text-sm text-[var(--vault-muted)] mb-4">Profile only — no posts, no feed. Your Vault ID is how others find you.</p>
        <a href="{{ route('profile.edit') }}" class="vault-btn vault-btn-primary w-full">Account settings</a>
    </div>
  @endif
</main>

@if(!$isOwnProfile)
@push('scripts')
<script>
document.getElementById('btn-message')?.addEventListener('click', async () => {
    const vaultId = document.getElementById('btn-message').dataset.vaultId;
    const { data } = await axios.post('/api/conversations/start', { vault_id: vaultId });
    if (data.requires_request) {
        window.location.href = '{{ route('chat.discover') }}';
        return;
    }
    window.location.href = data.redirect;
});
document.getElementById('btn-friend')?.addEventListener('click', async () => {
    const vaultId = document.getElementById('btn-friend').dataset.vaultId;
    await axios.post('/api/friends', { vault_id: vaultId });
    alert('Friend added.');
});
</script>
@endpush
@endif
@endsection
