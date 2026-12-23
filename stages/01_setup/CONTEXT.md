# 01_setup - Laravel, Filament, roles and routing

One job: get a running Laravel app with a Filament `/admin` panel, role-based routing, and a `UserResource`.

## Inputs

- Reference (every run): `../../docs/specs.md` (Roles & Access Control; Multi-Page Route Architecture)
- Reference (every run): `../../docs/schema.md` (`users`)
- Reference (every run): `../../_shared/project-rules.md` (rules 4 and 6)
- Reference (every run): `../../_shared/laravel-boost.md`

Do NOT load: the design mockups, other stages' contracts.

## Process

1. If an input is missing or empty, stop and say which.
2. Work the checklist in order. Tick each box only after the item is verified.
   - [x] Initialize Laravel project and configure MySQL/MariaDB. (Laravel 13 installed; `database.default` is `mysql`.)
   - [x] Install Filament (`php artisan filament:install --panels`). (Installed: `filament/filament ^5.12`, panel at `/admin`. Specs target Filament v3 — confirm the major version with the owner.)
   - [x] Update `users` migration with `role` (`admin`, `staff`, `customer`), `business_name`, `phone`, `address`, and `is_approved`. (Added in `2026_12_22_141834_add_role_fields_to_users_table`; migrated on MySQL, all 4 migrations show `Ran`.)
   - [x] Enforce panel guards: `admin` and `staff` access `/admin`; `customer` redirects to `/portal`. (`User::canAccessPanel` + `App\Http\Middleware\AuthenticatePanel`; `/portal` route arrives in stage 04.)
   - [x] Create `UserResource` in Filament for managing Staff and Grocery Store Customer accounts. (`UserPolicy` lets only admin manage users.)
3. Run `php artisan migrate` and `php artisan test --compact` from the workspace root.

## Outputs

- `database/migrations/*users*`, `app/Models/User.php`, `app/Filament/Resources/UserResource.php`, `app/Providers/Filament/AdminPanelProvider.php`, guard tests.

## Check

`php artisan test --compact` passes, and a person logs in as `admin`, `staff` and `customer` and confirms each lands on the right side (`/admin` for admin and staff, `/portal` for customer).
