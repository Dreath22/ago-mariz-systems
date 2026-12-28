<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            FEFO Priority — Batches Expiring Soon
        </x-slot>

        <x-slot name="description">
            Sample Dataset — dummy data only. Pull earliest-expiring batches first.
        </x-slot>

        <div style="display: grid; gap: 0.5rem;">
            @foreach ($this->getBatches() as $batch)
                <div style="display: flex; flex-wrap: wrap; gap: 0.75rem; align-items: center; justify-content: space-between; padding: 0.75rem; border: 1px solid #e2e8f0; border-radius: 0.5rem;">
                    <div>
                        <strong>{{ $batch['batch_code'] }}</strong>
                        <span style="color: #475569;"> — {{ $batch['product'] }} — {{ $batch['remaining'] }} remaining</span>
                    </div>
                    <span style="display: inline-block; padding: 0.25rem 0.6rem; border-radius: 9999px; background: {{ $batch['days_left'] <= 2 ? '#fee2e2' : '#fef3c7' }}; color: {{ $batch['days_left'] <= 2 ? '#991b1b' : '#92400e' }}; font-weight: 600;">
                        Expires in {{ $batch['days_left'] }} {{ $batch['days_left'] === 1 ? 'day' : 'days' }}
                    </span>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
