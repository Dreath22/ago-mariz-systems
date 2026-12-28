<x-filament-panels::page>
    <div style="display: grid; gap: 1rem;">
        <div>
            <x-filament::badge color="warning">Sample Dataset — dummy data only</x-filament::badge>
            <p style="margin-top: 0.5rem; color: #475569;">
                Placeholder analytics. Real SQL aggregations are deferred until transaction history is collected.
            </p>
        </div>

        <div style="display: grid; gap: 0.75rem; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));">
            @foreach ($analytics['summary'] as $card)
                <div style="border: 1px solid #e2e8f0; border-radius: 0.5rem; padding: 0.9rem; background: #ffffff;">
                    <div style="font-size: 0.8rem; color: #64748b;">{{ $card['label'] }}</div>
                    <div style="margin-top: 0.35rem; font-size: 1.25rem; font-weight: 700; color: #0f172a;">{{ $card['value'] }}</div>
                </div>
            @endforeach
        </div>

        <x-filament::section heading="Monthly Sales Performance (Sample Dataset)">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #e2e8f0; color: #475569;">
                            <th style="padding: 0.5rem;">Month</th>
                            <th style="padding: 0.5rem;">Orders</th>
                            <th style="padding: 0.5rem;">Units (kg)</th>
                            <th style="padding: 0.5rem;">Gross Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($analytics['monthly'] as $row)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 0.5rem;">{{ $row['month'] }}</td>
                                <td style="padding: 0.5rem;">{{ $row['orders'] }}</td>
                                <td style="padding: 0.5rem;">{{ number_format($row['units_kg'], 2) }} kg</td>
                                <td style="padding: 0.5rem;">₱{{ number_format($row['gross_sales'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section heading="Sales by Order Channel (Sample Dataset)">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #e2e8f0; color: #475569;">
                            <th style="padding: 0.5rem;">Channel</th>
                            <th style="padding: 0.5rem;">Orders</th>
                            <th style="padding: 0.5rem;">Share</th>
                            <th style="padding: 0.5rem;">Gross Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($analytics['channels'] as $row)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 0.5rem;">{{ $row['channel'] }}</td>
                                <td style="padding: 0.5rem;">{{ $row['orders'] }}</td>
                                <td style="padding: 0.5rem;">{{ $row['share'] }}</td>
                                <td style="padding: 0.5rem;">₱{{ number_format($row['gross_sales'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section heading="Top Products (Sample Dataset)">
            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="text-align: left; border-bottom: 1px solid #e2e8f0; color: #475569;">
                            <th style="padding: 0.5rem;">Product</th>
                            <th style="padding: 0.5rem;">Units Sold (kg)</th>
                            <th style="padding: 0.5rem;">Gross Sales</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($analytics['products'] as $row)
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td style="padding: 0.5rem;">{{ $row['product'] }}</td>
                                <td style="padding: 0.5rem;">{{ number_format($row['units_kg'], 2) }} kg</td>
                                <td style="padding: 0.5rem;">₱{{ number_format($row['gross_sales'], 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
