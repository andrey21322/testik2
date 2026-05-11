.PHONY: install up down build test lint seed fresh frontend backend shell-php shell-node logs ps help

# Default target
.DEFAULT_GOAL := help

# Colors
CYAN  := \033[0;36m
GREEN := \033[0;32m
RESET := \033[0m

## ─── SETUP ───────────────────────────────────────────────────────────────────

install: ## Install all dependencies and initialize the project
	@echo "$(CYAN)Installing project...$(RESET)"
	@cp -n .env.example backend/.env || true
	@$(MAKE) up
	@$(MAKE) backend-install
	@$(MAKE) frontend-install
	@$(MAKE) key
	@$(MAKE) migrate
	@$(MAKE) seed
	@echo "$(GREEN)Installation complete! App running at http://localhost$(RESET)"

key: ## Generate Laravel application key
	docker compose exec php php artisan key:generate

## ─── DOCKER ──────────────────────────────────────────────────────────────────

up: ## Start all Docker containers
	@echo "$(CYAN)Starting containers...$(RESET)"
	docker compose up -d --remove-orphans

down: ## Stop all Docker containers
	docker compose down

build: ## Rebuild Docker images without cache
	docker compose build --no-cache

ps: ## Show running containers
	docker compose ps

logs: ## Tail logs from all containers (optional: service=php)
	docker compose logs -f $(service)

restart: ## Restart all containers
	docker compose restart

## ─── BACKEND ─────────────────────────────────────────────────────────────────

backend: ## Run artisan command (cmd="route:list")
	docker compose exec php php artisan $(cmd)

backend-install: ## Install PHP/Composer dependencies
	docker compose exec php composer install --no-interaction --prefer-dist --optimize-autoloader

backend-test: ## Run backend tests (PHPUnit/Pest)
	docker compose exec php php artisan test --parallel

backend-test-coverage: ## Run backend tests with coverage
	docker compose exec php php artisan test --coverage --min=80

backend-lint: ## Run PHP linting (Pint + PHPStan)
	docker compose exec php ./vendor/bin/pint --test
	docker compose exec php ./vendor/bin/phpstan analyse --memory-limit=512M

backend-fix: ## Auto-fix PHP code style
	docker compose exec php ./vendor/bin/pint

shell-php: ## Open shell in PHP container
	docker compose exec php bash

## ─── DATABASE ────────────────────────────────────────────────────────────────

migrate: ## Run database migrations
	docker compose exec php php artisan migrate --force

fresh: ## Drop all tables and re-run migrations with seeds
	docker compose exec php php artisan migrate:fresh --seed --force

seed: ## Run database seeders
	docker compose exec php php artisan db:seed --force

rollback: ## Rollback last migration batch
	docker compose exec php php artisan migrate:rollback

## ─── FRONTEND ────────────────────────────────────────────────────────────────

frontend: ## Start frontend dev server
	docker compose up -d node

frontend-install: ## Install Node.js dependencies
	docker compose exec node npm install

frontend-build: ## Build frontend for production
	docker compose exec node npm run build

frontend-test: ## Run frontend unit tests (Vitest)
	docker compose exec node npm run test

frontend-test-coverage: ## Run frontend tests with coverage
	docker compose exec node npm run test:coverage

frontend-lint: ## Run ESLint + TypeScript check
	docker compose exec node npm run lint
	docker compose exec node npm run typecheck

frontend-e2e: ## Run Playwright E2E tests
	docker compose exec node npm run test:e2e

shell-node: ## Open shell in Node container
	docker compose exec node sh

## ─── QUEUES & SCHEDULER ──────────────────────────────────────────────────────

queue-work: ## Process queue jobs
	docker compose exec php php artisan queue:work redis --sleep=3 --tries=3

queue-flush: ## Flush all failed queue jobs
	docker compose exec php php artisan queue:flush

schedule-run: ## Run scheduler manually
	docker compose exec php php artisan schedule:run

## ─── CACHE ───────────────────────────────────────────────────────────────────

cache-clear: ## Clear all application caches
	docker compose exec php php artisan cache:clear
	docker compose exec php php artisan config:clear
	docker compose exec php php artisan route:clear
	docker compose exec php php artisan view:clear

cache-warm: ## Warm up application caches
	docker compose exec php php artisan config:cache
	docker compose exec php php artisan route:cache
	docker compose exec php php artisan view:cache
	docker compose exec php php artisan exchange:refresh-rates

## ─── TESTING ─────────────────────────────────────────────────────────────────

test: ## Run all tests (backend + frontend)
	@$(MAKE) backend-test
	@$(MAKE) frontend-test

test-e2e: ## Run all E2E tests
	@$(MAKE) frontend-e2e

## ─── LINTING ─────────────────────────────────────────────────────────────────

lint: ## Run all linters
	@$(MAKE) backend-lint
	@$(MAKE) frontend-lint

## ─── UTILITIES ───────────────────────────────────────────────────────────────

tinker: ## Open Laravel Tinker REPL
	docker compose exec php php artisan tinker

swagger: ## Generate/refresh OpenAPI documentation
	docker compose exec php php artisan l5-swagger:generate

help: ## Show this help message
	@echo ""
	@echo "$(CYAN)Exchange Rate Monitor — Makefile$(RESET)"
	@echo ""
	@grep -E '^[a-zA-Z_-]+:.*?## .*$$' $(MAKEFILE_LIST) \
		| sort \
		| awk 'BEGIN {FS = ":.*?## "}; {printf "  $(GREEN)%-25s$(RESET) %s\n", $$1, $$2}'
	@echo ""
