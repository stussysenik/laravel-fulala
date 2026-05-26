# FULALA

Restaurant management platform for dumpling & noodle joints. Public menu, QR table ordering, live in-restaurant TV displays, KDS, POS, and full admin dashboard — all with real-time WebSocket updates via Reverb.

**Live:** [fulala.cz](https://fulala.cz) · **TV Menus:** `/tv/dumplings` `/tv/noodles` `/tv/info` · **Admin:** `/admin`

## Screenshots

| Public | Ordering | Live & TV |
|--------|----------|-----------|
| [![Home](screenshots/home.png)](screenshots/home.png) | [![Order](screenshots/order.png)](screenshots/order.png) | [![Live Menu](screenshots/live-menu.png)](screenshots/live-menu.png) |
| **Home** | **QR Order** | **Live Menu Display** |
| [![Menu](screenshots/menu.png)](screenshots/menu.png) | [![Reservations](screenshots/reservations.png)](screenshots/reservations.png) | [![TV Dumplings](screenshots/tv-dumplings.png)](screenshots/tv-dumplings.png) |
| **Menu** | **Reservations** | **TV: Dumplings** |
| [![Story](screenshots/story.png)](screenshots/story.png) | [![Contact](screenshots/contact.png)](screenshots/contact.png) | [![TV Noodles](screenshots/tv-noodles.png)](screenshots/tv-noodles.png) |
| **Story** | **Contact** | **TV: Noodles** |
| [![Gallery](screenshots/gallery.png)](screenshots/gallery.png) | [![Admin](screenshots/admin-dashboard.png)](screenshots/admin-dashboard.png) | [![TV Info](screenshots/tv-info.png)](screenshots/tv-info.png) |
| **Gallery** | **Admin Dashboard** | **TV: Info** |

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
| Mail | Laravel Mail (log driver by default; swap to SMTP/Mailgun/etc) |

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
| `/tv/dumplings` `/tv/noodles` `/tv/info` | — | Dedicated TV screens, responsive for 1080x1920 portrait & all devices |
| `/order/{code?}` | — | QR table ordering with session cart |
| `/cart/add` `/cart/submit` | — | Order cart API |
| `/api/menu` `/api/waiting-time` | — | JSON API |
| `/export/menu.pdf` `/export/menu.csv` `/export/orders.csv` | — | Exports |
| `/admin/*` | auth | Dashboard, menu CRUD, orders/KDS, reservations, tables, floor plans, QR codes, gallery, settings |

## QR Ordering Flow

```
Customer scans QR → /order/{code} → browse categories → tap items → review cart → enter name+phone → place order
                                                                                                      │
                                              ┌───────────────────────────────────────────────────────┘
                                              ▼
                              Order created (status: pending) → Email notification to restaurant
                              Broadcast via WebSocket → Admin KDS auto-updates
```

Each table has a unique QR code (`T1-QR` through `T12-QR`). Scanning takes the customer to a mobile-optimized ordering page with the full menu, real-time cart, and estimated wait time. Orders flow through the state machine: `pending → confirmed → preparing → ready → served → completed`.

## Order Email Notification

When a customer places an order, an email is sent to the restaurant address (configurable in admin settings). The email includes:

- Order number, customer name/phone
- Table number (if from QR code)
- Full item breakdown with quantities and prices
- Total amount
- Customer notes (allergies, special requests)

Email driver is configured in `.env` (`MAIL_MAILER`). Default is `log` (emails written to storage/logs). To send real emails, switch to `smtp`, `mailgun`, `resend`, `ses`, or `postmark` and configure credentials.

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

## Multi-Tenant

All tables scoped by `restaurant_id`. Use `php artisan fulala:new {name} {slug} {admin-email}` to spawn a tenant.

## PDF Menu

`/export/menu.pdf` generates a print-optimized A4 menu with cover page, categorized items, prices, allergens, and dietary tags.
