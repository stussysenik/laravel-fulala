## Config & Flag
- [x] Create `config/convex.php` with `enabled` key reading from `CONVEX_ENABLED` env
- [x] Add `CONVEX_ENABLED=false` to `.env`
- [ ] Add `CONVEX_ENABLED` to `.env.example`

## Middleware
- [x] Share `convex.enabled` to frontend via `HandleInertiaRequests`

## JS Data Service Layer
- [x] Create `resources/js/lib/data-sources/types.ts` with shared types
- [x] Create `resources/js/lib/data-sources/laravel.ts` — Laravel API adapter
- [x] Create `resources/js/lib/data-sources/convex.ts` — Convex adapter stub
- [x] Create `resources/js/lib/data-service.ts` — facade with getMenu(), getWaitingTime(), isConvexEnabled()

## App Wiring
- [x] Wire data-service into `app.js` — detect flag from Inertia props

## Routes
- [x] Remove `menu.fulala.cz` subdomain — use `/menu` directly

## Component Updates
- [x] Update `Nav.svelte` to show Admin link when `auth.user` exists
- [x] Pass `auth` prop from all public pages to Nav
- [x] Update `WaitingTime.svelte` to use data-service
- [x] Update `Menu.svelte` to pass auth to Nav

## Verification
- [x] Run `npm run build` — no type/lint errors
- [x] Run `php artisan route:list` — no subdomain routes, clean
- [x] Admin login flow works end-to-end
