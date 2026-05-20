<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Vault') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="vault-app">
    <div class="min-h-dvh flex flex-col sm:justify-center items-center px-6 py-12 relative z-10">
        <a href="/" class="vault-display text-4xl vault-gold-text mb-8">Vault</a>
        <div class="w-full sm:max-w-md vault-glass rounded-3xl p-8">
            {{ $slot }}
        </div>
    </div>
</body>
</html>
