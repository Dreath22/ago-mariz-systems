<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Enums\SaleStatus;
use App\Filament\Resources\Sales\SaleResource;
use App\Models\Sale;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListSales extends ListRecords
{
    protected static string $resource = SaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->label('Record Walk-In / Messenger / Phone Order'),
        ];
    }

    public function getTabs(): array
    {
        return [
            'pending' => Tab::make('Pending Orders')
                ->badge(Sale::query()->where('status', SaleStatus::Pending)->count())
                ->query(fn (Builder $query): Builder => $query->where('status', SaleStatus::Pending)),
            'completed' => Tab::make('Completed Sales')
                ->badge(Sale::query()->where('status', SaleStatus::Completed)->count())
                ->query(fn (Builder $query): Builder => $query->where('status', SaleStatus::Completed)),
            'cancelled' => Tab::make('Cancelled')
                ->badge(Sale::query()->where('status', SaleStatus::Cancelled)->count())
                ->query(fn (Builder $query): Builder => $query->where('status', SaleStatus::Cancelled)),
        ];
    }
}
