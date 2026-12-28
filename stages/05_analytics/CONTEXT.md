# 05_analytics - dashboard, dummy analytics and seeders

One job: add the shared Filament dashboard, the two Admin-only placeholder pages with dummy data, and the demo seeder.

## Inputs

- Working (from stages 01-04): `../../app/Filament/`, `../../database/migrations/`
- Reference (every run): `../../docs/specs.md` (section 4 Deferred Features; Part B routes 5, 10, 11 and 12)
- Reference (every run): `../../docs/schema.md` (all tables, for the seeder)
- Reference (every run): `../../docs/design/admin-dashboard.md`
- Reference (every run): `../../_shared/project-rules.md` (rules 1 and 4)
- Example (optional): `../../docs/design/mockups/` — `admin-owner-executive-dashboard.html`, `admin-sales-performance-sma-projections.html`

Do NOT load: the customer portal design, the staff design brief, other stages' contracts.

## Process

1. If an input is missing or empty, stop and say which.
2. Work the checklist in order. Tick each box only after the item is verified.
   - [x] Build Filament Dashboard KPI widgets populated with static dummy data arrays. (`DashboardStats`, `SalesPerformanceChart`, `ExpiringBatches` + `App\Support\DummyAnalytics`; role-appropriate KPIs: staff do not see financial KPI.)
   - [x] Build Admin-only custom pages `/admin/analytics` and `/admin/projections` populated with static dummy data arrays. Do NOT build real SQL aggregations or the SMA algorithm yet (project rule 1). (`Analytics`, `Projections` pages + views use hardcoded arrays only.)
   - [x] Create `DatabaseSeeder` with sample grocery store buyers, staff accounts, products, and multi-expiry batches. (Idempotent `updateOrCreate`; admin/staff/staff2/customer demo accounts with password `password123`; calls `InventorySeeder`.)
   - [x] Block Staff from the analytics and projections pages and from Users management; gate both through Policies. (`ReportPolicy` registered as Gates `view-analytics` and `view-projections`; `UserPolicy` already admin-only. Verified by `tests/Feature/AnalyticsAccessTest.php`.)
3. Run `php artisan migrate --seed` and `php artisan test --compact` from the workspace root.

## Outputs

- `app/Filament/Widgets/*`, `app/Filament/Pages/Analytics.php`, `app/Filament/Pages/Projections.php`, `database/seeders/DatabaseSeeder.php`, policies, tests.

## Check

`php artisan test --compact` passes. A person logs in as Staff and confirms `/admin/analytics`, `/admin/projections` and `/admin/users` are denied, then as Admin sees all three pages with dummy data and the seeded demo records.
