COMPOSE ?= podman compose

.PHONY: up down build shell phpstan php-cs-fixer migrate seed fresh

phpstan:
	composer run phpstan

php-cs-fixer:
	composer run php-cs-fixer

build:
	$(COMPOSE) build

up:
	$(COMPOSE) up

down:
	$(COMPOSE) down

shell:
	$(COMPOSE) run --rm app bash

migrate:
	$(COMPOSE) run --rm app php artisan migrate

seed: migrate
	$(COMPOSE) run --rm app php artisan db:seed

fresh:
	$(COMPOSE) run --rm app php artisan migrate:fresh --seed

frontend-stop:
	fuser -k 5173/tcp || exit 0

frontend: frontend-stop
	pnpm dev

typecheck:
	pnpm typecheck
