# 02_inventory - products and dated batches with expiry status

One job: model products and dated batches, and expose them in Filament with expiry status badges.

## Inputs

- Working (from stage 01): `../../app/Models/User.php`, `../../database/migrations/`
- Reference (every run): `../../docs/specs.md` (Feature A: Product & Batch Inventory Management)
- Reference (every run): `../../docs/schema.md` (`products`, `product_batches`)
- Reference (every run): `../../docs/design/admin-dashboard.md` (batch expiry alerts, sidebar entries)
- Reference (every run): `../../docs/design/staff-workspace.md` (Batch Stock & Expiry Monitor)
- Reference (every run): `../../_shared/project-rules.md` (rules 3 and 4)

Do NOT load: the customer portal design, other stages' contracts.

## Process

1. If an input is missing or empty, stop and say which.
2. Work the checklist in order. Tick each box only after the item is verified.
   - [x] Create migrations and Eloquent models for `Product` and `ProductBatch`. (`2026_12_22_155203_create_products_table`, `2026_12_22_155204_create_product_batches_table`; migrated on MySQL. `Product` has `batches()`, `ProductBatch` has `product()`. No `stock` column on `products`.)
   - [x] Implement `ProductBatch::scopeEligibleForDate(Carbon $date)` (`expiration_date > $date` and `remaining_quantity > 0`), `scopeExpiringSoon()`, and `scopeExpired()`. (`scopeEligibleForDate` also accepts a date string; `scopeExpiringSoon` uses each product's `expiry_warning_days`; `status()` returns the `BatchStatus` enum: Active, Expiring Soon, Expired, Depleted.)
   - [x] Build `ProductResource` and `ProductBatchResource` in Filament with color-coded expiration status badges. (`ProductResource` admin only; `ProductBatchResource` list sorted by `expiration_date ASC` with status badge column and product filter.)
   - [x] Follow the batch status logic in `specs.md`: Active, Expiring Soon (within `expiry_warning_days`, default 3), Expired (`expiration_date <= today`, blocked from sellable stock), Depleted. Staff view batches read-only; only Admin edits prices and expiration dates. (`ProductPolicy` admin only; `ProductBatchPolicy`: staff view only, admin edit/create/delete.)
3. Run `php artisan migrate` and `php artisan test --compact` from the workspace root. (Ran: 32 tests passed, 135 assertions. Added `InventorySeeder` for demo products/batches.)

## Outputs

- `app/Models/Product.php`, `app/Models/ProductBatch.php`, `database/migrations/*products*`, `database/migrations/*product_batches*`, `app/Filament/Resources/ProductResource.php`, `app/Filament/Resources/ProductBatchResource.php`, scope tests.

## Check

`php artisan test --compact` passes, including scope tests: eligible excludes expired and depleted batches, and the expiring-soon boundary follows `expiry_warning_days`. A person sees status badges in `/admin/product-batches`, sorted by `expiration_date ASC`.

Status: tests pass; badges verified by Livewire table tests, not by eye in a browser. Demo data seeded with `php artisan db:seed --class=InventorySeeder` (4 products, 16 batches covering all four statuses).
