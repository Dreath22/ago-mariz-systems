<?php

namespace App\Services;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItemBatchAllocation;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Single source of FEFO stock availability, allocation previews, deductions, and order lifecycle rules.
 */
class FefoSalesService
{
    /**
     * Sellable stock for a product on a target date: batches not expired on that date with stock left.
     */
    public function availableStock(Product $product, CarbonInterface|string $date): float
    {
        return (float) ProductBatch::query()
            ->where('product_id', $product->id)
            ->eligibleForDate($date)
            ->sum('remaining_quantity');
    }

    /**
     * Create a pending order after checking stock for the scheduled date. Pending orders do not deduct stock.
     *
     * @param  array<int, array{product_id: int|string, quantity: float|int|string}>  $items
     */
    public function createPendingOrder(User $customer, CarbonInterface $scheduledDate, array $items, ?string $notes = null): Sale
    {
        $targetDate = Carbon::parse($scheduledDate)->startOfDay();

        if ($targetDate->lt(Carbon::today())) {
            throw ValidationException::withMessages([
                'scheduled_date' => 'The scheduled date must be today or later.',
            ]);
        }

        $lineItems = $this->buildLineItems($items, $targetDate, 'order');

        return DB::transaction(function () use ($customer, $targetDate, $lineItems, $notes): Sale {
            $sale = Sale::create([
                'reference_no' => $this->nextReferenceNo(),
                'customer_id' => $customer->id,
                'customer_name' => $customer->business_name ?: $customer->name,
                'order_source' => OrderSource::CustomerPortal,
                'status' => SaleStatus::Pending,
                'scheduled_date' => $targetDate->toDateString(),
                'notes' => filled($notes) ? trim($notes) : null,
                'total_amount' => array_sum(array_column($lineItems, 'subtotal')),
            ]);

            foreach ($lineItems as $lineItem) {
                $sale->items()->create($lineItem);
            }

            return $sale->load('items.product');
        });
    }

    /**
     * Encode an order taken by staff from walk-in, messenger, or phone channels.
     * Pending orders are saved for later packing; immediate orders deduct FEFO stock now.
     *
     * @param  array<int, array{product_id: int|string, quantity: float|int|string}>  $items
     */
    public function createStaffOrder(
        User $actor,
        OrderSource $source,
        ?User $customer,
        ?string $customerName,
        CarbonInterface $scheduledDate,
        array $items,
        ?string $notes = null,
        bool $completeImmediately = false,
    ): Sale {
        if ($source === OrderSource::CustomerPortal) {
            throw ValidationException::withMessages([
                'order_source' => 'Staff intake only accepts walk-in, messenger, or phone orders.',
            ]);
        }

        if ($customer && ! $customer->isCustomer()) {
            throw ValidationException::withMessages([
                'customer_id' => 'The linked account must be a customer account.',
            ]);
        }

        $customerName = trim((string) $customerName);

        if (! $customer && $customerName === '') {
            throw ValidationException::withMessages([
                'customer_name' => 'Enter a buyer name or link a registered customer.',
            ]);
        }

        $targetDate = $completeImmediately
            ? Carbon::today()
            : Carbon::parse($scheduledDate)->startOfDay();

        if ($targetDate->lt(Carbon::today())) {
            throw ValidationException::withMessages([
                'scheduled_date' => 'The scheduled date must be today or later.',
            ]);
        }

        $lineItems = $this->buildLineItems($items, $targetDate, 'items');

        return DB::transaction(function () use ($actor, $source, $customer, $customerName, $targetDate, $lineItems, $notes, $completeImmediately): Sale {
            $sale = Sale::create([
                'reference_no' => $this->nextReferenceNo(),
                'customer_id' => $customer?->id,
                'customer_name' => $customer?->business_name ?: ($customer?->name ?: ($customerName !== '' ? $customerName : null)),
                'processed_by' => $actor->id,
                'order_source' => $source,
                'status' => SaleStatus::Pending,
                'scheduled_date' => $targetDate->toDateString(),
                'notes' => filled($notes) ? trim($notes) : null,
                'total_amount' => array_sum(array_column($lineItems, 'subtotal')),
            ]);

            foreach ($lineItems as $lineItem) {
                $sale->items()->create($lineItem);
            }

            if ($completeImmediately) {
                return $this->completeSale($sale, $actor);
            }

            return $sale->load('items.product');
        });
    }

