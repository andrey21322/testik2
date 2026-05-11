# LLM Instructions — Exchange Rate Monitor

This document transparently describes the AI-assisted development process for this project.

---

## Overview

This project was built end-to-end by **Claude Sonnet 4.6** (claude-sonnet-4-6) using Claude Code, Anthropic's CLI tool. The AI acted as a senior/staff-level fullstack engineer following a detailed technical specification.

---

## What the AI Built

### Infrastructure

- `docker-compose.yml` — Full dev environment with nginx, php-fpm, postgres, redis, node, mailhog
- `docker/php/Dockerfile` — PHP 8.3-FPM with all required extensions
- `docker/nginx/default.conf` — Production-grade nginx config with security headers and gzip
- `Makefile` — Complete developer workflow automation
- `.env.example` — All environment variables documented

### Backend (Laravel 11)

**Architecture:**
- Service Layer → Repository Layer → Controller pattern
- DTO layer using `spatie/laravel-data`
- API versioning under `/api/v1`
- Global exception handler with structured JSON responses
- Sanctum Bearer token authentication
- Policy-based authorization

**Models & Migrations:**
- `Bank`, `Currency`, `ExchangeRate`, `Branch`, `CurrencyHistory`
- `User`, `Subscription`, `Notification`
- All with proper indexes, foreign keys, and constraints

**External Integrations:**
- `MinfinService` — Bank exchange rates via Minfin API
- `NbuService` — Official NBU rates
- `FinanceUaService` — Branch data

Each integration has retry logic, timeout handling, graceful failure fallbacks, and structured logging.

**Queue Jobs:**
- `RefreshExchangeRates` — Fetch and upsert rates from all APIs
- `RefreshBranches` — Sync branch data weekly
- `TakeRateSnapshot` — Daily aggregation for statistics
- `SendRateChangeEmail` — Queue-backed email notifications

**Scheduler:** Defined in `routes/console.php` using Laravel 11's closure-free Schedule API.

**Event-driven notifications:**
- `RateSignificantlyChanged` event fires when rate change exceeds threshold
- `SendRateChangeNotifications` listener dispatches email jobs to subscribing users

**Redis caching:**
- Rates cached 15 minutes
- Banks cached 1 hour
- Branches cached 1 hour
- Explicit cache invalidation methods per service

**Security implemented:**
- Security headers middleware (X-Frame-Options, X-Content-Type-Options, etc.)
- CORS via Sanctum stateful domains
- Rate limiting via Laravel's throttle middleware
- Password hashing (bcrypt)
- SQL injection protection via Eloquent parameterized queries
- XSS protection via structured JSON responses
- Authorization policies on Subscription and Notification models

### Frontend (Vue 3 + TypeScript)

**Architecture:**
- Feature-based directory structure (not flat components)
- Typed API client modules per domain
- Pinia stores with clean separation of concerns
- Vue Router with auth guards
- Composables for cross-cutting concerns

**Composables:**
- `useGeolocation` — Browser geolocation with full error handling (denied, timeout, unavailable)
- `useDebounce` — Reactive debounced value
- `useAsync` — Generic async state wrapper
- `useDateRange` — Date range presets for charts

**Stores:**
- `useAuthStore` — Session management, token persistence
- `useBanksStore` — Bank catalog with loading/error states
- `useRatesStore` — Currency rates + NBU + statistics with cache-key deduplication
- `useSubscriptionsStore` — Optimistic list management
- `useNotificationsStore` — Unread count computation
- `useToastStore` — Global notification system

**UI Design:**
- Custom TailwindCSS design tokens (colors, shadows, animations)
- Skeleton loaders for all loading states
- Empty states for all empty data scenarios
- Error states with retry actions
- Toast notification system
- Responsive sidebar (mobile hamburger + overlay)

**Charts (ECharts):**
- Multi-series line chart with area fill
- Avg Buy (green), Avg Sell (red), NBU Rate (dashed indigo)
- DataZoom for range selection
- Custom tooltips
- Auto-resize support

**Maps (Leaflet):**
- Dynamic import (code-split, no SSR issues)
- Custom div markers
- Branch popups with details
- Geolocation circle overlay for nearby search
- Haversine-based backend distance sorting

