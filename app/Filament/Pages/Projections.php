<?php

namespace App\Filament\Pages;

use App\Support\DummyAnalytics;
use BackedEnum;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Gate;
use UnitEnum;

class Projections extends Page
{
    protected static ?string $title = 'SMA Sales Projections';

    protected static ?string $navigationLabel = 'SMA Projections';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPresentationChartLine;

    protected static string|UnitEnum|null $navigationGroup = 'Insights';

    protected static ?int $navigationSort = 6;

    protected string $view = 'filament.pages.projections';

    public static function canAccess(): bool
    {
        return Gate::allows('view-projections');
    }

    protected function getViewData(): array
    {
        return [
            'projections' => DummyAnalytics::smaProjections(),
        ];
    }
}
