# Exchange Rate Monitor

A production-grade fintech web application for monitoring Ukrainian bank exchange rates in real time.

![Dashboard](docs/screenshots/dashboard-placeholder.png)

---

## Tech Stack

| Layer      | Technology                                   |
|------------|----------------------------------------------|
| Backend    | Laravel 11 + PHP 8.3                         |
| Frontend   | Vue 3 + TypeScript + Vite                    |
| State      | Pinia                                        |
| Routing    | Vue Router 4                                 |
| HTTP       | Axios                                        |
| Styling    | TailwindCSS                                  |
| Charts     | ECharts + vue-echarts                        |
| Maps       | Leaflet                                      |
| Auth       | Laravel Sanctum (Bearer token)               |
| Database   | PostgreSQL 16                                |
| Cache      | Redis 7                                      |
| Queue      | Laravel Queue + Redis                        |
| Mail       | Laravel Mail + Mailhog (dev)                 |
| Testing BE | Pest 3 + PHPUnit 11                          |
| Testing FE | Vitest + Testing Library                     |
| E2E        | Playwright                                   |
| CI infra   | Docker Compose + Makefile                    |
| API Docs   | OpenAPI / Swagger (L5-Swagger)               |

---

## Architecture

```
frontv2/
├── backend/           Laravel 11 API
│   ├── app/
│   │   ├── Console/Commands/        Artisan commands
│   │   ├── Data/                    Typed DTOs (spatie/laravel-data)
│   │   ├── Events/                  Domain events
│   │   ├── Exceptions/              Global exception handler
│   │   ├── Http/
│   │   │   ├── Controllers/Api/V1/  Versioned API controllers
│   │   │   ├── Middleware/          Security headers, etc.
│   │   │   ├── Requests/            Form request validation
│   │   │   └── Resources/           API response transformers
│   │   ├── Jobs/                    Async queue jobs
│   │   ├── Listeners/               Event listeners
│   │   ├── Mail/                    Email notifications
│   │   ├── Models/                  Eloquent models
│   │   ├── Policies/                Authorization policies
│   │   ├── Providers/               Service providers
│   │   ├── Repositories/            Repository pattern (interface + impl)
│   │   ├── Services/                Business logic services
│   │   │   └── Integrations/        External API clients
│   │   └── Support/Enums/           Domain enums
│   ├── database/
│   │   ├── factories/               Model factories for testing
│   │   ├── migrations/              Schema migrations
│   │   └── seeders/                 Data seeders
│   └── tests/
│       ├── Feature/Api/             HTTP endpoint tests
│       ├── Feature/Jobs/            Queue job tests
│       └── Unit/Services/           Service unit tests
│
├── frontend/          Vue 3 SPA
│   └── src/
│       ├── api/                     Typed API client modules
│       ├── assets/                  Global CSS (Tailwind)
│       ├── __tests__/               Unit & component tests
│       ├── components/
│       │   ├── layout/              AppLayout, AppSidebar, AppHeader
│       │   └── ui/                  Reusable UI atoms
│       ├── composables/             useGeolocation, useDebounce, useAsync, useDateRange
│       ├── features/                Feature-based page modules
│       │   ├── auth/                Login, Register
│       │   ├── banks/               Bank catalog & detail
│       │   ├── branches/            Geolocation branch map
│       │   ├── currencies/          Rate table & statistics chart
│       │   ├── dashboard/           Overview
│       │   ├── notifications/       Rate alert history
│       │   ├── profile/             Account settings
│       │   └── subscriptions/       Alert subscription management
│       ├── router/                  Vue Router + route guards
│       ├── stores/                  Pinia stores (auth, banks, rates, subscriptions, notifications, toast)
│       └── types/                   Shared TypeScript type definitions
│
├── docker/            Docker service configs
│   ├── nginx/         Nginx site config
│   ├── php/           PHP-FPM Dockerfile + php.ini
│   ├── node/          Node.js Dockerfile
│   └── postgres/      Init SQL
│
├── docs/              Documentation & screenshots
├── docker-compose.yml Full dev environment
├── Makefile           Developer convenience commands
└── .env.example       Environment template
```

---

## Quick Start

### Prerequisites

- Docker Desktop (or Docker Engine + Compose)
- Make

### 1. Clone & configure

```bash
git clone <repository-url> exchange-monitor
cd exchange-monitor
cp .env.example .env
```

Edit `.env` if needed (defaults work out of the box).

### 2. Install & run

```bash
make install
```

This single command:
- Starts all Docker containers
- Installs Composer dependencies
- Generates Laravel app key
- Runs all migrations
- Seeds the database (5 banks, 5 currencies, 90 days of history)
- Installs npm dependencies

### 3. Access the application

| Service     | URL                        |
|-------------|----------------------------|
| Frontend    | http://localhost:5173       |
| Backend API | http://localhost/api/v1     |
| Mailhog     | http://localhost:8025       |
| Swagger     | http://localhost/api/docs   |

### Demo credentials

```
Email:    demo@exchange.local
Password: password
```

---

## Makefile Commands

