# System Specifications: Ago & Mariz B2B Bulk Ordering, Inventory & Sales System

## 1. Tech Stack & Architecture

- **Framework:** Laravel 11+ with Filament v3 (Admin & Staff Panel) + Tailwind CSS / Livewire (Customer Bulk Ordering Portal)
- **Database:** MySQL / MariaDB
- **Architecture:** Monolithic MVC. All inventory availability checks, FEFO batch previews, FEFO deductions, rescheduling validations, and stock rollbacks MUST live inside `app/Services/FefoSalesService.php`—never inside Filament UI forms, Controllers, or Livewire components.

## 2. User Roles & Access Control

- **Administrator (Owner):**
  - Full CRUD access to Products, Product Batches, Customer Accounts, Orders/Sales, and Staff Users.
  - Approves/completes pending orders, reschedules orders, and is the **only role** allowed to void/cancel already-completed sales or edit product prices/batch expiration dates.
- **Staff (Frontline Order Intake & Warehouse Fulfillment):**
  - **Multi-Channel Order Intake:** Encodes orders received via **Walk-In, Facebook Messenger, or Telephone Calls** (either saving as `pending` for scheduled pickup/delivery or completing immediately as an on-site `walk-in` sale).
  - **Order Coordination:** Views incoming `pending` orders (from Portal, Messenger, Phone, or Walk-In), reschedules `scheduled_date` (expediting or postponing), and cancels `pending` orders.
  - **FEFO Warehouse Picking & Fulfillment:** Views the **FEFO Batch Picking Guide** for any `pending` order to see which exact physical batches to pull from storage, then clicks **"Confirm Packed & Complete Sale (FEFO)"** to deduct stock.
  - **Batch & Expiry Visibility:** Read-only access to Product Batches sorted by earliest expiration date (`expiration_date ASC`), with visual alerts for **Expiring Soon** and **Expired (Blocked)** batches.
  - **Restrictions:** Cannot edit product prices, modify historical batch expiration dates, void already-completed sales, manage user accounts, or access owner financial analytics/SMA projections.
- **Customer (Wholesale / Grocery Store Buyer):**
  - Logs into the Customer Portal (`/portal`).
  - Browses products showing real-time available non-expired stock (`kg` / packs) and wholesale pricing.
  - Submits bulk orders (`pending` status) with a chosen `scheduled_date` (pickup/delivery date).
  - Can reschedule (`expedite` or `postpone`) or cancel their own `pending` orders.

## 3. Active Core Features (Build Fully Now)

### Feature A: Product & Batch Inventory Management

- Stock is tracked exclusively via dated `product_batches` (`product_id`, `batch_code`, `initial_quantity`, `remaining_quantity`, `production_date`, `expiration_date`).
- **Batch Status Logic:**
  - **Active:** `expiration_date > today` AND `remaining_quantity > 0`.
  - **Expiring Soon:** `expiration_date` is within `expiry_warning_days` (default 3 days) of `today`.
  - **Expired:** `expiration_date <= today` (Strictly excluded from sellable stock, blocked from warehouse picking, and blocked from FEFO allocation).
  - **Depleted:** `remaining_quantity == 0`.

### Feature B: Multi-Channel Ordering, Rescheduling, Cancellation & FEFO Fulfillment

- **Step 1 (Order Creation — Portal or Staff Intake):**
  - **Customer Portal:** Customer selects products, bulk quantities, and `scheduled_date` ($\ge$ today). Saved as `status = 'pending'`, `order_source = 'customer_portal'`.
  - **Staff Manual Intake:** Staff logs orders from `walk-in`, `messenger`, or `phone` (linking either a registered `customer_id` or entering a `customer_name` for walk-in/unregistered buyers). Staff can save as `pending` (for future pickup/delivery) or execute immediate fulfillment (`completed`) for on-the-spot walk-in purchases.
  - System validates that requested quantity $\le$ total stock from batches where `expiration_date > scheduled_date` and `remaining_quantity > 0`. `Pending` orders do **not** deduct batch quantities yet.
- **Step 2 (Rescheduling — Expedite or Move to Later Date):**
  - Allowed only while `status === 'pending'` (by Customer for their own orders in `/portal`, or by Staff/Admin for any pending order in `/admin`).
  - **Expiration Guardrail:** When changing `scheduled_date` to a new date, the system re-checks that active batches expiring _after_ the new `scheduled_date` still cover the order's line-item quantities. If moving the date later would cause assigned stock to expire before delivery/pickup, block the change with a clear warning.
  - Appends a timestamped reschedule log to `notes`.
