@extends('layouts.portal')

@section('title', 'Order '.$sale->reference_no)

@section('content')
    @php($tone = match ($sale->status->value) {
        'pending' => 'bg-amber-100 text-amber-800',
        'completed' => 'bg-green-100 text-green-800',
        default => 'bg-red-100 text-red-700',
    })

    <div class="mx-auto flex max-w-3xl flex-col gap-4">
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ route('portal.orders') }}" class="text-sm font-semibold text-[#166534] hover:underline">&larr; Back to My Orders</a>
            <button type="button" onclick="window.print()" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-[#166534] hover:text-[#166534]">
                Print Slip
            </button>
        </div>

        <article class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
            <header class="flex flex-wrap items-start justify-between gap-4 border-b border-slate-200 bg-slate-50 px-6 py-5">
                <div>
                    <p class="text-lg font-bold text-slate-900">Ago &amp; Mariz Homemade Products</p>
                    <p class="text-xs text-slate-500">Dasmariñas, Cavite &bull; Wholesale Order Slip</p>
                </div>
                <div class="text-right">
                    <p class="text-xs uppercase tracking-wide text-slate-500">Order Reference</p>
                    <p class="text-base font-bold text-slate-900">{{ $sale->reference_no }}</p>
                    <span class="mt-1 inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $tone }}">{{ $sale->status->label() }}</span>
                </div>
            </header>

            <div class="grid grid-cols-1 gap-4 border-b border-slate-100 px-6 py-5 sm:grid-cols-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Buyer</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $sale->buyerName() }}</p>
                    @if ($sale->customer?->name && $sale->customer?->business_name)
                        <p class="text-xs text-slate-500">{{ $sale->customer->name }}</p>
                    @endif
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Scheduled Pickup / Delivery</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $sale->scheduled_date->format('l, M j, Y') }}</p>
                    <p class="text-xs text-slate-500">Order placed {{ $sale->created_at?->format('M j, Y g:i A') }}</p>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Order Channel</p>
                    <p class="mt-1 text-sm font-semibold text-slate-900">{{ $sale->order_source->label() }}</p>
                    @if ($sale->completed_at)
                        <p class="text-xs text-slate-500">Fulfilled {{ $sale->completed_at->format('M j, Y g:i A') }}</p>
                    @endif
                    @if ($sale->cancelled_at)
                        <p class="text-xs text-slate-500">Cancelled {{ $sale->cancelled_at->format('M j, Y g:i A') }}</p>
                    @endif
                </div>
            </div>

            <div class="overflow-x-auto px-6 py-5">
                <table class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-200 text-xs uppercase tracking-wide text-slate-500">
                            <th scope="col" class="py-2 pr-3 font-semibold">Product</th>
                            <th scope="col" class="py-2 pr-3 text-right font-semibold">Qty</th>
                            <th scope="col" class="py-2 pr-3 text-right font-semibold">Unit Price</th>
                            <th scope="col" class="py-2 text-right font-semibold">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($sale->items as $item)
                            <tr>
                                <td class="py-2.5 pr-3">
                                    <p class="font-semibold text-slate-900">{{ $item->product?->name ?? 'Product' }}</p>
                                    <p class="text-xs text-slate-500">SKU: {{ $item->product?->sku }} &bull; {{ $item->product?->unit ?? 'kg' }}</p>
                                </td>
                                <td class="whitespace-nowrap py-2.5 pr-3 text-right tabular-nums text-slate-700">{{ number_format((float) $item->quantity, 2) }} {{ $item->product?->unit ?? 'kg' }}</td>
                                <td class="whitespace-nowrap py-2.5 pr-3 text-right tabular-nums text-slate-700">₱{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td class="whitespace-nowrap py-2.5 text-right font-semibold tabular-nums text-slate-900">₱{{ number_format((float) $item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="border-t-2 border-slate-200">
                            <td colspan="3" class="pt-3 text-right text-sm font-semibold text-slate-900">Total Amount</td>
                            <td class="pt-3 text-right text-base font-bold tabular-nums text-slate-900">₱{{ number_format((float) $sale->total_amount, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if ($sale->status->value === 'completed' && $sale->items->contains(fn ($item) => $item->allocations->isNotEmpty()))
                <section class="border-t border-slate-100 px-6 py-5" aria-label="FEFO batch allocations">
                    <h2 class="text-xs font-semibold uppercase tracking-wide text-slate-500">FEFO Batch Picked</h2>
                    <div class="mt-3 flex flex-col gap-3">
                        @foreach ($sale->items as $item)
                            @if ($item->allocations->isNotEmpty())
                                <div>
                                    <p class="text-sm font-semibold text-slate-900">{{ $item->product?->name ?? 'Product' }}</p>
                                    <ul class="mt-1 flex flex-col gap-0.5 text-xs text-slate-600">
                                        @foreach ($item->allocations as $allocation)
                                            <li>
                                                {{ $allocation->batch?->batch_code }} &mdash; expires {{ $allocation->batch?->expiration_date?->format('M j, Y') }}
                                                &bull; {{ number_format((float) $allocation->quantity_deducted, 2) }} {{ $item->product?->unit ?? 'kg' }} deducted
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </section>
            @endif

            @if ($sale->notes || $sale->cancellation_reason)
                <div class="flex flex-col gap-3 border-t border-slate-100 px-6 py-5">
                    @if ($sale->notes)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Notes &amp; Activity</p>
                            <p class="mt-1 whitespace-pre-line text-sm text-slate-700">{{ $sale->notes }}</p>
                        </div>
                    @endif
                    @if ($sale->cancellation_reason)
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Cancellation Reason</p>
                            <p class="mt-1 text-sm text-red-700">{{ $sale->cancellation_reason }}</p>
                        </div>
                    @endif
                </div>
            @endif

            <footer class="border-t border-slate-200 bg-slate-50 px-6 py-4 text-xs text-slate-500">
                Keep this slip for pickup or delivery. Batches are picked First-Expired, First-Out for your scheduled date.
            </footer>
        </article>
    </div>
@endsection