    /**
     * Read-only FEFO picking guide for a pending order: which batches to pull, earliest expiry first.
     *
     * @return list<array{
     *     sale_item_id: int,
     *     product_id: int,
     *     product_name: string,
     *     unit: string,
     *     quantity: float,
     *     picks: list<array{batch: ProductBatch, quantity: float, days_left: int}>,
     *     blocked: list<ProductBatch>,
     *     shortage: float
     * }>
     */
    public function previewFefoAllocation(Sale $sale): array
    {
        $sale->loadMissing('items.product');

        $targetDate = $sale->scheduled_date;
        $preview = [];

        foreach ($sale->items as $item) {
            $remaining = (float) $item->quantity;
            $picks = [];

            $batches = ProductBatch::query()
                ->where('product_id', $item->product_id)
                ->eligibleForDate($targetDate)
                ->orderBy('expiration_date')
                ->orderBy('id')
                ->get();

            foreach ($batches as $batch) {
                if ($remaining <= 0) {
                    break;
                }

                $take = min($remaining, (float) $batch->remaining_quantity);

                if ($take <= 0) {
                    continue;
                }

                $picks[] = [
                    'batch' => $batch,
                    'quantity' => round($take, 2),
                    'days_left' => (int) Carbon::today()->diffInDays($batch->expiration_date, false),
                ];

                $remaining -= $take;
            }

            $blocked = ProductBatch::query()
                ->where('product_id', $item->product_id)
                ->whereDate('expiration_date', '<=', $targetDate->toDateString())
                ->where('remaining_quantity', '>', 0)
                ->orderBy('expiration_date')
                ->orderBy('id')
                ->get();

            $preview[] = [
                'sale_item_id' => $item->id,
                'product_id' => $item->product_id,
                'product_name' => $item->product?->name ?? 'Unknown product',
                'unit' => $item->product?->unit ?? 'kg',
                'quantity' => (float) $item->quantity,
                'picks' => $picks,
                'blocked' => $blocked->all(),
                'shortage' => round(max(0, $remaining), 2),
            ];
        }

        return $preview;
    }

