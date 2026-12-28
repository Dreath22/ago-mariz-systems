@php
    /** @var array<int, array{product_name: string, unit: string, quantity: float, picks: array<int, array{batch: \App\Models\ProductBatch, quantity: float, days_left: int}>, blocked: array<int, \App\Models\ProductBatch>, shortage: float}> $preview */
@endphp

<div style="display: grid; gap: 0.75rem;">
    @forelse ($preview as $line)
        <div style="border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.75rem; background: #ffffff;">
            <div style="font-weight: 600; color: #0f172a;">
                {{ $line['product_name'] }} — Ordered: {{ number_format($line['quantity'], 2) }} {{ $line['unit'] }}
            </div>

            @forelse ($line['picks'] as $pick)
                @php
                    $isPriority = $pick['days_left'] <= 3;
                @endphp
                <div style="margin-top: 0.5rem; padding: 0.5rem; border-radius: 0.375rem; background: {{ $isPriority ? '#fef3c7' : '#f8fafc' }}; border: 1px solid #e2e8f0; color: #0f172a;">
                    <strong>{{ $pick['batch']->batch_code }}</strong>
                    — Pick: {{ number_format($pick['quantity'], 2) }} {{ $line['unit'] }}
                    — Expires: {{ $pick['batch']->expiration_date->format('M j, Y') }}
                    ({{ $pick['days_left'] }} {{ $pick['days_left'] === 1 ? 'day' : 'days' }} left{{ $isPriority ? ' — PULL FIRST' : '' }})
                </div>
            @empty
                <div style="margin-top: 0.5rem; color: #dc2626;">
                    No fresh batches are available for this date.
                </div>
            @endforelse

            @if ($line['shortage'] > 0)
                <div style="margin-top: 0.5rem; padding: 0.5rem; border-radius: 0.375rem; background: #fee2e2; color: #991b1b;">
                    Shortage: {{ number_format($line['shortage'], 2) }} {{ $line['unit'] }} of fresh stock.
                </div>
            @endif

            @foreach ($line['blocked'] as $batch)
                <div style="margin-top: 0.5rem; padding: 0.5rem; border-radius: 0.375rem; background: #fee2e2; color: #991b1b;">
                    Blocked batch: {{ $batch->batch_code }} expired {{ $batch->expiration_date->format('M j, Y') }} and is excluded from picking. Do not pick.
                </div>
            @endforeach
        </div>
    @empty
        <div style="color: #475569;">This order has no line items to preview.</div>
    @endforelse
</div>
