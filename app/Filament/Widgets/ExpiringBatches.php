<?php

namespace App\Filament\Widgets;

use App\Support\DummyAnalytics;
use Filament\Widgets\Widget;

class ExpiringBatches extends Widget
{
    protected static ?int $sort = 3;

    protected string $view = 'filament.widgets.expiring-batches';

    protected int|string|array $columnSpan = 'full';

    /**
     * @return list<array{batch_code: string, product: string, remaining: string, days_left: int}>
     */
    public function getBatches(): array
    {
        return DummyAnalytics::expiringBatches();
    }
}
