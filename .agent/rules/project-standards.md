# Personal Life OS — Project Standards

## Stack
- **Backend**: Laravel 11+ (PHP 8.2), SQLite
- **Frontend**: Blade + Tailwind CSS + Alpine.js
- **Auth**: Laravel Breeze (simple/blade stack)
- **Asset Build**: Vite

## Architecture Principles
- Single-user application (no multi-tenancy)
- Server-rendered Blade with Alpine.js for interactivity
- CSS custom properties (variables) for theming
- Modular widget-based Bento Grid dashboard
- Mobile-responsive design

## Directory Conventions
- Views: `resources/views/` (layouts, components, widgets, partials)
- CSS: `resources/css/app.css` (Tailwind + CSS variables)
- JS: `resources/js/app.js` (Alpine.js components)
- Uploads: `storage/app/public/appearance/` (banners, wallpapers)
- Widget Blade partials: `resources/views/widgets/`

## Database
- SQLite (`database/database.sqlite`)
- Migrations for all schema changes
- Seeders for default user, settings, and widgets

## Naming
- Models: PascalCase singular (`UserSetting`, `DashboardWidget`)
- Controllers: PascalCase with `Controller` suffix
- Views: kebab-case (`customize-studio`, `daily-cockpit`)
- Routes: kebab-case URLs, named routes
- CSS variables: `--theme-*` prefix

## Phase Plan
1. **Phase 1 (MVP)**: Auth, Theme Engine, Bento Grid, Core Widgets
2. **Phase 2**: Advanced Widgets (Finance, Health, Goals)
3. **Phase 3**: Integrations (API, Calendar sync, Notifications)
4. **Phase 4**: Analytics & Insights Dashboard
