# 03_fefo-engine - FEFO service, reschedule, cancel and fulfil

One job: put every FEFO and order-lifecycle rule into `app/Services/FefoSalesService.php`, test it, and expose it in `SaleResource`.

## Inputs

- Working (from stage 02): `../../app/Models/ProductBatch.php`, `../../app/Models/Product.php`
- Reference (every run): `../../docs/specs.md` (Feature B, steps 1-4; Part B routes 6 and 7)
- Reference (every run): `../../docs/schema.md` (`sales`, `sale_items`, `sale_item_batch_allocations`)
- Reference (every run): `../../docs/design/staff-workspace.md` (Order Queue & FEFO Picking, FEFO Batch Picking Guide, intake modal)
- Reference (every run): `../../_shared/project-rules.md` (rules 2, 3 and 4)

Do NOT load: the customer portal design, the analytics design, other stages' contracts.

## Process

1. If an input is missing or empty, stop and say which.
2. Work the checklist in order. Tick each box only after the item is verified.
   - [x] Build `app/Services/FefoSalesService.php` implementing:
     - `previewFefoAllocation(Sale $sale)` — read-only FEFO picking guide for a `pending` order (from `specs.md` step 4; project rule 2 requires it in the service).
     - `createPendingOrder(User $customer, Carbon $scheduledDate, array $items, ?string $notes)`: validates stock for `$scheduledDate` and creates a `pending` order.
     - `rescheduleOrder(Sale $sale, Carbon $newDate, ?string $reason)`: ensures `status === 'pending'`, validates batch availability for `$newDate`, updates `scheduled_date`, and appends audit notes.
     - `cancelOrder(Sale $sale, User $actor, string $reason)`: cancels `pending` orders directly; if `completed` (Admin only), restores `quantity_deducted` to original `product_batches` inside `DB::transaction()`.
     - `completeSale(Sale $sale, User $processor)`: runs inside `DB::transaction()` with `lockForUpdate()`, deducts quantities across `expiration_date ASC, id ASC` eligible batches, creates `sale_item_batch_allocations`, and sets `status = 'completed'`.
   - [x] Write Pest/PHPUnit feature tests verifying FEFO order, multi-batch spillover, expiration blocking on postponed dates, and stock restoration on voided sales. (`tests/Feature/FefoSalesServiceTest.php`; also `createStaffOrder` uses the same service.)
   - [x] Build `SaleResource` in Filament with tabs (`Pending Orders`, `Completed Sales`, `Cancelled`) and actions for **Approve & Fulfill (FEFO)**, **Reschedule**, and **Cancel/Void**. (`SaleResource`, `ListSales::getTabs()`, `SaleActions`, `ViewSale` FEFO picking guide infolist; verified by `tests/Feature/SaleResourceTest.php`.)
   - [x] Make the `SaleResource` create form encode `walk-in`, `messenger`, and `phone` orders: link a registered `customer_id` or enter a walk-in `customer_name`, save as `pending` or complete immediately (specs step 1). (`SaleForm` + `CreateSale` call `FefoSalesService::createStaffOrder`; verified by `SaleResourceTest`.)
   - [x] Enforce role boundaries through Policies: Staff can encode, preview, fulfil, reschedule and cancel `pending` orders, but cannot void `completed` sales; only Admin voids a completed sale. Customers never reach `/admin`. (`SalePolicy::fulfill/reschedule/cancel`; verified by `SaleResourceTest`.)
3. Run `php artisan migrate` and `php artisan test --compact` from the workspace root.

## Outputs

- `app/Services/FefoSalesService.php`, `app/Models/Sale.php`, `app/Models/SaleItem.php`, `app/Models/SaleItemBatchAllocation.php`, migrations, `app/Filament/Resources/SaleResource.php`, `app/Policies/SalePolicy.php`, feature tests.

## Check

`php artisan test --compact` passes with tests for FEFO order, multi-batch spillover, a postponed date blocked by expiry, and stock restored on a voided sale. No FEFO sorting or deduction exists outside `app/Services/FefoSalesService.php`.
