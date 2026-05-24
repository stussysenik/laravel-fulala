# FULALA

Restaurant management platform for dumpling & noodle joints. Public menu, QR table ordering, live in-restaurant TV displays, KDS, POS, and full admin dashboard — all with real-time WebSocket updates via Reverb.

**Live:** [fulala.cz](https://fulala.cz) · **TV Menus:** `/tv/dumplings` `/tv/noodles` `/tv/info` · **Admin:** `/admin`

## Stack

| Layer | Tech |
|---|---|
| Backend | Laravel 13 · PHP 8.3+ |
| Frontend | Svelte 5 · Inertia.js 2.0 |
| CSS | UnoCSS (Wind preset + Attributify) |
| State | XState 5 |
| Build | Vite 8 |
| WebSocket | Laravel Reverb · MessagePack |
| DB | SQLite (swap to MySQL/Postgres via .env) |

## Quick Start

```bash
# PHP + Node deps
composer install && npm install

# Env
cp .env.example .env && php artisan key:generate

# DB + seed (admin@fulala.cz / admin123)
php artisan migrate --seed

# Dev server (lanes: server, queue, reverb, vite)
composer run dev
```

Or with nix:

```bash
nix-shell shell.nix --run "composer install && npm install && php artisan migrate --seed && composer run dev"
```

## Routes

| Prefix | Auth | Purpose |
|---|---|---|
| `/` | — | Public: home, menu, story, gallery, contact, reservations |
| `/live-menu` | — | Live in-restaurant display, auto-updates via WebSocket |
| `/tv/dumplings` `/tv/noodles` `/tv/info` | — | Dedicated TV screens, responsive for 1080×1920 & all devices |
| `/order/{code?}` | — | QR table ordering with session cart |
| `/api/menu` `/api/waiting-time` | — | JSON API |
| `/export/menu.pdf` `/export/menu.csv` `/export/orders.csv` | — | Exports |
| `/admin/*` | auth | Dashboard, menu CRUD, orders/KDS, reservations, tables, floor plans, QR codes, gallery, settings |

## Admin Credentials

| Email | Password | Role |
|---|---|---|
| admin@fulala.cz | admin123 | owner |
| staff@fulala.cz | staff123 | staff |

## Architecture

```
Browser (Svelte + XState) ───Inertia───> Laravel Controller ───Eloquent───> SQLite
       │                                         │
       │                               Broadcast Event (.menu.updated)
       │                                         │
       └────WebSocket (Reverb) ◄────MessagePack────┘
```

## State Machines

Frontend (`resources/js/machines/`):

| Machine | States |
|---|---|
| `orderMachine` | idle → submitting → success |
| `cartMachine` | empty → active → submitting → placed |
| `reservationMachine` | idle → submitting → success |

Backend (`app/StateMachine/`):

| Workflow | States |
|---|---|
| `OrderWorkflow` | pending → confirmed → preparing → ready → served → completed / cancelled |
| `ReservationWorkflow` | pending → confirmed → seated → completed / cancelled / no_show |
| `TableWorkflow` | available ↔ occupied ↔ cleaning, reserved ↔ occupied |

## Real-Time Events

- `MenuUpdated` on `menu` channel — any CRUD triggers instant UI refresh on all displays
- `OrderUpdated` on `orders` channel — new orders appear in KDS/admin in real time
- MessagePack wire encoding for minimal payload size

## Multi-Tenant

All tables scoped by `restaurant_id`. Use `php artisan fulala:new {name} {slug} {admin-email}` to spawn a tenant.

## PDF Menu

`/export/menu.pdf` generates a print-optimized A4 menu with cover page, categorized items, prices, allergens, and dietary tags.
