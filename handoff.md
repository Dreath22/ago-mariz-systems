# Handoff — Ago & Mariz Capstone Project

Last update: December 28, 2026
Branch: `chore/setup-pr-guardrails` (tracks `origin/chore/setup-pr-guardrails`)
`main` is still at `e4f8446` (README commit). The stage work is on the feature branch, not merged to `main` yet.

## What is done

| Stage | Status | Notes |
| --- | --- | --- |
| 01 setup | Done, ticked | Laravel 13, Filament v5, MySQL, roles, policies, layouts, auth. |
| 02 inventory | Done, ticked | Products, batches, expiry, no `stock` column on products. |
| 03 FEFO engine | Done, ticked | `FefoSalesService`, `SaleResource`, tabs, actions, FEFO picking guide, staff intake. |
| 04 portal | Code done, **boxes not ticked** | Four customer pages exist and tests passed. Manual mobile visual check is still missing. |
| 05 analytics | Done, ticked | Dummy data only (`App\Support\DummyAnalytics`). Dashboard, Analytics, Projections pages. |
| Materials / ingredients | **Waiting for your approval** | Design proposed but no docs, schema, or code changed yet. |

### New in this session

- Branded staff/admin sign-in page at `/admin/login`: `app/Filament/Pages/AdminLogin.php` and `resources/views/filament/auth/admin-login.blade.php`. It has a split layout: dark green "Operations Desk" brand panel and the Filament login form. It also links to the customer portal login.
- Panel branding in `app/Providers/Filament/AdminPanelProvider.php`: brand name "Ago & Mariz Homemade Products" and forest-green primary color (`#166534`).
- New test file `tests/Feature/AdminLoginTest.php` (3 tests, 14 assertions). It passes: page renders, staff sign in works, wrong password shows an error.

## Demo accounts (after `php artisan migrate --seed`)

Password for all: `password123`

- Admin: `admin@agomariz.test`
- Staff: `staff@agomariz.test`, `staff2@agomariz.test`
- Customer: `customer@agomariz.test`, `nena@agomariz.test`, `ramon@agomariz.test`

## How to run locally

- Start MySQL:
  `MSYS2_ARG_CONV_EXCL='*' cmd /c start "" /b "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini" >/dev/null 2>&1`
- Normal `php` is blocked by Windows Device Guard. Use:
  `/c/xampp/php/phpdbg.exe -qrr artisan ...`
- Run one test file:
  `/c/xampp/php/phpdbg.exe -qrr vendor/phpunit/phpunit/phpunit tests/Feature/AdminLoginTest.php`
- Build frontend (path has `&`, so `npm run build` fails):
  `node node_modules/vite/bin/vite.js build`
- Serve the app:
  `/c/xampp/php/phpdbg.exe -qrr artisan serve`

## Check results

- `tests/Feature/AdminLoginTest.php`: OK (3 tests, 14 assertions).
- `tests/Feature/SaleResourceTest.php` + `tests/Feature/AnalyticsAccessTest.php`: OK (15 tests, 141 assertions), from earlier this session.
- `AdminPanelAccessTest` still fails its 4 HTTP `GET` tests under `phpdbg`, because `phpdbg` has no `openssl`. This is an environment problem, not a code problem. The whole suite earlier: 64 tests, 24 failures, all the same `openssl` error on HTTP `GET` tests.
- No browser check has been done for any page.

## What you need to test (manual)

### 1. Staff/admin auth and look

- Open `/admin/login`. Check the split layout, title, button label, and the partner portal link. Check it at mobile width too.
- Sign in as `admin@agomariz.test` and as `staff@agomariz.test`.
- Sign in as a customer (`customer@agomariz.test`) at `/admin/login`. It must fail or redirect to `/portal`. Customers must never enter `/admin`.
- Check the primary color and brand name in the panel header and buttons.

### 2. Stage 04 customer portal (mobile width)

Open all four pages and compare with `docs/design/mockups/`:

- `/login` and `/register` (wholesale fields)
- `/portal` (catalog, live stock, bulk qty, scheduled date)
- `/portal/orders` (history, reschedule and cancel only own `pending` orders)
- `/portal/orders/{sale}` (printable receipt; cannot open other customers' orders)

After you confirm, tick the checkboxes in `stages/04_portal/CONTEXT.md`.

### 3. Stage 03 staff order flow

- Encode a walk-in, Messenger, and phone order. Save one as pending, complete one now.
- Open a pending order. Check the FEFO Batch Picking Guide: earliest expiry first, expired batch shown as blocked.
- Fulfil a pending order and check batch stock goes down in FEFO order.
- Reschedule a pending order to a date where stock is not enough. It must be blocked.
- Cancel a pending order. Stock must not change.
- As staff, try to void a completed sale. It must be blocked.
- As admin, void a completed sale. Stock must go back to the batches.

### 4. Stage 05 analytics (dummy data only)

- Admin sees financial KPI, weekly chart, expiring batches, Analytics, and Projections pages.
- Staff must NOT see financial KPI, Analytics, or Projections. Staff must be blocked from those URLs.
- Check all numbers are clearly marked as sample/dummy data.

### 5. CI and guardrails

- Push the branch or open a PR to `main`. Check that the `pr-guardrails` GitHub workflow runs Semgrep and CodeQL on the PR.
- Qodo Merge comments need the Qodo GitHub app installed on the repo.
- Confirm whether to merge `chore/setup-pr-guardrails` into `main`.

## Next development steps

1. Restyle the staff and admin Filament resources, dashboard, and widgets to match the mockups in `docs/design/mockups/` (staff-workspace and admin-dashboard briefs in `docs/design/`). The admin login page already follows the new brand.
2. Wait for your approval on the materials/ingredients design. If approved, add it to `docs/schema.md` and create stage 06. It covers:
   - materials and ingredients records
   - producible quantity from materials
   - nullable expiry for material batches
   - link to products and stock
3. After manual verification, open a PR from `chore/setup-pr-guardrails` to `main`.
4. Run the full test suite on a PHP with `openssl` enabled (or via GitHub Actions) to confirm all 64+ tests pass.

## Important reminders

- Do NOT add real SQL aggregations or real SMA math yet. Use hardcoded arrays in `App\Support\DummyAnalytics` (project rule 1).
- All FEFO logic stays only in `app/Services/FefoSalesService.php` (project rule 2).
- Never add a `stock` column to `products` (project rule 3).
- Run `vendor/bin/pint --dirty --format agent` after PHP edits.
- Test new code with the narrowest test file; do not skip or weaken failing tests.
