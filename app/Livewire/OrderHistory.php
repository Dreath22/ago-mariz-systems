<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Sale;
use App\Services\FefoSalesService;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('My Bulk Orders')]
class OrderHistory extends Component
{
    public string $statusFilter = 'all';

    public ?int $reschedulingSaleId = null;

    public string $newDate = '';

    public string $rescheduleReason = '';

    /**
     * Editable quantities per product id for the order being rescheduled.
     *
     * @var array<int|string, float|int|string>
     */
    public array $editItems = [];

    public ?int $productToAdd = null;

    public ?int $cancellingSaleId = null;

    public string $cancelReason = '';

    public function setFilter(string $filter): void
    {
        $this->statusFilter = in_array($filter, ['all', 'pending', 'completed', 'cancelled'], true) ? $filter : 'all';
    }

    public function openReschedule(int $saleId): void
    {
        $sale = $this->findOwnSale($saleId);

        Gate::authorize('edit', $sale);

        $this->resetErrorBag('reschedule');
        $this->cancellingSaleId = null;
        $this->reschedulingSaleId = $sale->id;
        $this->newDate = $sale->scheduled_date->toDateString();
        $this->rescheduleReason = '';
        $this->productToAdd = null;
        $this->editItems = $sale->items
            ->mapWithKeys(fn ($item): array => [$item->product_id => (string) (float) $item->quantity])
            ->all();
    }

    public function closeReschedule(): void
    {
        $this->reschedulingSaleId = null;
        $this->editItems = [];
        $this->productToAdd = null;
        $this->resetErrorBag('reschedule');
    }

    public function addProduct(): void
    {
        $this->resetErrorBag('reschedule');

        if (! $this->productToAdd) {
            return;
        }

        $product = Product::query()->where('is_active', true)->find($this->productToAdd);

        if (! $product) {
            return;
        }

        if (! array_key_exists($product->id, $this->editItems)) {
            $this->editItems[$product->id] = (string) (float) max(1, (float) $product->min_order_quantity);
        }

        $this->productToAdd = null;
    }

    public function removeItem(int $productId): void
    {
        unset($this->editItems[$productId]);
    }

    public function saveReschedule(): void
    {
        $sale = $this->reschedulingSaleId ? $this->findOwnSale($this->reschedulingSaleId) : null;

        if (! $sale) {
            return;
        }

        Gate::authorize('edit', $sale);

        $this->validate([
            'newDate' => ['required', 'date', 'after_or_equal:today'],
            'rescheduleReason' => ['nullable', 'string', 'max:255'],
        ], [], [
            'newDate' => 'new date',
            'rescheduleReason' => 'reason',
        ]);

        $items = [];

        foreach ($this->editItems as $productId => $quantity) {
            $items[] = [
                'product_id' => (int) $productId,
                'quantity' => $quantity,
            ];
        }

        try {
            $updated = app(FefoSalesService::class)->updatePendingOrder(
                sale: $sale,
                newDate: Carbon::parse($this->newDate),
                items: $items,
                reason: filled($this->rescheduleReason) ? $this->rescheduleReason : null,
            );
        } catch (ValidationException $exception) {
            $this->addError('reschedule', collect($exception->errors())->flatten()->first() ?? 'Could not update the order.');

            return;
        }

        session()->flash('status', "Order {$updated->reference_no} updated for {$updated->scheduled_date->format('M j, Y')}.");
        $this->closeReschedule();
    }

    public function openCancel(int $saleId): void
    {
        $sale = $this->findOwnSale($saleId);

        Gate::authorize('cancel', $sale);

        $this->resetErrorBag('cancel');
        $this->reschedulingSaleId = null;
        $this->cancellingSaleId = $sale->id;
        $this->cancelReason = '';
    }

    public function closeCancel(): void
    {
        $this->cancellingSaleId = null;
        $this->resetErrorBag('cancel');
    }

    public function confirmCancel(): void
    {
        $sale = $this->cancellingSaleId ? $this->findOwnSale($this->cancellingSaleId) : null;

        if (! $sale) {
            return;
        }

        Gate::authorize('cancel', $sale);

        $this->validate([
            'cancelReason' => ['nullable', 'string', 'max:255'],
        ]);

        try {
            app(FefoSalesService::class)->cancelOrder(
                sale: $sale,
                actor: auth()->user(),
                reason: filled($this->cancelReason) ? $this->cancelReason : 'Cancelled by customer',
            );
        } catch (ValidationException $exception) {
            $this->addError('cancel', collect($exception->errors())->flatten()->first() ?? 'Could not cancel the order.');

            return;
        }

        session()->flash('status', "Order {$sale->reference_no} was cancelled.");
        $this->closeCancel();
    }

    public function render()
    {
        $orders = Sale::query()
            ->where('customer_id', auth()->id())
            ->with(['items.product'])
            ->when($this->statusFilter !== 'all', fn ($query) => $query->where('status', $this->statusFilter))
            ->latest('id')
            ->get();

        $modalSale = $this->reschedulingSaleId
            ? Sale::query()->where('customer_id', auth()->id())->with('items.product')->find($this->reschedulingSaleId)
            : null;

        $cancelSale = $this->cancellingSaleId
            ? Sale::query()->where('customer_id', auth()->id())->find($this->cancellingSaleId)
            : null;

        $editRows = collect();
        $addableProducts = collect();
        $editTotal = 0.0;
        $editDate = null;

        if ($modalSale) {
            $sales = app(FefoSalesService::class);
            $editDate = $this->editTargetDate($modalSale);

            $products = Product::query()
                ->whereIn('id', array_map('intval', array_keys($this->editItems)))
                ->get()
                ->keyBy('id');

            $editRows = collect($this->editItems)
                ->map(function ($quantity, $productId) use ($products, $sales, $editDate): ?array {
                    $product = $products->get((int) $productId);

                    if (! $product) {
                        return null;
                    }

                    $amount = round((float) $quantity, 2);

                    return [
                        'product' => $product,
                        'quantity' => $amount,
                        'available' => $sales->availableStock($product, $editDate),
                        'subtotal' => round($amount * (float) $product->selling_price, 2),
                    ];
                })
                ->filter()
                ->values();

            $editTotal = $editRows->sum('subtotal');

            $addableProducts = Product::query()
                ->where('is_active', true)
                ->whereNotIn('id', array_map('intval', array_keys($this->editItems)))
                ->orderBy('name')
                ->get();
        }

        return view('livewire.order-history', [
            'orders' => $orders,
            'modalSale' => $modalSale,
            'cancelSale' => $cancelSale,
            'editRows' => $editRows,
            'addableProducts' => $addableProducts,
            'editTotal' => $editTotal,
            'editDate' => $editDate,
        ]);
    }

    /**
     * Date used for fresh-stock checks in the edit panel; falls back to the order date when the input is invalid.
     */
    private function editTargetDate(Sale $sale): Carbon
    {
        if ($this->newDate !== '') {
            try {
                $parsed = Carbon::parse($this->newDate)->startOfDay();

                if ($parsed->gte(Carbon::today())) {
                    return $parsed;
                }
            } catch (\Throwable) {
                // Fall back to the saved order date below.
            }
        }

        return $sale->scheduled_date->copy();
    }

    /**
     * Find a sale owned by the signed-in customer, or fail with 404.
     */
    private function findOwnSale(int $saleId): Sale
    {
        return Sale::query()
            ->where('customer_id', auth()->id())
            ->findOrFail($saleId);
    }
}
