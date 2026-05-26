# FULALA

## Purpose
Restaurant management platform for dumpling and noodle restaurants. Public website, QR table ordering, live in-restaurant TV displays, full admin dashboard.

## Tech Stack
- **Backend**: Laravel 13 / PHP 8.3
- **Frontend**: Svelte 5 + Inertia.js 2.0
- **Build**: Vite 8 + UnoCSS
- **Real-time**: Laravel Reverb + MessagePack
- **State Machines**: XState 5
- **Database**: SQLite (default)
- **Auth**: Session-based

## Project Conventions
- **Code Style**: Svelte 5 runes ($state, $effect, $props), TypeScript strict, PHP strict types
- **Architecture**: Inertia-driven SPA with server-side rendering fallback
- **Testing**: PHPUnit 12
- **Git Conventions**: Conventional commits (feat:, fix:, docs:, refactor:)

## Domain Context
Multi-tenant restaurant platform. All data scoped by restaurant_id. Real-time broadcasts via Reverb WebSocket with MessagePack encoding. State machines govern Order/Reservation/Table workflows.

## Feature Flag Conventions
- Feature flags live in `.env` as `FEATURE_FLAG_NAME=true/false`
- Config files in `config/` read from `.env` and provide defaults
- Flags are shared to frontend via `HandleInertiaRequests` middleware
- Frontend checks flags via `data-service.ts` facade
