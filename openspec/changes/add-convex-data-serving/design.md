## Context
Current architecture serves all data via Laravel Eloquent → Inertia SSR → Svelte hydration. Real-time updates flow through Reverb WebSocket. To incrementally adopt Convex for public read paths, we need an abstraction layer that routes data requests based on a feature flag.

## Goals
- Feature flag in `.env` controls data source at deploy time
- JS/TS facade abstracts data source selection from components
- Convex adapter is a deployable stub until Convex project is live
- `/menu` route serves the public menu via Convex when flag is on
- Zero regression when flag is off (Laravel-only mode)

## Non-Goals
- Admin CRUD writes do NOT switch to Convex in this increment
- Auth stays on Laravel session-based system
- No PHP-side Convex client (frontend-only data switching)

## Decisions
| Decision | Choice | Rationale |
|----------|--------|-----------|
| Flag location | `.env` | Deploy-time toggle, visible at a glance |
| Frontend data routing | `data-service.ts` facade | Components never import Convex directly; single import point |
| Flag exposure | Inertia shared props | Available on every page load, no extra HTTP call |
| Convex adapter | Stub with descriptive error | Not deployed yet; error tells developer what to set up |
| Public nav admin link | Conditional on `auth.user` | Visible only when logged in; no separate subdomain needed |

## Architecture

```
.env: CONVEX_ENABLED=false
         │
         ▼
   config/convex.php ──► HandleInertiaRequests ──► Inertia props
                                                         │
                                                         ▼
   Svelte Component ──► data-service.ts ──► data-source adapter
                                               ├── laravel.ts (axios/API)
                                               └── convex.ts  (convex client stub)
```

## Risks
- Convex adapter stub will throw if flag is toggled on without Convex deployment
- Public nav admin link is purely cosmetic auth check; does not gate access

## Migration Plan
1. Deploy with `CONVEX_ENABLED=false` — zero change to existing behavior
2. Set up Convex project, deploy schema
3. Deploy with `CONVEX_ENABLED=true` — public reads route to Convex
4. Iteratively move more data paths to Convex
