COMPOSE ?= podman compose

.PHONY: up down build shell phpstan php-cs-fixer migrate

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

frontend:
	pnpm dev
