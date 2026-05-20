<form method="post" action="{{ route('password.update') }}" class="space-y-5">
    @csrf
    @method('put')

    <div>
        <label for="update_password_current_password" class="vault-label">Current password</label>
        <input id="update_password_current_password" name="current_password" type="password" class="vault-input mt-1" autocomplete="current-password">
        @if ($errors->updatePassword->has('current_password'))
            <p class="vault-field-error">{{ $errors->updatePassword->first('current_password') }}</p>
        @endif
    </div>

    <div>
        <label for="update_password_password" class="vault-label">New password</label>
        <input id="update_password_password" name="password" type="password" class="vault-input mt-1" autocomplete="new-password">
        @if ($errors->updatePassword->has('password'))
            <p class="vault-field-error">{{ $errors->updatePassword->first('password') }}</p>
        @endif
    </div>

    <div>
        <label for="update_password_password_confirmation" class="vault-label">Confirm new password</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="vault-input mt-1" autocomplete="new-password">
        @if ($errors->updatePassword->has('password_confirmation'))
            <p class="vault-field-error">{{ $errors->updatePassword->first('password_confirmation') }}</p>
        @endif
    </div>

    <div class="flex items-center gap-4 pt-2">
        <button type="submit" class="vault-btn vault-btn-ghost">Update password</button>
        @if (session('status') === 'password-updated')
            <p x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 2500)" class="text-sm vault-gold-text">Updated</p>
        @endif
    </div>
</form>
