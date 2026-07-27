.PHONY: up down phpstan php-cs-fixer

phpstan:
	composer run phpstan

php-cs-fixer:
	composer run php-cs-fixer

up:
	sail up

down:
	sail down
