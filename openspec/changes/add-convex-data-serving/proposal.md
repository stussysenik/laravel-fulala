# Change: Add Convex data serving with feature flag

## Why
Enable incremental migration from Laravel-only data serving to Convex-powered real-time data. A `CONVEX_ENABLED` feature flag lets the team toggle data sources at deploy time and build JS/TS-first Convex integrations without disrupting existing flows.

## What Changes
- Add `CONVEX_ENABLED` env flag + `config/convex.php` config
- Share flag to frontend via Inertia shared data
- Create `data-service.ts` JS/TS facade that routes calls to Laravel or Convex
- Create `data-sources/laravel.ts` and `data-sources/convex.ts` adapters
- Update Menu.svelte and WaitingTime.svelte to use data-service
- Show Admin link in public nav when user is authenticated
- Wire data-service into app.js for real-time flag detection

## Impact
- Affected specs: convex-data-serving
- Affected code: config/, resources/js/lib/, resources/js/app.js, routes/web.php, app/Http/Middleware/HandleInertiaRequests.php, resources/js/Pages/ (Menu, Admin/Dashboard), resources/js/Components/WaitingTime.svelte