    /**
     * Move a pending order to a new date after checking stock that will still be fresh on that date.
     */
    public function rescheduleOrder(Sale $sale, CarbonInterface $newDate, ?string $reason = null): Sale
    {
        $targetDate = Carbon::parse($newDate)->startOfDay();

        if ($targetDate->lt(Carbon::today())) {
            throw ValidationException::withMessages([
                'reschedule' => 'The new date must be today or later.',
            ]);
        }

        return DB::transaction(function () use ($sale, $targetDate, $reason): Sale {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);

            if ($lockedSale->status !== SaleStatus::Pending) {
                throw ValidationException::withMessages([
                    'reschedule' => 'Only pending orders can be rescheduled.',
                ]);
            }

            $lockedSale->loadMissing('items.product');

            foreach ($lockedSale->items as $item) {
                $available = $item->product ? $this->availableStock($item->product, $targetDate) : 0;

                if ((float) $item->quantity > $available) {
                    $productName = $item->product?->name ?? 'a product';

                    $unit = $item->product?->unit ?? 'kg';

                    throw ValidationException::withMessages([
                        'reschedule' => "Cannot move to {$targetDate->format('M j, Y')}: only {$this->formatQuantity($available)} {$unit} of {$productName} will still be fresh on that date.",
                    ]);
                }
            }

            $previousDate = $lockedSale->scheduled_date;
            $entry = sprintf(
                '[%s] Rescheduled from %s to %s.%s',
                now()->format('Y-m-d H:i'),
                $previousDate->format('M j, Y'),
                $targetDate->format('M j, Y'),
                filled($reason) ? ' Reason: '.trim((string) $reason) : '',
            );

            $lockedSale->scheduled_date = $targetDate;
            $lockedSale->notes = trim(($lockedSale->notes ? $lockedSale->notes."\n" : '').$entry);
            $lockedSale->save();

            return $lockedSale->refresh();
        });
    }

    /**
     * Change the items and pickup date of a pending order after checking fresh stock for the new date.
     *
     * @param  array<int, array{product_id: int|string, quantity: float|int|string}>  $items
     */
    public function updatePendingOrder(Sale $sale, CarbonInterface $newDate, array $items, ?string $reason = null): Sale
    {
        $targetDate = Carbon::parse($newDate)->startOfDay();

        if ($targetDate->lt(Carbon::today())) {
            throw ValidationException::withMessages([
                'reschedule' => 'The new date must be today or later.',
            ]);
        }

        return DB::transaction(function () use ($sale, $targetDate, $items, $reason): Sale {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);

            if ($lockedSale->status !== SaleStatus::Pending) {
                throw ValidationException::withMessages([
                    'reschedule' => 'Only pending orders can be edited.',
                ]);
            }

            $lineItems = $this->buildLineItems($items, $targetDate, 'reschedule');
            $previousDate = $lockedSale->scheduled_date;

            $lockedSale->items()->delete();

            foreach ($lineItems as $lineItem) {
                $lockedSale->items()->create($lineItem);
            }

            $entry = sprintf(
                '[%s] Order updated from %s to %s.%s',
                now()->format('Y-m-d H:i'),
                $previousDate->format('M j, Y'),
                $targetDate->format('M j, Y'),
                filled($reason) ? ' Reason: '.trim((string) $reason) : '',
            );

            $lockedSale->scheduled_date = $targetDate;
            $lockedSale->total_amount = array_sum(array_column($lineItems, 'subtotal'));
            $lockedSale->notes = trim(($lockedSale->notes ? $lockedSale->notes."\n" : '').$entry);
            $lockedSale->save();

            return $lockedSale->refresh()->load('items.product');
        });
    }

    /**
     * Cancel a pending order, or void a completed sale (admin only) and restore its deducted stock.
     */
    public function cancelOrder(Sale $sale, User $actor, string $reason): Sale
    {
        return DB::transaction(function () use ($sale, $actor, $reason): Sale {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);

            $isOwner = $actor->isCustomer() && (int) $lockedSale->customer_id === (int) $actor->id;

            if ($actor->isCustomer() && ! $isOwner) {
                throw new AuthorizationException('You can only cancel your own orders.');
            }

            if ($lockedSale->status === SaleStatus::Cancelled) {
                throw ValidationException::withMessages([
                    'cancel' => 'This order is already cancelled.',
                ]);
            }

            if ($lockedSale->status === SaleStatus::Completed) {
                if (! $actor->isAdmin()) {
                    throw new AuthorizationException('Only an admin can void a completed sale.');
                }

                $this->restoreDeductedStock($lockedSale);
            }

            $lockedSale->status = SaleStatus::Cancelled;
            $lockedSale->cancellation_reason = trim($reason) !== '' ? trim($reason) : 'Cancelled';
            $lockedSale->cancelled_at = now();
            $lockedSale->save();

            return $lockedSale->refresh();
        });
    }

    /**
     * Put every deducted batch quantity back for a voided completed sale.
     */
    private function restoreDeductedStock(Sale $sale): void
    {
        $allocations = SaleItemBatchAllocation::query()
            ->whereIn('sale_item_id', $sale->items()->select('id'))
            ->get();

        foreach ($allocations as $allocation) {
            $batch = ProductBatch::query()
                ->lockForUpdate()
                ->findOrFail($allocation->product_batch_id);

            $batch->remaining_quantity = round((float) $batch->remaining_quantity + (float) $allocation->quantity_deducted, 2);
            $batch->save();
        }
    }

    /**
     * Fulfil a pending order: deduct quantities from eligible batches (earliest expiry first) and record allocations.
     */
    public function completeSale(Sale $sale, User $processor): Sale
    {
        return DB::transaction(function () use ($sale, $processor): Sale {
            $lockedSale = Sale::query()->lockForUpdate()->findOrFail($sale->id);

            if ($lockedSale->status !== SaleStatus::Pending) {
                throw ValidationException::withMessages([
                    'fulfillment' => 'Only pending orders can be fulfilled.',
                ]);
            }

            $lockedSale->load('items.product');

            foreach ($lockedSale->items as $item) {
                $batches = ProductBatch::query()
                    ->where('product_id', $item->product_id)
                    ->eligibleForDate($lockedSale->scheduled_date)
                    ->orderBy('expiration_date')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $remaining = (float) $item->quantity;

                foreach ($batches as $batch) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $deducted = min($remaining, (float) $batch->remaining_quantity);

                    if ($deducted <= 0) {
                        continue;
                    }

                    $batch->remaining_quantity = round((float) $batch->remaining_quantity - $deducted, 2);
                    $batch->save();

                    SaleItemBatchAllocation::create([
                        'sale_item_id' => $item->id,
                        'product_batch_id' => $batch->id,
                        'quantity_deducted' => round($deducted, 2),
                    ]);

                    $remaining -= $deducted;
                }

                if ($remaining > 0) {
                    $productName = $item->product?->name ?? 'a product';

                    throw ValidationException::withMessages([
                        'fulfillment' => "Not enough fresh stock to fulfil {$item->quantity} of {$productName}. Order was not completed.",
                    ]);
                }
            }

            $lockedSale->status = SaleStatus::Completed;
            $lockedSale->completed_at = now();
            $lockedSale->processed_by = $processor->id;
            $lockedSale->save();

            return $lockedSale->refresh()->load('items.allocations.batch');
        });
    }

    /**
     * Validate requested items against active products, minimum quantities and fresh stock for the date.
     *
     * @param  array<int, array{product_id: int|string, quantity: float|int|string}>  $items
     * @return list<array{product_id: int, quantity: float, unit_price: float, subtotal: float}>
     */
    private function buildLineItems(array $items, CarbonInterface $targetDate, string $errorKey): array
    {
        $quantities = $this->normalizeQuantities($items);

        if ($quantities === []) {
            throw ValidationException::withMessages([
                $errorKey => 'Select at least one product with a quantity greater than zero.',
            ]);
        }

        $products = Product::query()
            ->whereIn('id', array_keys($quantities))
            ->where('is_active', true)
            ->get()
            ->keyBy('id');

        $lineItems = [];

        foreach ($quantities as $productId => $quantity) {
            $product = $products->get($productId);

            if (! $product) {
                throw ValidationException::withMessages([
                    $errorKey => 'One of the selected products is not available.',
                ]);
            }

            if ($quantity < (float) $product->min_order_quantity) {
                throw ValidationException::withMessages([
                    $errorKey => "{$product->name} needs a minimum order of {$this->formatQuantity((float) $product->min_order_quantity)} {$product->unit}.",
                ]);
            }

            $available = $this->availableStock($product, $targetDate);

            if ($quantity > $available) {
                throw ValidationException::withMessages([
                    $errorKey => "Only {$this->formatQuantity($available)} {$product->unit} of {$product->name} is available for {$targetDate->format('M j, Y')}.",
                ]);
            }

            $price = (float) $product->selling_price;

            $lineItems[] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $price,
                'subtotal' => round($quantity * $price, 2),
            ];
        }

        return $lineItems;
    }

    /**
     * Sum duplicate product rows and drop zero or unselected entries.
     *
     * @param  array<int, array{product_id: int|string, quantity: float|int|string}>  $items
     * @return array<int, float>
     */
    private function normalizeQuantities(array $items): array
    {
        $quantities = [];

        foreach ($items as $item) {
            $productId = (int) ($item['product_id'] ?? 0);
            $quantity = round((float) ($item['quantity'] ?? 0), 2);

            if ($productId <= 0 || $quantity <= 0) {
                continue;
            }

            $quantities[$productId] = round(($quantities[$productId] ?? 0) + $quantity, 2);
        }

        return $quantities;
    }

    /**
     * Next daily order reference: ORD-YYYYMMDD-0001.
     */
    private function nextReferenceNo(): string
    {
        $prefix = 'ORD-'.now()->format('Ymd').'-';
        $latest = Sale::query()
            ->where('reference_no', 'like', $prefix.'%')
            ->max('reference_no');

        $sequence = $latest ? ((int) substr($latest, strlen($prefix))) + 1 : 1;

        return $prefix.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function formatQuantity(float $quantity): string
    {
        return number_format($quantity, 2);
    }
}
