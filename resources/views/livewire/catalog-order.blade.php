<div class="flex flex-col gap-6">
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-slate-900">Bulk Order Catalog</h1>
        <p class="mt-1 text-sm text-slate-600">Choose your quantities and pickup or delivery date. Stock shown is fresh, non-expired stock for that date.</p>
    </div>

    <div class="grid grid-cols-1 items-start gap-6 lg:grid-cols-[65fr_35fr]">
        <section aria-label="Wholesale product catalog" class="flex flex-col gap-4">
            <div>
                <input type="search" wire:model.live.debounce.300ms="search" placeholder="Search products by name or SKU..." aria-label="Search wholesale products"
                    class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
            </div>

            @if ($products->isEmpty())
                <div class="rounded-xl border border-slate-200 bg-white p-6 text-sm text-slate-600">
                    No active products match your search. Please check again later.
                </div>
            @else
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @foreach ($products as $row)
                        @php($product = $row['product'])
                        <article wire:key="product-{{ $product->id }}" class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <header class="flex items-start justify-between gap-2">
                                <div>
                                    <h2 class="text-base font-semibold text-slate-900">{{ $product->name }}</h2>
                                    <span class="text-xs text-slate-500">SKU: {{ $product->sku }}</span>
                                </div>
                            </header>

                            <div class="flex flex-wrap items-center gap-1.5">
                                @if ($row['available'] > 0)
                                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#14532d] tabular-nums">{{ number_format($row['available'], 2) }} {{ $product->unit }} available</span>
                                @else
                                    <span class="rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-semibold text-red-700">Out of fresh stock for this date</span>
                                @endif
                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">Min: {{ rtrim(rtrim(number_format((float) $product->min_order_quantity, 2, '.', ''), '0'), '.') }} {{ $product->unit }}</span>
                            </div>

                            <footer class="flex items-center justify-between gap-3 border-t border-slate-100 pt-3">
                                <p class="text-base font-semibold text-slate-900 tabular-nums">
                                    ₱{{ number_format((float) $product->selling_price, 2) }}
                                    <span class="text-xs font-normal text-slate-500">/ {{ $product->unit }}</span>
                                </p>

                                <div class="flex items-center rounded-lg border border-slate-300 bg-white">
                                    <button type="button" wire:click="decrement({{ $product->id }})" aria-label="Decrease {{ $product->name }} quantity"
                                        class="px-3 py-1.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">-</button>
                                    <input type="number" min="0" step="0.01" inputmode="decimal" wire:model.live.debounce.300ms="quantities.{{ $product->id }}"
                                        aria-label="{{ $product->name }} quantity in {{ $product->unit }}"
                                        class="w-16 border-0 bg-transparent p-0 text-center text-sm font-semibold tabular-nums text-slate-900 focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                    <button type="button" wire:click="increment({{ $product->id }})" aria-label="Increase {{ $product->name }} quantity"
                                        class="px-3 py-1.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">+</button>
                                </div>
                            </footer>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <aside class="lg:sticky lg:top-24" aria-label="Order summary">
            <div class="flex flex-col gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                <header class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h2 class="text-base font-semibold text-slate-900">Order Summary</h2>
                    <span class="rounded-full bg-[#dcfce7] px-2.5 py-0.5 text-xs font-semibold text-[#14532d] tabular-nums">{{ number_format((float) $selectedUnits, 2) }} kg</span>
                </header>

                <div class="flex flex-col divide-y divide-slate-100">
                    @forelse ($selected as $line)
                        <div class="flex items-center justify-between gap-2 py-2.5">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $line['product']->name }}</p>
                                <span class="text-xs text-slate-500 tabular-nums">{{ number_format($line['quantity'], 2) }} {{ $line['product']->unit }} &times; ₱{{ number_format((float) $line['product']->selling_price, 2) }}</span>
                            </div>
                            <div class="flex shrink-0 items-center gap-2">
                                <span class="text-sm font-semibold text-slate-900 tabular-nums">₱{{ number_format($line['subtotal'], 2) }}</span>
                                <button type="button" wire:click="removeItem({{ $line['product']->id }})" aria-label="Remove {{ $line['product']->name }}"
                                    class="rounded px-1.5 py-0.5 text-sm font-semibold text-slate-400 transition hover:bg-red-50 hover:text-red-600">&#10005;</button>
                            </div>
                        </div>
                    @empty
                        <p class="py-3 text-sm text-slate-500">No products selected yet. Add quantities from the catalog.</p>
                    @endforelse
                </div>

                <div class="flex items-baseline justify-between border-t border-slate-100 pt-3">
                    <span class="text-sm font-semibold text-slate-900">Subtotal</span>
                    <span class="text-lg font-bold text-slate-900 tabular-nums">₱{{ number_format((float) $subtotal, 2) }}</span>
                </div>

                <form wire:submit="submit" class="flex flex-col gap-4">
                    <label class="flex flex-col gap-1 rounded-lg border border-[#166534]/30 bg-[#f0fdf4] p-3">
                        <span class="text-xs font-semibold text-slate-700">Target Pickup / Delivery Date <span class="text-red-600">*</span></span>
                        <input type="date" min="{{ now()->toDateString() }}" wire:model.live="scheduledDate" required
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                        <span class="text-xs text-slate-600">Batches are allocated via First-Expired, First-Out for your chosen date.</span>
                        @error('scheduledDate')
                            <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold text-slate-700">Delivery / Pickup Notes (Optional)</span>
                        <textarea rows="2" wire:model="notes" placeholder="e.g., Pickup at 8:00 AM via multicab"
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]"></textarea>
                        @error('notes')
                            <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    @error('order')
                        <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700" role="alert">
                            {{ $message }}
                        </div>
                    @enderror

                    <button type="submit" wire:loading.attr="disabled" wire:target="submit"
                        class="inline-flex w-full items-center justify-center rounded-lg bg-[#166534] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#14532d] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#166534] disabled:cursor-not-allowed disabled:opacity-60">
                        <span wire:loading.remove wire:target="submit">Submit Bulk Order</span>
                        <span wire:loading wire:target="submit">Submitting...</span>
                    </button>
                </form>
            </div>
        </aside>
    </div>
</div>
