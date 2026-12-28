<?php

namespace App\Filament\Pages;

use App\Support\DummyAnalytics;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;
use UnitEnum;

class Analytics extends Page
{
    protected static ?string $title = 'Sales Performance Analysis';

    protected static ?string $navigationLabel = 'Sales Performance';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Insights';

    protected static ?int $navigationSort = 5;

    protected string $view = 'filament.pages.analytics';

    public static function canAccess(): bool
    {
        return Gate::allows('view-analytics');
    }

    protected function getViewData(): array
    {
        return [
            'analytics' => DummyAnalytics::salesPerformance(),
        ];
    }
}
