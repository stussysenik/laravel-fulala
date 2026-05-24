# FULALA

Restaurant management platform for dumpling & noodle restaurants. Public menu browsing, QR-code table ordering, live in-restaurant display boards, and a full admin dashboard — all with real-time WebSocket updates.

## Stack

| Layer | Tech |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Frontend | Svelte 5 + Inertia.js 2.0 |
| CSS | UnoCSS + presetWind + Attributify |
| State | XState 5 + @xstate/svelte |
| Effects | effects.ts (local module) |
| Build | Vite 8 |
| WebSockets | Laravel Reverb (self-hosted) |
| Wire Encoding | MessagePack |
| Database | SQLite (configurable) |

## Quick Start

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
composer run dev     # starts server, queue, reverb, and vite concurrently
```

Create a new restaurant instance:
```bash
php artisan fulala:new {name} {slug} {admin-email}
```

## Routes

| Prefix | Auth | Purpose |
|---|---|---|
| `/` | No | Public SPA: home, menu, story, gallery, contact, reservations |
| `/menu` | No | Full menu with PDF download + QR order links |
| `/live-menu` | No | Live in-restaurant display (auto-updates via WebSocket) |
| `/tv/dumplings`, `/tv/noodles`, `/tv/info` | No | Dedicated TV menu screens |
| `/order/{code?}` | No | QR-code table ordering with session cart |
| `/api/menu` | No | JSON API for menu data |
| `/export/menu.pdf`, `/export/menu.csv` | No | Menu exports |
| `/export/orders.csv` | No | Orders export |
| `/admin/*` | Yes | Full admin dashboard + POS/KDS |

## State Machines (XState)

Three frontend state machines in `resources/js/machines/`:

| Machine | States |
|---|---|
| `orderMachine` | idle → submitting → success |
| `cartMachine` | empty → active → submitting → placed |
| `reservationMachine` | idle → submitting → success |
| `kitchenDisplayMachine` | idle (reactive queue) |

Backend PHP StateMachine (`app/StateMachine/`) provides deterministic validation:

| Workflow | States |
|---|---|
| `OrderWorkflow` | pending → confirmed → preparing → ready → served → completed / cancelled |
| `ReservationWorkflow` | pending → confirmed → seated → completed / cancelled / no_show |
| `TableWorkflow` | available ↔ occupied ↔ cleaning, reserved ↔ occupied |

## Architecture

```
Browser (Svelte + XState) ──Inertia──> Laravel Controller ──Eloquent──> SQLite
       │                                         │
       │                                 Broadcast Event
       │                                         │
       └──WebSocket (Reverb)◄──MessagePack◄──────┘
```

### User Roles

- **Customer** — Public views, QR ordering, reservations
- **Staff/Admin** — Dashboard, KDS, menu management, table management
- **Neutral Display** — Live menu TVs, info screens

### Multi-Restaurant Tenancy

All domain tables scoped via `restaurant_id` FK. `php artisan fulala:new` spawns a tenant with defaults.

### Real-Time

- `MenuUpdated` event on channel `menu` — any menu CRUD triggers live UI refresh
- `OrderUpdated` event on channel `orders` — new orders appear instantly in KDS/admin
- MessagePack encoding for minimal wire size

## PDF Menu

Visit `/export/menu.pdf` for a printer-friendly A4 menu with:
- Cover page with restaurant details
- Category-grouped items with prices, allergens, dietary tags
- Print-optimized CSS (`@page`, page breaks, print color adjustment)
