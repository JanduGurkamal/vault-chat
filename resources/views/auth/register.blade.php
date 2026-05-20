<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="vault-display text-3xl vault-gold-text">Join Vault</h1>
        <p class="text-sm text-[var(--vault-muted)] mt-2">Choose your global Vault ID</p>
    </div>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label for="name" class="text-sm text-[var(--vault-muted)]">Display name</label>
            <input id="name" name="name" value="{{ old('name') }}" required class="vault-input mt-1" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>
        <div>
            <label for="vault_id" class="text-sm text-[var(--vault-muted)]">Vault ID</label>
            <div class="vault-input-group mt-1">
                <span class="vault-input-group__prefix-text" aria-hidden="true">@</span>
                <input
                    id="vault_id"
                    name="vault_id"
                    type="text"
                    value="{{ old('vault_id') }}"
                    required
                    pattern="[a-z0-9_]+"
                    autocomplete="username"
                    autocapitalize="off"
                    spellcheck="false"
                    placeholder="yourname"
                />
            </div>
            <p class="text-xs text-[var(--vault-muted)] mt-1">Lowercase letters, numbers, and underscores only</p>
            <x-input-error :messages="$errors->get('vault_id')" class="mt-2" />
        </div>
        <div>
            <label for="email" class="text-sm text-[var(--vault-muted)]">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required class="vault-input mt-1" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>
        <div>
            <label for="password" class="text-sm text-[var(--vault-muted)]">Password</label>
            <input id="password" type="password" name="password" required class="vault-input mt-1" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>
        <div>
            <label for="password_confirmation" class="text-sm text-[var(--vault-muted)]">Confirm password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required class="vault-input mt-1" />
        </div>
        <button type="submit" class="vault-btn vault-btn-primary w-full mt-4">Create account</button>
        <p class="text-center text-sm text-[var(--vault-muted)]">
            <a href="{{ route('login') }}" class="vault-gold-text">Already have an account?</a>
        </p>
    </form>
</x-guest-layout>
