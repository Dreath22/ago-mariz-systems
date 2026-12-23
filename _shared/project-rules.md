# project-rules - rules that hold for every milestone

Read before writing code. Stable across milestones; a rule changes only when the project owner changes it.

## Framework conventions

Rely on the installed Laravel Boost guidelines ([`laravel-boost.md`](laravel-boost.md)), MCP documentation tools, and ecosystem `SKILL.md` files (`laravel-best-practices`, `filament-development`, `livewire-development`, `tailwindcss-development`, `pest-testing`) for all framework conventions.

## Core project rules

1. **Strict scope adherence:** Read [`docs/specs.md`](../docs/specs.md), [`docs/schema.md`](../docs/schema.md), and the current stage contract before writing code. Do NOT build real SQL aggregations or Simple Moving Average (SMA) forecasting algorithms yet — use hardcoded dummy data arrays for Dashboard charts, Sales Performance, and SMA Projection views.
2. **Single source of FEFO logic:** All inventory availability checks, read-only FEFO picking previews (`previewFefoAllocation`), FEFO batch deductions (`completeSale`), order rescheduling validations (`rescheduleOrder`), and stock rollbacks (`cancelOrder`) MUST reside in `app/Services/FefoSalesService.php`. Never duplicate FEFO sorting or deduction logic inside Filament Actions, Controllers, or Livewire components.
3. **Database integrity:**
   - Never store a mutable `stock` column on `products`; compute available stock dynamically from `product_batches` where `expiration_date > $targetDate` and `remaining_quantity > 0`.
   - Always wrap batch deductions and stock rollbacks in `DB::transaction()` using `->lockForUpdate()`.
4. **Role and staff workflow enforcement:**
   - **Customer (`role = 'customer'`):** Redirected to `/portal`; never accesses `/admin`. Can only create, reschedule, or cancel their own `pending` orders.
   - **Staff (`role = 'staff'`):** Accesses `/admin` operational workspace. Can encode multi-channel orders (`walk-in`, `messenger`, `phone`), view the FEFO Batch Picking Guide (`previewFefoAllocation`), fulfill `pending` orders (`completeSale`), reschedule or cancel `pending` orders, and view `ProductBatch` expiry statuses (read-only). Staff MUST be blocked via Policies from editing product prices, altering batch expiration dates, voiding `completed` sales, managing users, or viewing Admin-only financial analytics/SMA pages.
   - **Admin (`role = 'admin'`):** Full system access, including voiding `completed` sales (which restores batch stock).
5. **Work incrementally:** Implement one milestone at a time from `stages/`, run migrations and Pest/PHPUnit tests after each milestone before moving to the next.
6. **Multi-page separation (4 custom portal pages + 8 Filament pages):**
   - Never build `/portal` as a single-page tab app; create separate routes and views for `/portal`, `/portal/orders`, and `/portal/orders/{sale}` sharing `layouts/portal.blade.php`.
   - Never hand-code custom Blade CRUD pages for `/admin` — use native Filament Resources for `Products`, `ProductBatches`, `Sales`, and `Users`, and Filament Custom Pages for `/admin/analytics` and `/admin/projections`.
