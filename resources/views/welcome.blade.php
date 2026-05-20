<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vault — Encrypted messaging</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="vault-app">
    <div class="min-h-dvh flex flex-col items-center justify-center px-6 text-center relative z-10">
        <p class="text-xs uppercase tracking-[0.3em] text-[var(--vault-muted)] mb-4 vault-fade-in">End-to-end encrypted</p>
        <h1 class="vault-display text-6xl md:text-7xl vault-gold-text vault-fade-in">Vault</h1>
        <p class="text-[var(--vault-muted)] mt-6 max-w-md leading-relaxed vault-fade-in">
            Private messaging, disappearing messages, quick snaps, and global Vault IDs — crafted with precision.
        </p>
        <div class="flex gap-4 mt-12 vault-fade-in">
            @auth
            <a href="{{ route('chat.index') }}" class="vault-btn vault-btn-primary">Open Vault</a>
            @else
            <a href="{{ route('register') }}" class="vault-btn vault-btn-primary">Create Vault ID</a>
            <a href="{{ route('login') }}" class="vault-btn vault-btn-ghost">Sign in</a>
            @endauth
        </div>
    </div>
</body>
</html>
