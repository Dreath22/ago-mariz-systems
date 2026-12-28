<?php

namespace App\Filament\Widgets;

use App\Models\User;
use App\Support\DummyAnalytics;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $user = auth()->user();
        $isAdmin = $user instanceof User && $user->isAdmin();

        $kpis = $isAdmin ? DummyAnalytics::adminKpis() : DummyAnalytics::staffKpis();

        return array_map(function (array $kpi): Stat {
            $icon = match ($kpi['icon']) {
                'cube' => Heroicon::OutlinedCube,
                'warning' => Heroicon::OutlinedExclamationTriangle,
                'cart' => Heroicon::OutlinedShoppingCart,
                'money' => Heroicon::OutlinedBanknotes,
                default => Heroicon::OutlinedArchiveBox,
            };

            return Stat::make($kpi['label'], $kpi['value'])
                ->description($kpi['description'])
                ->descriptionIcon($icon)
                ->color($kpi['color']);
        }, $kpis);
    }
}
