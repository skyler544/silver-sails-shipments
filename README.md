# Silver Sails Shipments

![Silver Sails Shipments logo](resources/images/silver-sails-logo-big-airship-version.png)

A shipping tracker with a twist: all the couriers operate airships. The app is concentrated on idiomatic demonstration of the tech stack and layered monolith architecture.

---

## Tech Stack
- PostgreSQL
- PHP 8.4
- Laravel 13
- Inertia.js 3
- Vue 3
- Vite 8

## Setup
- Pull the repo
- Run `make setup`

## Usage
- Run `make up`
- Run `make frontend`

Navigate to `http://localhost:8000` for tracking and `http://localhost:8000/admin` for management.

There is a single authenticated user, seeded in `AdminSeeder`. This user has access to the admin area, while all other users are unauthenticated guests who enter the app with a universally unique tracking number for their shipment.

## Verification
- Run `make check`
