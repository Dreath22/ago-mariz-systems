# 04_portal - customer bulk ordering portal, four pages

One job: build the four customer pages under `/portal` with Tailwind CSS and Livewire.

## Inputs

- Working (from stage 03): `../../app/` — `FefoSalesService` and `SalePolicy` produced by stage 03
- Reference (every run): `../../docs/specs.md` (Customer role; Feature B steps 1-3; Part A: 4 custom pages)
- Reference (every run): `../../docs/schema.md` (`sales`, `sale_items`)
- Reference (every run): `../../docs/design/customer-portal.md`
- Reference (every run): `../../_shared/project-rules.md` (rules 2, 4 and 6)
- Example (optional): `../../docs/design/mockups/` — `wholesale-partner-portal-auth.html`, `b2b-bulk-order-catalog.html`, `my-bulk-order.html`, `b2b-wholesale-order-slip-receipt.html`

Do NOT load: the staff and admin design briefs, other stages' contracts.

## Process

1. If an input is missing or empty, stop and say which.
2. Work the checklist in order. Tick each box only after the item is verified.
   - [ ] Create shared Blade layout `resources/views/layouts/portal.blade.php` with top navigation linking `/portal` and `/portal/orders`.
   - [ ] Build `/login` and `/register` views supporting wholesale `business_name`, `phone`, and `address` fields.
   - [ ] Build `/portal` (`CatalogOrder` Livewire page): bulk order catalog with wholesale prices, live non-expired available stock, bulk quantity input, and a `scheduled_date` picker validated to be today or later.
   - [ ] Build `/portal/orders` (`OrderHistory` Livewire page): order history with status badges and self-service **Reschedule Date** and **Cancel Order** modals for the customer's own `pending` orders.
   - [ ] Build `/portal/orders/{sale}` printable order receipt/slip view protected by `SalePolicy::view`.
   - [ ] Send every create, reschedule and cancel through `FefoSalesService`; never deduct stock in a Livewire component.
3. Run `php artisan test --compact` from the workspace root.

## Outputs

- `resources/views/layouts/portal.blade.php`, `resources/views/portal/*`, `app/Livewire/*` components, `routes/web.php` entries, `SalePolicy::view`, feature tests.

## Check

`php artisan test --compact` passes: a customer creates, reschedules and cancels only their own `pending` orders, sees only non-expired stock, and cannot open `/admin`. A person opens all four pages at mobile width and compares them with the design brief and mockups.
