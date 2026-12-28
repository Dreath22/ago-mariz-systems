<?php

namespace App\Support;

/**
 * Hardcoded placeholder analytics until real transaction history is available.
 * Do not replace these arrays with SQL aggregations or SMA calculations yet.
 */
class DummyAnalytics
{
    /**
     * Weekly gross sales for the dashboard chart (sample dataset).
     *
     * @return array{labels: list<string>, values: list<float>}
     */
    public static function weeklySales(): array
    {
        return [
            'labels' => ['Week 1', 'Week 2', 'Week 3', 'Week 4', 'Week 5', 'Week 6', 'Week 7', 'Week 8'],
            'values' => [312000, 348500, 336000, 371000, 356500, 395000, 402000, 412500],
        ];
    }

    /**
     * Admin dashboard KPI cards (sample dataset).
     *
     * @return list<array{label: string, value: string, description: string, color: string, icon: string}>
     */
    public static function adminKpis(): array
    {
        return [
            [
                'label' => 'Total Sellable Stock',
                'value' => '2,450.00 kg',
                'description' => 'Across 14 active batches',
                'color' => 'success',
                'icon' => 'cube',
            ],
            [
                'label' => 'Expiring Within 3 Days',
                'value' => '320.00 kg',
                'description' => 'Prioritize for today’s orders',
                'color' => 'warning',
                'icon' => 'warning',
            ],
            [
                'label' => 'Pending Grocery Orders',
                'value' => '4 Orders',
                'description' => '₱68,400.00 total value',
                'color' => 'info',
                'icon' => 'cart',
            ],
            [
                'label' => 'Weekly Gross Sales',
                'value' => '₱412,500.00',
                'description' => '+8.4% vs last week',
                'color' => 'success',
                'icon' => 'money',
            ],
        ];
    }

    /**
     * Staff dashboard KPI cards (operational only, sample dataset).
     *
     * @return list<array{label: string, value: string, description: string, color: string, icon: string}>
     */
    public static function staffKpis(): array
    {
        return [
            [
                'label' => 'Pending Orders to Pack',
                'value' => '4 Orders',
                'description' => '2 scheduled today, 2 upcoming',
                'color' => 'info',
                'icon' => 'cart',
            ],
            [
                'label' => 'Batches Expiring Within 3 Days',
                'value' => '3 Batches',
                'description' => '320.00 kg — prioritize for today’s orders',
                'color' => 'warning',
                'icon' => 'warning',
            ],
            [
                'label' => 'Expired Stock Blocked',
                'value' => '1 Batch',
                'description' => '15.00 kg — quarantine, do not pick',
                'color' => 'danger',
                'icon' => 'archive',
            ],
        ];
    }

    /**
     * Batches expiring soon for the dashboard FEFO priority list (sample dataset).
     *
     * @return list<array{batch_code: string, product: string, remaining: string, days_left: int}>
     */
    public static function expiringBatches(): array
    {
        return [
            [
                'batch_code' => 'BATCH-20261220-02',
                'product' => 'Homemade Pork Longganisa',
                'remaining' => '50.00 kg',
                'days_left' => 2,
            ],
            [
                'batch_code' => 'BATCH-20261221-01',
                'product' => 'Sweet Pork Tocino',
                'remaining' => '120.00 kg',
                'days_left' => 2,
            ],
            [
                'batch_code' => 'BATCH-20261222-01',
                'product' => 'Beef Tapa',
                'remaining' => '150.00 kg',
                'days_left' => 3,
            ],
        ];
    }

