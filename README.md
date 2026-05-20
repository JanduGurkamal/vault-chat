# Vault — End-to-End Encrypted Messenger

A Laravel-powered private messaging app with WhatsApp-style chats, Snapchat-style snaps, disappearing messages, global **Vault IDs**, and message requests for new contacts.

## Features

- **End-to-end encryption** — AES-GCM keys derived via ECDH P-256 in the browser; server stores only ciphertext
- **Vault ID** — Global `@username` to discover users (like Instagram)
- **Message requests** — Strangers must send an encrypted request before chatting
- **Friends** — Add contacts; profiles have no posts or feed
- **Media** — Images, videos, and files (encrypted metadata + server-side blob storage)
- **Disappearing messages** — Optional TTL per message (30s to 24h)
- **Quick Snaps** — View-once style photos/videos with 24h expiry
- **Premium UI** — Tailwind, GSAP, Lenis smooth scroll, Cormorant Garamond + Inter typography

## Requirements

- PHP 8.2+
- Composer
- Node.js 18+
- SQLite (default) or MySQL

## Quick start

```bash
cd vault-chat
composer install
cp .env.example .env   # if needed
php artisan key:generate
php artisan migrate
php artisan storage:link
npm install
npm run build
```

Run three processes (separate terminals):

```bash
php artisan serve
php artisan reverb:start
npm run dev
```

Open http://localhost:8000, register with a **Vault ID** (e.g. `alice_vault`).

## Architecture notes

| Layer | Responsibility |
|-------|----------------|
| Browser (`resources/js/vault/crypto.js`) | Key generation, ECDH, encrypt/decrypt |
| Laravel API | Conversations, requests, friends, encrypted payload storage |
| Laravel Reverb | Real-time message delivery via private channels |
| `vault:purge-expired` | Scheduled cleanup of expired messages/snaps |

## Security disclaimer

This is a strong foundation for E2E chat but not a audited production messenger. For production you would add: key verification (safety numbers), forward secrecy (Signal-style ratchet), encrypted media at rest, mobile clients, and a formal security review.

## License

MIT
