<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="user-id" content="{{ auth()->id() }}">
    <title>{{ $title ?? config('app.name', 'Vault') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
</head>
<body class="vault-app antialiased">
    <div class="relative z-10 flex flex-col min-h-dvh max-w-lg mx-auto @if(request()->routeIs('chat.show')) h-dvh overflow-hidden @endif">
        @yield('content')

        @auth
        @unless(request()->routeIs('chat.show'))
        <nav class="vault-glass fixed bottom-0 left-0 right-0 z-50 max-w-lg mx-auto rounded-t-3xl">
            <div class="flex justify-around py-3 pb-[max(0.75rem,env(safe-area-inset-bottom))]">
                <a href="{{ route('chat.index') }}" class="vault-nav-item {{ request()->routeIs('chat.index') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                    Chats
                </a>
                <a href="{{ route('chat.snaps') }}" class="vault-nav-item {{ request()->routeIs('chat.snaps') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/><path stroke-linecap="round" stroke-width="1.5" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    Snaps
                </a>
                <a href="{{ route('chat.discover') }}" class="vault-nav-item {{ request()->routeIs('chat.discover') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                    Discover
                </a>
                <a href="{{ route('profile.me') }}" class="vault-nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    Profile
                </a>
            </div>
        </nav>
        @endunless
        @endauth
    </div>
</body>
</html>