```bash
make help              # Show all available commands

# Setup
make install           # Full installation
make up                # Start containers
make down              # Stop containers
make fresh             # Reset DB + re-seed

# Development
make backend           # Run artisan: make backend cmd="route:list"
make shell-php         # PHP container shell
make shell-node        # Node container shell
make logs              # Tail all container logs

# Testing
make test              # Run all tests (backend + frontend)
make backend-test      # Pest/PHPUnit tests
make frontend-test     # Vitest unit tests
make test-e2e          # Playwright E2E tests

# Quality
make lint              # Run all linters
make backend-lint      # Pint + PHPStan
make frontend-lint     # ESLint + TypeScript

# Cache
make cache-clear       # Clear all caches
make cache-warm        # Warm application caches

# Data
make seed              # Run database seeders
make migrate           # Run pending migrations
```

---

## API Endpoints

Base URL: `http://localhost/api/v1`

### Authentication

| Method | Endpoint            | Auth | Description           |
|--------|---------------------|------|-----------------------|
| POST   | /auth/register      | —    | Register new user     |
| POST   | /auth/login         | —    | Get access token      |
| POST   | /auth/logout        | ✓    | Revoke token          |
| GET    | /auth/me            | ✓    | Get current user      |
| PUT    | /auth/profile       | ✓    | Update profile        |

### Banks

| Method | Endpoint               | Auth | Description           |
|--------|------------------------|------|-----------------------|
| GET    | /banks                 | —    | List banks (paginated)|
| GET    | /banks/{slug}          | —    | Bank detail + rates   |
| GET    | /banks/{slug}/branches | —    | Bank branches         |
| GET    | /banks/{slug}/rates    | —    | Current rates         |

### Exchange Rates

| Method | Endpoint                       | Auth | Description           |
|--------|--------------------------------|------|-----------------------|
| GET    | /rates                         | —    | All rates (filtered)  |
| GET    | /rates/{currency}              | —    | Rates for currency    |
| GET    | /rates/{currency}/average      | —    | Average buy/sell      |
| GET    | /rates/{currency}/statistics   | —    | Historical stats      |
| GET    | /rates/nbu                     | —    | Official NBU rates    |

### Branches

| Method | Endpoint         | Auth | Description             |
|--------|------------------|------|-------------------------|
| GET    | /branches/nearby | —    | Nearest branches (geo)  |

### Subscriptions

| Method | Endpoint             | Auth | Description              |
|--------|----------------------|------|--------------------------|
| GET    | /subscriptions       | ✓    | User subscriptions       |
| POST   | /subscriptions       | ✓    | Create subscription      |
| PUT    | /subscriptions/{id}  | ✓    | Update subscription      |
| DELETE | /subscriptions/{id}  | ✓    | Delete subscription      |

### Notifications

| Method | Endpoint                    | Auth | Description          |
|--------|-----------------------------|------|----------------------|
| GET    | /notifications              | ✓    | Notification list    |
| POST   | /notifications/{id}/read    | ✓    | Mark as read         |
| POST   | /notifications/read-all     | ✓    | Mark all as read     |

Full OpenAPI spec: `http://localhost/api/docs`

---

## Environment Variables

See `.env.example` for all available variables.

Key variables:

```env
# External APIs
MINFIN_API_BASE_URL=https://minfin.com.ua/api/currency
NBU_API_BASE_URL=https://bank.gov.ua/NBUStatService/v1/statdirectory
FINANCE_UA_API_BASE_URL=https://finance.ua

# Cache TTLs (seconds)
RATES_CACHE_TTL=900        # 15 minutes
BANKS_CACHE_TTL=3600       # 1 hour
BRANCHES_CACHE_TTL=3600    # 1 hour

# Notification threshold
RATE_CHANGE_THRESHOLD=5.0  # Alert when rate changes ≥5%
```

---

## Data Refresh Schedule

| Job                   | Schedule        | Description                         |
|-----------------------|-----------------|-------------------------------------|
| RefreshExchangeRates  | Every 15 min    | Fetch latest rates from Minfin      |
| TakeRateSnapshot      | Daily 23:55     | Aggregate daily statistics          |
| RefreshBranches       | Weekly          | Update branch data from Finance.ua  |

---

## Supported Currencies

| Code | Name           | Symbol |
|------|----------------|--------|
| USD  | US Dollar      | $      |
| EUR  | Euro           | €      |
| GBP  | British Pound  | £      |
| CHF  | Swiss Franc    | Fr     |
| PLN  | Polish Zloty   | zł     |

---

## Supported Banks

- PrivatBank
- Monobank
- Ощадбанк (Oschadbank)
- ПУМБ (PUMB)
- Райффайзен Банк (Raiffeisen Bank)

---

## Troubleshooting

**Containers won't start**
```bash
make down
docker system prune -f
make up
```

**Database connection refused**
```bash
docker compose logs postgres  # Check postgres health
make fresh                    # Re-initialize DB
```

**Frontend not loading**
```bash
docker compose logs node
make shell-node
npm install
```

**Redis connection error**
```bash
docker compose logs redis
# Verify REDIS_PASSWORD in .env matches docker-compose.yml
```

**Rates not updating**
```bash
make backend cmd="exchange:refresh-rates"
docker compose logs queue
docker compose logs scheduler
```

**Port conflicts**
Edit `.env` to change `NGINX_PORT`, `VITE_PORT`, `MAILHOG_HTTP_PORT`, etc.
