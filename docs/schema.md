# Database Schema (MySQL / MariaDB)

## `users`

- `id` (PK)
- `name` (string) — Contact person or staff name
- `business_name` (string, nullable) — Grocery store name (for `customer` role)
- `phone` (string, nullable)
- `address` (text, nullable)
- `email` (string, unique)
- `password` (string)
- `role` (enum: `'admin'`, `'staff'`, `'customer'`, default `'customer'`)
- `is_approved` (boolean, default true)
- `timestamps`

## `products`

- `id` (PK)
- `name` (string) — e.g., "Homemade Longganisa", "Pork Tocino"
- `sku` (string, unique)
- `unit` (string, default `'kg'`)
- `selling_price` (decimal: 10, 2)
- `min_order_quantity` (decimal: 10, 2, default 1.00)
- `expiry_warning_days` (integer, default 3)
- `is_active` (boolean, default true)
- `timestamps`

## `product_batches`

- `id` (PK)
- `product_id` (FK -> `products.id`, cascadeOnDelete)
- `batch_code` (string, unique) — e.g., `BATCH-20261222-01`
- `initial_quantity` (decimal: 10, 2)
- `remaining_quantity` (decimal: 10, 2)
- `production_date` (date)
- `expiration_date` (date, indexed)
- `timestamps`

## `sales` (Unified Bulk Orders & Multi-Channel Direct Sales)

- `id` (PK)
- `reference_no` (string, unique) — e.g., `ORD-20261222-0001`
- `customer_id` (FK -> `users.id`, nullable) — Linked registered grocery buyer (`null` for unregistered walk-in/phone buyer)
- `customer_name` (string, nullable) — Walk-in/Messenger/Phone buyer name when `customer_id` is null (or snapshot name)
- `processed_by` (FK -> `users.id`, nullable) — Staff/Admin who encoded or fulfilled the sale
- `order_source` (enum: `'customer_portal'`, `'walk-in'`, `'messenger'`, `'phone'`)
- `status` (enum: `'pending'`, `'completed'`, `'cancelled'`, default `'pending'`)
- `scheduled_date` (date, indexed) — Target pickup/delivery date (defaults to today for immediate walk-ins)
- `cancellation_reason` (string, nullable)
- `notes` (text, nullable) — Delivery instructions & timestamped reschedule audit log
- `total_amount` (decimal: 12, 2)
- `completed_at` (datetime, nullable)
- `cancelled_at` (datetime, nullable)
- `timestamps`

## `sale_items`

- `id` (PK)
- `sale_id` (FK -> `sales.id`, cascadeOnDelete)
- `product_id` (FK -> `products.id`)
- `quantity` (decimal: 10, 2)
- `unit_price` (decimal: 10, 2)
- `subtotal` (decimal: 12, 2)
- `timestamps`

## `sale_item_batch_allocations` (FEFO Audit Pivot)

- `id` (PK)
- `sale_item_id` (FK -> `sale_items.id`, cascadeOnDelete)
- `product_batch_id` (FK -> `product_batches.id`)
- `quantity_deducted` (decimal: 10, 2)
- `timestamps`
