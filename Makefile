COMPOSE ?= podman compose
COMPOSER ?= composer
PNPM ?= pnpm


# Setup
.PHONY: setup install
setup: install build seed

install:
	$(COMPOSER) install
	$(PNPM) install --frozen-lockfile


# Containers
.PHONY: build up down shell
build:
	$(COMPOSE) build

up:
	$(COMPOSE) up

down:
	$(COMPOSE) down

shell:
	$(COMPOSE) run --rm app bash


# Database
.PHONY: migrate seed fresh
migrate:
	$(COMPOSE) run --rm app php artisan migrate

seed: migrate
	$(COMPOSE) run --rm app php artisan db:seed

fresh:
	$(COMPOSE) run --rm app php artisan migrate:fresh --seed


# Frontend
.PHONY: frontend frontend-stop
frontend: frontend-stop
	$(PNPM) dev

frontend-stop:
	fuser -k 5173/tcp || exit 0


# Verification
.PHONY: check test phpstan php-cs-fixer typecheck
check:
	$(COMPOSER) run test
	$(COMPOSER) run phpstan
	$(COMPOSER) run php-cs-fixer:check
	$(PNPM) check

test:
	$(COMPOSER) run test

phpstan:
	$(COMPOSER) run phpstan

php-cs-fixer:
	$(COMPOSER) run php-cs-fixer

typecheck:
	$(PNPM) typecheck