- **Step 3 (Order Cancellation):**
  - **Pending Orders:** Customer (own order) or Staff/Admin can cancel (`status = 'cancelled'`, records `cancellation_reason` and `cancelled_at`). No batch restoration is needed since stock was never deducted.
  - **Completed Sales:** Customers and Staff cannot cancel. Only **Admin** can void/cancel a `completed` sale, which runs inside `DB::transaction()` to restore every `sale_item_batch_allocations.quantity_deducted` back to its original `product_batch`.
- **Step 4 (Staff FEFO Batch Picking Guide & Order Fulfillment):**
  - **Read-Only Picking Preview (`previewFefoAllocation`):** Before fulfilling a `pending` order, Staff/Admin view a live FEFO breakdown showing each line item mapped to the exact `batch_code`(s) and `expiration_date`(s) to pull from storage (`expiration_date > scheduled_date`, ordered by `expiration_date ASC, id ASC`), plus warnings for any expired batches blocked from picking.
  - **Confirm & Fulfill (`completeSale`):** Clicking **"Confirm Batches Picked & Complete Sale"** runs inside `DB::transaction()` with `lockForUpdate()`, deducts quantities across eligible batches (`expiration_date ASC, id ASC`), splits across multiple batches if needed, writes `sale_item_batch_allocations` for post-sale FEFO auditing, and marks the sale `completed`.

## 4. Deferred Features (Dummy Data UI Only)

- **Dashboard & Analytics:** Build Filament Dashboard KPI cards, charts, and Admin-only placeholder pages for **Sales Performance Analysis** and **Simple Moving Average (SMA) Projections** populated with realistic static/dummy data arrays until real transaction history is collected.

## 5. Out-of-Scope

- Online payment gateways (payments are settled offline via cash/bank transfer).
- Delivery rider GPS tracking, employee payroll, attendance, or supplier raw material purchasing.

## 6. Multi-Page Route Architecture (12 Total Pages)

This system is a **multi-page web application** split cleanly between a custom Tailwind/Livewire Customer Portal (`/portal`) and an auto-generated Filament v3 Operations Panel (`/admin`). Do NOT merge separate routes into a single-page tab view.

### Part A: Custom Blade / Livewire Pages (4 Pages — Styled with Tailwind CSS)

1. **`/login` & `/register` (Auth):** Customer login and wholesale grocery registration (`business_name`, `phone`, `address`).
2. **`/portal` (Bulk Order Catalog):** Multi-product wholesale catalog showing live non-expired stock, `scheduled_date` picker, and order submission.
3. **`/portal/orders` (My Orders):** Filterable order history (`Pending`, `Completed`, `Cancelled`) with self-service **Reschedule Date** and **Cancel Order** actions for `Pending` orders.
4. **`/portal/orders/{sale}` (Order Slip / Receipt):** Dedicated printable detail page showing ordered items, scheduled date, status, and total amount.

### Part B: Filament v3 Auto-Generated Panel Pages (8 Pages — Role-Gated via Policies)

5. **`/admin` (Dashboard):** Shared panel home showing role-appropriate operational KPIs and dummy chart widgets.
6. **`/admin/sales` & `/admin/sales/{record}` (Order Queue & FEFO Picking View):** Tabbed list (`Pending`, `Completed`, `Cancelled`) + detail/view page displaying the read-only **FEFO Batch Picking Guide** (`previewFefoAllocation`) and fulfillment actions (Staff & Admin).
7. **`/admin/sales/create` (Multi-Channel Order Intake):** Form for Staff/Admin to encode `walk-in`, `messenger`, or `phone` orders.
8. **`/admin/product-batches` (Batch & Expiry Monitor):** Sorted by `expiration_date ASC` with status badges; read-only for Staff, full CRUD for Admin.
9. **`/admin/products` (Products & Pricing):** Product catalog and pricing management (Admin only).
10. **`/admin/analytics` (Sales Performance Analysis):** Custom Filament page with static dummy data arrays (Admin only).
11. **`/admin/projections` (SMA Sales Projections):** Custom Filament page with static dummy data arrays (Admin only).
12. **`/admin/users` (User & Store Management):** Staff accounts and grocery buyer approval (Admin only).
