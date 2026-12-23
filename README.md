# Ago & Mariz Homemade Products — Inventory & Sales Performance Analysis System

A web system for **Ago & Mariz Homemade Products**, a food manufacturer in Dasmariñas, Cavite that sells homemade meat products (Longganisa, Pork Tocino, Beef Tapa, Siomai) in bulk to local grocery stores.

The system handles two main jobs:

- **Inventory with expiry tracking** — finished products are tracked by dated batches, using FEFO (First Expired, First Out) to pick and deduct stock.
- **Multi-channel bulk ordering** — grocery store customers order through a web portal, while staff encode walk-in, Messenger, and phone orders in one admin workspace.

## Features

### Built

- Product and batch inventory with expiry status badges (Active, Expiring Soon, Expired, Depleted).
- FEFO picking preview and FEFO stock deduction in a single service.
- Customer portal (`/portal`):
  - Catalog of products with live fresh stock and order submission.
  - Order history with filters.
  - Edit items and reschedule a pending order.
  - Cancel a pending order.
  - Printable order slip / receipt.
- Customer registration and login, with role-based redirect to `/portal` or `/admin`.

### In progress / planned

- Staff and admin order workspace: multi-channel order intake, FEFO picking guide, fulfilment, reschedule, cancel, and void.
- Admin-only analytics and SMA sales projection pages (dummy data for now).
- Ingredient (raw material) tracking with recipes and production capacity (planned — not yet in the docs or code).

See [`docs/specs.md`](docs/specs.md) for the full requirements and [`stages/`](stages) for the build plan.

## Tech Stack

- **Laravel 13** (PHP 8.3+)
- **Filament 5** for the admin/staff panel (`/admin`)
- **Livewire 4** + **Tailwind CSS 4** for the customer portal (`/portal`)
- **MySQL / MariaDB** (SQLite in-memory for tests)
- **Vite 8** for frontend assets

## Roles

| Role | Access | Can do |
|---|---|---|
| Customer | `/portal` | Order products, edit/reschedule/cancel own pending orders, view receipts |
| Staff | `/admin` | Encode orders, view FEFO picking guide, fulfil pending orders, reschedule/cancel pending orders, view batches read-only |
| Admin | `/admin` | Everything, including editing product prices, batch expiry dates, voiding completed sales, and managing users |

## Getting Started

1. Install PHP and Composer dependencies:
   ```bash
   composer install
   ```
2. Create the environment file and app key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
3. Set your database details in `.env` (default is MySQL). Create the database, then run:
   ```bash
   php artisan migrate
   php artisan db:seed
   ```
4. Install and build frontend assets:
   ```bash
   npm install
   npm run build
   ```
5. Start the app:
   ```bash
   php artisan serve
   ```

Then open:

- Customer portal: `http://localhost:8000/portal`
- Admin / staff panel: `http://localhost:8000/admin`

## Testing

```bash
php artisan test --compact
```

Tests use an in-memory SQLite database (see `phpunit.xml`), so they do not touch your MySQL data.

## Project Structure

- `app/Services/FefoSalesService.php` — the only place that holds FEFO logic: stock checks, picking preview, order fulfilment, rescheduling, cancellation, and order editing.
- `app/Filament/` — admin/staff panel resources and pages.
- `app/Livewire/` — customer portal components.
- `app/Policies/` — role-based access rules.
- `docs/` — requirements (`specs.md`), data model (`schema.md`), and UI design docs.
- `stages/` — milestone build plan, one folder per stage.
- `_shared/project-rules.md` — project rules for contributors and AI agents.

## License

This is an academic capstone project. All rights reserved by the project owners.
