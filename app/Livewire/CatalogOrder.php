<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\FefoSalesService;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.portal')]
#[Title('Bulk Order Catalog')]
class CatalogOrder extends Component
{
    /**
     * Quantity per product id, in the product unit (usually kg).
     *
     * @var array<int|string, float|int|string>
     */
    public array $quantities = [];

    public string $scheduledDate = '';

    public string $notes = '';

    public string $search = '';

    public function mount(): void
    {
        $this->scheduledDate = Carbon::today()->toDateString();
    }

    public function increment(int $productId): void
    {
        $this->quantities[$productId] = round((float) ($this->quantities[$productId] ?? 0) + 1, 2);
    }

    public function decrement(int $productId): void
    {
        $this->quantities[$productId] = max(0, round((float) ($this->quantities[$productId] ?? 0) - 1, 2));
    }

    public function removeItem(int $productId): void
    {
        unset($this->quantities[$productId]);
    }

    /**
     * Submit the selected quantities as a pending order through the FEFO service.
     */
    public function submit(): mixed
    {
        $this->resetErrorBag('order');

        $validated = $this->validate([
            'scheduledDate' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $items = [];

        foreach ($this->quantities as $productId => $quantity) {
            $items[] = [
                'product_id' => (int) $productId,
                'quantity' => $quantity,
            ];
        }

        try {
            $sale = app(FefoSalesService::class)->createPendingOrder(
                customer: auth()->user(),
                scheduledDate: Carbon::parse($validated['scheduledDate']),
                items: $items,
                notes: filled($validated['notes']) ? $validated['notes'] : null,
            );
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $messages) {
                $this->addError('order', $messages[0]);
            }

            return null;
        }

        session()->flash('status', "Order {$sale->reference_no} submitted. Our team will prepare your batches for {$sale->scheduled_date->format('M j, Y')}.");

        return $this->redirectRoute('portal.orders.show', ['sale' => $sale]);
    }

    public function render()
    {
        $sales = app(FefoSalesService::class);
        $targetDate = $this->scheduledDate !== '' ? $this->scheduledDate : Carbon::today()->toDateString();

        $products = Product::query()
            ->where('is_active', true)
            ->when(trim($this->search) !== '', function ($query): void {
                $term = '%'.trim($this->search).'%';

                $query->where(function ($query) use ($term): void {
                    $query->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term);
                });
            })
            ->orderBy('name')
            ->get()
            ->map(function (Product $product) use ($sales, $targetDate): array {
                $quantity = round((float) ($this->quantities[$product->id] ?? 0), 2);

                return [
                    'product' => $product,
                    'available' => $sales->availableStock($product, $targetDate),
                    'quantity' => $quantity,
                ];
            });

        $selected = $products
            ->filter(fn (array $row): bool => $row['quantity'] > 0)
            ->map(fn (array $row): array => [
                'product' => $row['product'],
                'quantity' => $row['quantity'],
                'subtotal' => round($row['quantity'] * (float) $row['product']->selling_price, 2),
            ])
            ->values();

        return view('livewire.catalog-order', [
            'products' => $products,
            'selected' => $selected,
            'selectedUnits' => $selected->sum('quantity'),
            'subtotal' => $selected->sum('subtotal'),
        ]);
    }
}