    /**
     * Sales Performance Analysis placeholder data.
     *
     * @return array{
     *     summary: list<array{label: string, value: string}>,
     *     monthly: list<array{month: string, orders: int, units_kg: float, gross_sales: float}>,
     *     channels: list<array{channel: string, orders: int, share: string, gross_sales: float}>,
     *     products: list<array{product: string, units_kg: float, gross_sales: float}>
     * }
     */
    public static function salesPerformance(): array
    {
        return [
            'summary' => [
                ['label' => 'Total Gross Sales (Sample)', 'value' => '₱2,933,500.00'],
                ['label' => 'Orders Fulfilled (Sample)', 'value' => '86'],
                ['label' => 'Average Order Value (Sample)', 'value' => '₱34,110.47'],
                ['label' => 'Top Channel (Sample)', 'value' => 'Customer Portal'],
            ],
            'monthly' => [
                ['month' => 'Jul 2026', 'orders' => 18, 'units_kg' => 860.00, 'gross_sales' => 612000.00],
                ['month' => 'Aug 2026', 'orders' => 20, 'units_kg' => 940.00, 'gross_sales' => 684500.00],
                ['month' => 'Sep 2026', 'orders' => 22, 'units_kg' => 1020.00, 'gross_sales' => 748000.00],
                ['month' => 'Oct 2026', 'orders' => 24, 'units_kg' => 1110.00, 'gross_sales' => 801000.00],
                ['month' => 'Nov 2026', 'orders' => 26, 'units_kg' => 1190.00, 'gross_sales' => 866000.00],
                ['month' => 'Dec 2026', 'orders' => 28, 'units_kg' => 1260.00, 'gross_sales' => 912000.00],
            ],
            'channels' => [
                ['channel' => 'Customer Portal', 'orders' => 36, 'share' => '42%', 'gross_sales' => 1235000.00],
                ['channel' => 'Walk-In', 'orders' => 24, 'share' => '28%', 'gross_sales' => 821000.00],
                ['channel' => 'Messenger', 'orders' => 16, 'share' => '18%', 'gross_sales' => 529500.00],
                ['channel' => 'Phone', 'orders' => 10, 'share' => '12%', 'gross_sales' => 358000.00],
            ],
            'products' => [
                ['product' => 'Homemade Pork Longganisa', 'units_kg' => 1580.00, 'gross_sales' => 948000.00],
                ['product' => 'Sweet Pork Tocino', 'units_kg' => 1320.00, 'gross_sales' => 874500.00],
                ['product' => 'Beef Tapa', 'units_kg' => 980.00, 'gross_sales' => 808500.00],
                ['product' => 'Pork Siomai', 'units_kg' => 1500.00, 'gross_sales' => 302500.00],
            ],
        ];
    }

    /**
     * Simple Moving Average (3-month) projection placeholder data.
     *
     * @return array{
     *     summary: list<array{label: string, value: string}>,
     *     rows: list<array{month: string, actual_sales: float|null, sma_projection: float|null}>
     * }
     */
    public static function smaProjections(): array
    {
        return [
            'summary' => [
                ['label' => '3-Month Simple Moving Average (Sample)', 'value' => '₱859,666.67'],
                ['label' => 'Projected Next Month (Sample)', 'value' => '₱859,666.67'],
                ['label' => 'Trend (Sample)', 'value' => 'Upward'],
            ],
            'rows' => [
                ['month' => 'Jul 2026', 'actual_sales' => 612000.00, 'sma_projection' => null],
                ['month' => 'Aug 2026', 'actual_sales' => 684500.00, 'sma_projection' => null],
                ['month' => 'Sep 2026', 'actual_sales' => 748000.00, 'sma_projection' => null],
                ['month' => 'Oct 2026', 'actual_sales' => 801000.00, 'sma_projection' => 681500.00],
                ['month' => 'Nov 2026', 'actual_sales' => 866000.00, 'sma_projection' => 744500.00],
                ['month' => 'Dec 2026', 'actual_sales' => 912000.00, 'sma_projection' => 805000.00],
                ['month' => 'Jan 2027 (Projected)', 'actual_sales' => null, 'sma_projection' => 859666.67],
                ['month' => 'Feb 2027 (Projected)', 'actual_sales' => null, 'sma_projection' => 879222.22],
            ],
        ];
    }
}
