# FULALA

A restaurant platform where QR table orders reach a live TV display over WebSockets.

**Reviewed 2026-11-27** · 2026-05-22 → 2026-05-27 · 7 commits

- **What it is** — Laravel 13 with Svelte 5/Inertia screens for public menus, QR ordering, KDS, POS, and admin.
- **Focus** — Keep diners, kitchen staff, and TV menus looking at the same order state without refresh.
- **Learning outcome** — Follow an order from table QR to email notification to KDS update as one continuous flow.
- **Innovation** — Client XState machines mirror the server's PHP `OrderWorkflow`, so both sides speak the same status vocabulary.
- **Build** — 5 days, 7 commits

## Screenshots / evidence

![Live menu](screenshots/live-menu.png)

In-restaurant live menu display, one of 13 committed screenshots.

## Run

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
php artisan migrate --seed
composer run dev
nix-shell shell.nix --run "composer install && npm install && php artisan migrate --seed && composer run dev"
```

## Details

- Reverb broadcasts MessagePack payloads; SQLite is the default store, swappable through `.env`. TV views target 1080×1920 portrait.
