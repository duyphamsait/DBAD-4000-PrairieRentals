# PrairieRentals

PrairieRentals is a Canadian vehicle rental web application built for customers and rental operations teams. It provides a public vehicle-browsing experience and role-based portals for Client, Yard, Office, and Admin workflows.

## Features

- Search, filter, compare, and view rental vehicles.
- Client account pages for bookings, reservations, rentals, and return summaries.
- Yard workflows for vehicle returns, inspections, damage evidence, and reinspection.
- Office tools for reservations, returns, fleet, customers, and operational activity.
- Shared responsive interface with Light, Dark, and System themes.
- Demo mode with fictional data; PostgreSQL mode is read-only for supported data.

This is an academic demonstration. Payments and emails are simulated; do not enter real payment information.

## Technology

Laravel 13, PHP 8.3+, Blade, Vite, Tailwind CSS 4, Alpine.js, Lucide, and PostgreSQL-compatible data access. The application uses Laravel web routes and server-rendered views.

## Run locally

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
php artisan serve
```

Open <http://127.0.0.1:8000>. The example environment uses `DATA_MODE=demo` and SQLite for local development. Demo account credentials are configured in `.env.example` and shown on the sign-in screens. Keep demo mode enabled unless you have configured an authorized read-only PostgreSQL connection.

## Useful commands

```bash
php artisan test
npm run tokens:check
npm run lint:php
npm run lint:js
npm run test:e2e
```

See `docs/DEMO_GUIDE.md` for demo workflows and `docs/ARCHITECTURE.md`, `docs/DESIGN_SYSTEM.md`, and `docs/DATABASE_MAPPING.md` for implementation details.
