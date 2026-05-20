<div x-data="{ open: @js($errors->userDeletion->isNotEmpty()) }" class="pt-2">
    <button type="button" @click="open = true" class="vault-btn w-full border border-[var(--vault-danger)] text-[var(--vault-danger)] hover:bg-red-500/10">
        Delete account
    </button>

    <div
        x-show="open"
        x-cloak
        class="fixed inset-0 z-[60] flex items-center justify-center p-4 bg-black/80"
        @keydown.escape.window="open = false"
    >
        <div class="vault-glass w-full max-w-md rounded-3xl p-6" @click.outside="open = false">
            <h3 class="vault-display text-2xl text-[var(--vault-danger)] mb-2">Delete account?</h3>
            <p class="text-sm text-[var(--vault-muted)] leading-relaxed mb-6">
                This permanently removes your profile, messages, and keys. This cannot be undone.
            </p>

            <form method="post" action="{{ route('profile.destroy') }}" class="space-y-4">
                @csrf
                @method('delete')

                <div>
                    <label for="delete_password" class="vault-label">Confirm with your password</label>
                    <input id="delete_password" name="password" type="password" class="vault-input mt-1" placeholder="Password" required>
                    @if ($errors->userDeletion->has('password'))
                        <p class="vault-field-error">{{ $errors->userDeletion->first('password') }}</p>
                    @endif
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="button" @click="open = false" class="vault-btn vault-btn-ghost flex-1">Cancel</button>
                    <button type="submit" class="vault-btn flex-1 border border-[var(--vault-danger)] text-[var(--vault-danger)]">Delete forever</button>
                </div>
            </form>
        </div>
    </div>
</div>
