<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'vault_id' => [
                'required',
                'string',
                'min:3',
                'max:24',
                'regex:/^[a-z0-9_]+$/',
                'unique:users,vault_id',
            ],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'vault_id.regex' => 'Vault ID may only contain lowercase letters, numbers, and underscores.',
        ]);

        $vaultId = strtolower($request->vault_id);

        $user = User::create([
            'name' => $request->name,
            'display_name' => $request->name,
            'vault_id' => $vaultId,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('chat.index', absolute: false));
    }
}
