# FULALA

Restaurant management platform for dumpling & noodle restaurants. Public menu browsing, QR-code table ordering, live in-restaurant display boards, and a full admin dashboard — all with real-time WebSocket updates.

## Stack

| Layer | Tech |
|---|---|
| Backend | Laravel 13 (PHP 8.3+) |
| Frontend | Svelte 5 + Inertia.js 2.0 |
| CSS | Tailwind CSS v4 |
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

## Architecture

### Data Flow

```
Browser (Svelte) ──Inertia──> Laravel Controller ──Eloquent──> SQLite
       │                                 │
       │                         Broadcast Event
       │                                 │
       └──WebSocket (Reverb)◄──MessagePack◄──┘
```

### Layered Architecture (from outside in)

```
┌────────────────────────────────────────────┐
│  Presentation Layer                        │
│  resources/js/Pages/   (Svelte components) │
│  resources/views/      (Blade shell)       │
└──────────────┬─────────────────────────────┘
               │ Inertia props
┌──────────────▼─────────────────────────────┐
│  HTTP / Transport Layer                    │
│  Controllers               routes/web.php  │
│  AdminController           /admin/*        │
│  PublicController          / (public)      │
│  LiveMenuController        /live-menu/*    │
│  ExportController          /export/*       │
│  Events → Reverb           WebSocket       │
└──────────────┬─────────────────────────────┘
               │ Eloquent
┌──────────────▼─────────────────────────────┐
│  Domain Layer                              │
│  Models/             StateMachine/         │
│  Eloquent ORM        Deterministic State   │
│  + relationships     Automaton (DSA)       │
└──────────────┬─────────────────────────────┘
               │ PDO
┌──────────────▼─────────────────────────────┐
│  Persistence                               │
│  SQLite  (migrations/, factories/, seed/)  │
└────────────────────────────────────────────┘
```

### Models & Relationships

```
Restaurant (tenant root — one-to-many with everything)
  ├── Category ──< MenuItem
  │                    ↑
  ├── Order ──< OrderItem ──belongs to─────┘
  │    └── belongs to ──> RestaurantTable ──belongs to──> FloorPlan
  ├── RestaurantTable ──< Order, Reservation, QrCode
  ├── Reservation ──belongs to──> RestaurantTable
  ├── Media ──< GalleryItem
  ├── Setting (key-value)
  ├── DisplayLayout
  └── EventPackage
```

User is standalone (role: `owner` | `manager` | `staff`), not scoped to restaurant.

### State Machines

The `StateMachine\StateMachine` class implements a **Deterministic State Automaton (DSA)** — a pure functional pattern with no side effects. Three workflows are predefined:

| Workflow | States |
|---|---|
| `OrderWorkflow` | pending → confirmed → preparing → ready → served → completed / cancelled |
| `ReservationWorkflow` | pending → confirmed → seated → completed / cancelled / no_show |
| `TableWorkflow` | available ↔ occupied ↔ cleaning, reserved ↔ occupied |

Each is a static factory returning a transition table: `(from, event) → next_state | null`. Invalid transitions return `null`.

### Real-Time Broadcasting

Two broadcast events power live updates across all connected displays:

| Event | Channel | Trigger | Payload |
|---|---|---|---|
| `MenuUpdated` | `menu` (public) | Any menu CRUD | `{a, d}` — action + item data |
| `OrderUpdated` | `orders` (public) | New order submitted | `{i, n, s, t}` — id, number, status, table |

Payloads are **MessagePack-encoded** then base64-packed into a `_mp` field — far more compact than JSON for real-time use. On the frontend, `laravel-echo` decodes the payload and dispatches DOM `CustomEvent`s (`fulala:menu-updated`, `fulala:order-updated`) so Svelte components can react without direct WebSocket coupling.

### Session-Based Ordering

QR-code ordering uses a session UUID cookie (`fulala_session`) for anonymous carts. No auth required. Cart lives server-side in the session; on submit, it transitions from `active` to `pending` as a new `Order`.

### Routing

| Prefix | Auth | Purpose |
|---|---|---|
| `/` | No | Public website: home, menu, story, contact, gallery, reservations |
| `/live-menu/*`, `/tv/*`, `/order/*` | No | In-restaurant live displays and QR ordering |
| `/api/menu` | No | JSON API for programmatic menu consumption |
| `/export/*` | No | PDF/CSV menu and order exports |
| `/admin/*` | Yes | Dashboard + full CRUD for all resources |

### Key Design Decisions

- **Svelte over React/Vue** for Inertia frontend — smaller bundle, no virtual DOM overhead on live displays
- **No service/repository layer** — deliberate KISS: all business logic in controllers. The StateMachine is the only extracted domain logic.
- **Multi-restaurant tenancy** via `restaurant_id` FK on all domain tables; `php artisan fulala:new` spawns tenant + defaults
- **MessagePack** instead of JSON over WebSockets for minimal wire size on high-frequency menu updates
- **CustomEvent bridge** decouples WebSocket layer from Svelte components
