@extends('layouts.vault', ['title' => 'Account Settings'])

@section('content')
<header class="vault-glass sticky top-0 z-40 px-4 py-4 flex items-center gap-3">
    <a href="{{ route('profile.me') }}" class="text-[var(--vault-muted)] hover:text-[var(--vault-gold)] transition-colors" aria-label="Back to profile">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M15 19l-7-7 7-7"/></svg>
    </a>
    <div>
        <p class="text-xs uppercase tracking-[0.2em] text-[var(--vault-muted)]">Preferences</p>
        <h1 class="vault-display text-2xl vault-gold-text">Account</h1>
    </div>
</header>

<main class="px-4 pb-32 space-y-6 max-w-lg mx-auto w-full">
    <section class="vault-settings-card vault-fade-in">
        <div class="flex items-center gap-4 pb-6 border-b border-[var(--vault-border)]">
            <div class="w-16 h-16 rounded-full bg-[var(--vault-elevated)] border-2 border-[var(--vault-gold)] flex items-center justify-center vault-display text-2xl vault-gold-text shrink-0 overflow-hidden">
                @if($user->avatar_url)
                    <img src="{{ $user->avatar_url }}" alt="" class="w-full h-full object-cover">
                @else
                    {{ strtoupper(substr($user->vault_id, 0, 1)) }}
                @endif
            </div>
            <div class="min-w-0">
                <p class="font-medium truncate">{{ $user->display_name ?? $user->name }}</p>
                <p class="text-sm vault-gold-text truncate"><span>@</span>{{ $user->vault_id }}</p>
                <p class="text-xs text-[var(--vault-muted)] mt-1">Vault ID cannot be changed</p>
            </div>
        </div>

        @include('profile.partials.vault-profile-form')
    </section>

    <section class="vault-settings-card vault-fade-in">
        <h2 class="vault-settings-heading">Security</h2>
        <p class="vault-settings-sub">Update your password to keep your vault protected.</p>
        @include('profile.partials.vault-password-form')
    </section>

    <section class="vault-settings-card vault-settings-danger vault-fade-in">
        <h2 class="vault-settings-heading text-[var(--vault-danger)]">Danger zone</h2>
        <p class="vault-settings-sub">Permanently delete your account and all encrypted data.</p>
        @include('profile.partials.vault-delete-form')
    </section>
</main>
@endsection