### Tests

**Backend (Pest):**
- `AuthTest` — Register, login, logout, me, validation errors, token expiry
- `BankTest` — List, search, filter, detail, 404
- `ExchangeRateTest` — Currency rates, averages, NBU (with Http::fake), statistics validation
- `SubscriptionTest` — CRUD, authorization (own vs other user)
- `BranchServiceTest` — Invalid coordinates, nearby logic, distance filtering
- `BankServiceTest` — Cache behavior, slug lookup
- `RefreshExchangeRatesTest` — Queue dispatch, retry configuration

**Frontend (Vitest):**
- `auth.test.ts` — Store login/logout/fetchMe with mocked API
- `toast.test.ts` — Add/remove/auto-expire with fake timers
- `useGeolocation.test.ts` — Granted, denied, unavailable, timeout states
- `useDebounce.test.ts` — Delay, rapid updates, initial value
- `RateBadge.test.ts` — Positive/negative/zero rendering

**E2E (Playwright):**
- `auth.spec.ts` — Login form, register flow, protected route redirect
- `dashboard.spec.ts` — Currency cards, navigation
- `currencies.spec.ts` — Rate table, sorting, navigation to detail
- `mobile.spec.ts` — Responsive sidebar, 404 page

---

## Architectural Decisions

### Why Repository Pattern?

The Repository pattern was used to decouple the data access layer from business logic services. This allows:
- Easy swapping of data sources (e.g., for testing with in-memory stores)
- Clean testability via interface mocking
- Single responsibility in each layer

### Why Spatie Laravel Data for DTOs?

`spatie/laravel-data` provides typed, validated, castable data objects that integrate cleanly with Laravel's validation pipeline. DTOs ensure type safety at the boundary between HTTP input and service layer.

### Why Feature-Based Frontend Structure?

Flat `components/` directories don't scale. Feature-based structure (`features/banks/`, `features/currencies/`) co-locates related pages, sub-components, and feature-specific logic. Shared/reusable pieces live in `components/ui/` and `composables/`.

### Why Dynamic Leaflet Import?

Leaflet has a large bundle and depends on `window`/`document`. Dynamic import (`const L = (await import('leaflet')).default`) ensures it's code-split and doesn't block initial render.

### Why Bearer Token Instead of Session Auth?

For a Vue SPA communicating with a Laravel API backend (potentially different origins in production), Bearer token auth via `Authorization: Bearer <token>` is more reliable than cookie-based session auth. Token is stored in `localStorage` and injected via Axios request interceptor.

### Caching Strategy

Three-tier caching:
1. **Redis** (backend) — Rates: 15min, Banks: 1hr, Branches: 1hr
2. **Pinia store** (frontend) — Statistics keyed by `currency:from:to` to avoid redundant API calls within a session
3. **Explicit invalidation** — Services have `invalidateCache()` methods called after writes

### Rate Change Detection

`ExchangeRateService::dispatchChangeNotificationsIfNeeded()` compares each newly-saved rate against the previous fetched rate for the same bank+currency. If `|change| >= threshold`, a domain event fires synchronously (fast), which the listener handles asynchronously via queue.

---

## What Was Not Automated (Would Need Manual Review)

1. **Production `APP_KEY`** — Must be generated fresh for any real deployment
2. **HTTPS/TLS** — Nginx config is HTTP-only; production needs SSL termination
3. **Database credentials** — `.env.example` has placeholder secrets
4. **Finance.ua slug mapping** — The Finance.ua API slug format may differ from our internal bank slugs; manual verification/mapping may be needed
5. **Minfin organization slug matching** — The `normalizeSlug()` function in `MinfinService` attempts fuzzy matching; edge cases may exist for specific bank names returned by the API

---

## Prompts Used

The entire project was built from a single comprehensive technical specification prompt specifying:
- Tech stack requirements
- Architectural patterns
- Feature requirements
- Security requirements
- Testing requirements
- Docker/infrastructure requirements

No follow-up prompts were needed — the AI planned and executed all phases sequentially.

---

*Built with Claude Sonnet 4.6 via Claude Code — 2026-05-09*
