<div class="flex flex-col gap-6">
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">My Bulk Orders</h1>
            <p class="mt-1 text-sm text-slate-600">Track scheduled pickups, view order slips, or reschedule pending deliveries.</p>
        </div>

        <div class="flex flex-wrap items-center gap-1.5" role="tablist" aria-label="Order status filter">
            @foreach (['all' => 'All Orders', 'pending' => 'Pending', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $value => $label)
                <button type="button" role="tab" wire:click="setFilter('{{ $value }}')" aria-selected="{{ $statusFilter === $value ? 'true' : 'false' }}"
                    class="rounded-full px-3 py-1.5 text-xs font-semibold transition {{ $statusFilter === $value ? 'bg-[#166534] text-white' : 'border border-slate-300 bg-white text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>
    </div>

    @if ($modalSale)
        <section class="rounded-xl border border-[#166534]/30 bg-[#f0fdf4] p-5" aria-label="Edit order">
            <h2 class="text-base font-semibold text-slate-900">Edit / Reschedule Order &mdash; {{ $modalSale->reference_no }}</h2>
            <p class="mt-1 text-sm text-slate-600">
                Current target date: <span class="font-semibold text-slate-800">{{ $modalSale->scheduled_date->format('M j, Y') }}</span>.
                Change the quantities or products, then pick a date. Stock is checked using First-Expired, First-Out.
            </p>

            <form wire:submit="saveReschedule" class="mt-4 flex flex-col gap-4">
                <div class="flex flex-col gap-2">
                    <span class="text-xs font-semibold text-slate-700">Items Ordered</span>

                    @forelse ($editRows as $row)
                        <div wire:key="edit-row-{{ $row['product']->id }}" class="grid grid-cols-1 items-end gap-2 rounded-lg border border-slate-200 bg-white p-3 sm:grid-cols-[1fr_auto_auto_auto]">
                            <div>
                                <p class="text-sm font-semibold text-slate-900">{{ $row['product']->name }}</p>
                                <p class="text-xs text-slate-500">
                                    {{ number_format($row['available'], 2) }} {{ $row['product']->unit }} fresh on {{ $editDate?->format('M j, Y') }}
                                    &middot; min {{ number_format((float) $row['product']->min_order_quantity, 2) }} {{ $row['product']->unit }}
                                </p>
                            </div>

                            <label class="flex flex-col gap-1">
                                <span class="text-[11px] font-semibold text-slate-600">Quantity ({{ $row['product']->unit }})</span>
                                <input type="number" min="0" step="0.01" wire:model.live.debounce.400ms="editItems.{{ $row['product']->id }}"
                                    class="w-28 rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-900 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                            </label>

                            <p class="text-sm font-semibold text-slate-900 tabular-nums sm:text-right">₱{{ number_format($row['subtotal'], 2) }}</p>

                            <button type="button" wire:click="removeItem({{ $row['product']->id }})" class="rounded-md border border-red-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Remove</button>
                        </div>
                    @empty
                        <p class="rounded-lg border border-dashed border-slate-300 bg-white px-3 py-3 text-xs text-slate-500">No items on this order. Add a product below.</p>
                    @endforelse

                    @if ($addableProducts->isNotEmpty())
                        <div class="flex flex-wrap items-end gap-2">
                            <label class="flex min-w-[220px] flex-1 flex-col gap-1">
                                <span class="text-[11px] font-semibold text-slate-600">Add Product</span>
                                <select wire:model="productToAdd"
                                    class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                                    <option value="">Select a product&hellip;</option>
                                    @foreach ($addableProducts as $product)
                                        <option value="{{ $product->id }}">{{ $product->name }} &mdash; ₱{{ number_format((float) $product->selling_price, 2) }}/{{ $product->unit }}</option>
                                    @endforeach
                                </select>
                            </label>
                            <button type="button" wire:click="addProduct" class="rounded-lg border border-[#166534] bg-white px-4 py-2 text-sm font-semibold text-[#166534] transition hover:bg-[#dcfce7]">Add Product</button>
                        </div>
                    @endif

                    <p class="text-right text-sm font-semibold text-slate-900">New Total: <span class="tabular-nums">₱{{ number_format($editTotal, 2) }}</span></p>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold text-slate-700">New Pickup / Delivery Date <span class="text-red-600">*</span></span>
                        <input type="date" min="{{ now()->toDateString() }}" wire:model="newDate" required
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                        @error('newDate')
                            <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold text-slate-700">Reason (Optional)</span>
                        <input type="text" wire:model="rescheduleReason" maxlength="255" placeholder="e.g., Store schedule change"
                            class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                        @error('rescheduleReason')
                            <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                        @enderror
                    </label>
                </div>

                @error('reschedule')
                    <div class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-700" role="alert">{{ $message }}</div>
                @enderror

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit" class="rounded-lg bg-[#166534] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#14532d]">Save Changes</button>
                    <button type="button" wire:click="closeReschedule" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Close</button>
                </div>
            </form>
        </section>
    @endif

    @if ($cancelSale)
        <section class="rounded-xl border border-red-200 bg-red-50 p-5" aria-label="Cancel order">
            <h2 class="text-base font-semibold text-slate-900">Cancel Order &mdash; {{ $cancelSale->reference_no }}</h2>
            <p class="mt-1 text-sm text-slate-600">This pending order will be cancelled. You can place a new order any time.</p>

            <form wire:submit="confirmCancel" class="mt-4 flex flex-col gap-3">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold text-slate-700">Reason (Optional)</span>
                    <input type="text" wire:model="cancelReason" maxlength="255" placeholder="e.g., Ordered by mistake"
                        class="rounded-md border border-slate-300 bg-white px-3 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-[#166534] focus:outline-none focus:ring-1 focus:ring-[#166534]">
                    @error('cancelReason')
                        <span class="text-xs font-medium text-red-600">{{ $message }}</span>
                    @enderror
                </label>

                @error('cancel')
                    <div class="rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-medium text-red-700" role="alert">{{ $message }}</div>
                @enderror

                <div class="flex flex-wrap items-center gap-2">
                    <button type="submit" class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Cancel Order</button>
                    <button type="button" wire:click="closeCancel" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">Keep Order</button>
                </div>
            </form>
        </section>
    @endif

    <section aria-label="Orders history table" class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
        @if ($orders->isEmpty())
            <div class="flex flex-col items-center gap-3 px-6 py-12 text-center">
                <p class="text-sm text-slate-600">
                    @if ($statusFilter === 'all')
                        You have no orders yet.
                    @else
                        No {{ $statusFilter }} orders found.
                    @endif
                </p>
                <a href="{{ route('portal') }}" class="rounded-lg bg-[#166534] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#14532d]">Browse Bulk Catalog</a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full border-collapse text-left">
                    <thead class="border-b border-slate-200 bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Order Ref</th>
                            <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Items</th>
                            <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Scheduled Date</th>
                            <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Total</th>
                            <th scope="col" class="px-4 py-3 text-xs font-semibold uppercase tracking-wide text-slate-500">Status</th>
                            <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wide text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($orders as $order)
                            <tr wire:key="order-{{ $order->id }}">
                                <td class="whitespace-nowrap px-4 py-3">
                                    <a href="{{ route('portal.orders.show', $order) }}" class="text-sm font-semibold text-[#166534] hover:underline">{{ $order->reference_no }}</a>
                                    <span class="block text-xs text-slate-500">{{ $order->created_at?->format('M j, Y g:i A') }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    <ul class="flex flex-col gap-0.5 text-xs text-slate-600">
                                        @foreach ($order->items as $item)
                                            <li>{{ $item->product?->name ?? 'Product' }} &mdash; {{ number_format((float) $item->quantity, 2) }} {{ $item->product?->unit ?? 'kg' }}</li>
                                        @endforeach
                                    </ul>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm text-slate-700">{{ $order->scheduled_date->format('M j, Y') }}</td>
                                <td class="whitespace-nowrap px-4 py-3 text-sm font-semibold text-slate-900 tabular-nums">₱{{ number_format((float) $order->total_amount, 2) }}</td>
                                <td class="whitespace-nowrap px-4 py-3">
                                    @php($tone = match ($order->status->value) {
                                        'pending' => 'bg-amber-100 text-amber-800',
                                        'completed' => 'bg-green-100 text-green-800',
                                        default => 'bg-red-100 text-red-700',
                                    })
                                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $tone }}">{{ $order->status->label() }}</span>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('portal.orders.show', $order) }}" class="rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-[#166534] hover:text-[#166534]">View Slip</a>
                                        @if ($order->status->value === 'pending')
                                            <button type="button" wire:click="openReschedule({{ $order->id }})" class="rounded-md border border-slate-300 bg-white px-2.5 py-1.5 text-xs font-semibold text-slate-700 transition hover:border-[#166534] hover:text-[#166534]">Edit / Reschedule</button>
                                            <button type="button" wire:click="openCancel({{ $order->id }})" class="rounded-md border border-red-200 bg-white px-2.5 py-1.5 text-xs font-semibold text-red-600 transition hover:bg-red-50">Cancel</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
