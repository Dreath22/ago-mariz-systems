<?php

namespace App\Filament\Widgets;

use App\Support\DummyAnalytics;
use Filament\Widgets\ChartWidget;

class SalesPerformanceChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Weekly Sales Performance (Placeholder Data)';

    protected ?string $description = 'Sample Dataset — dummy data only. Real SQL aggregation is deferred.';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $sales = DummyAnalytics::weeklySales();

        return [
            'labels' => $sales['labels'],
            'datasets' => [
                [
                    'label' => 'Weekly Gross Sales (₱)',
                    'data' => $sales['values'],
                    'borderColor' => '#166534',
                    'backgroundColor' => 'rgba(22, 101, 52, 0.15)',
                    'fill' => true,
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
