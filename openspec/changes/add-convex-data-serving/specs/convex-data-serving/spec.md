# Convex Data Serving

## ADDED Requirements

### Requirement: Feature Flag Controls Data Source
The application SHALL read `CONVEX_ENABLED` from `.env` to determine the active data source for public read operations.

#### Scenario: Flag is false (default)
- **GIVEN** the application is deployed with `CONVEX_ENABLED=false`
- **WHEN** any page loads or any data fetch occurs
- **THEN** all data SHALL be served from the Laravel backend (existing behavior)

#### Scenario: Flag is true
- **GIVEN** the application is deployed with `CONVEX_ENABLED=true`
- **WHEN** a public read operation occurs (menu, waiting time)
- **THEN** the data SHALL be fetched from Convex via the `convex` adapter

### Requirement: JS/TS Data Service Facade
The application SHALL provide a `data-service.ts` module that all Svelte components import for data operations.

#### Scenario: Component uses getMenu()
- **GIVEN** a Svelte component needs menu data
- **WHEN** it calls `getMenu()` from `data-service.ts`
- **THEN** the facade SHALL route the call to the active data source based on the feature flag

### Requirement: Authenticated Admin Link in Nav
When a user is authenticated, the application SHALL show an Admin link in the public navigation.

#### Scenario: User is logged in
- **GIVEN** a user with a valid session
- **WHEN** they browse any public page
- **THEN** the nav bar SHALL display an "Admin" link instead of "Sign In"
- **AND** clicking it SHALL take them to `/admin`

### Requirement: Real-Time Data Serving
When `CONVEX_ENABLED=true`, the application SHALL serve real-time menu updates through Convex's reactivity model.

#### Scenario: Menu item updated in admin
- **GIVEN** `CONVEX_ENABLED=true`
- **WHEN** an admin updates a menu item
- **THEN** the public menu SHALL reflect the change via Convex's real-time subscription
- **AND** the existing Reverb broadcast SHALL continue for order updates
