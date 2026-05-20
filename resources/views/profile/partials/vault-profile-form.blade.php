<form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
</form>

<form method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="pt-6 space-y-5">
    @csrf
    @method('patch')

    <div>
        <label for="avatar" class="vault-label">Profile photo</label>
        <input type="file" id="avatar" name="avatar" accept="image/jpeg,image/png,image/webp" class="vault-input mt-1 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:bg-[var(--vault-gold-soft)] file:text-[var(--vault-gold)]">
        @error('avatar')
            <p class="vault-field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="display_name" class="vault-label">Display name</label>
        <input id="display_name" name="display_name" type="text" value="{{ old('display_name', $user->display_name) }}" class="vault-input mt-1" placeholder="How others see you">
        @error('display_name')
            <p class="vault-field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="name" class="vault-label">Legal name</label>
        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="vault-input mt-1" autocomplete="name">
        @error('name')
            <p class="vault-field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="bio" class="vault-label">Bio</label>
        <textarea id="bio" name="bio" rows="3" maxlength="500" class="vault-input mt-1 resize-none" placeholder="A short note on your profile (optional)">{{ old('bio', $user->bio) }}</textarea>
        @error('bio')
            <p class="vault-field-error">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="vault-label">Email</label>
        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="vault-input mt-1" autocomplete="email">
        @error('email')
            <p class="vault-field-error">{{ $message }}</p>
        @enderror

        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <p class="text-sm text-[var(--vault-muted)] mt-2">
                Email not verified.
                <button form="send-verification" class="vault-gold-text underline">Resend link</button>
            </p>
            @if (session('status') === 'verification-link-sent')
                <p class="text-sm text-green-400 mt-1">Verification link sent.</p>
            @endif
        @endif
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="vault-btn vault-btn-primary">Save changes</button>
        @if (session('status') === 'profile-updated')
            <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2500)" class="text-sm vault-gold-text">Saved</p>
        @endif
    </div>
</form>
