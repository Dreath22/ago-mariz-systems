<?php

namespace App\Filament\Resources\Sales\Tables;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Filament\Resources\Sales\Actions\SaleActions;
use App\Models\Sale;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class SalesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('scheduled_date', 'asc')
            ->columns([
                TextColumn::make('reference_no')
                    ->label('Reference')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('buyer_name')
                    ->label('Buyer')
                    ->state(fn (Sale $record): string => $record->buyerName())
                    ->searchable(query: fn (Builder $query, string $search): Builder => $query->where(function (Builder $query) use ($search): void {
                        $query->where('customer_name', 'like', "%{$search}%")
                            ->orWhereHas('customer', fn (Builder $query): Builder => $query->where('business_name', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%"));
                    })),
                TextColumn::make('order_source')
                    ->label('Channel')
                    ->badge()
                    ->formatStateUsing(fn (OrderSource|string $state): string => $state instanceof OrderSource ? $state->label() : OrderSource::from($state)->label())
                    ->color(fn (OrderSource|string $state): string => $state instanceof OrderSource ? $state->color() : OrderSource::from($state)->color()),
                TextColumn::make('status')
                    ->badge()
                    ->formatStateUsing(fn (SaleStatus|string $state): string => $state instanceof SaleStatus ? $state->label() : SaleStatus::from($state)->label())
                    ->color(fn (SaleStatus|string $state): string => $state instanceof SaleStatus ? $state->color() : SaleStatus::from($state)->color()),
                TextColumn::make('scheduled_date')
                    ->label('Scheduled')
                    ->date('M j, Y')
                    ->sortable(),
                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn (mixed $state): string => '₱'.number_format((float) $state, 2))
                    ->sortable(),
                TextColumn::make('notes')
                    ->label('Notes')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('order_source')
                    ->label('Channel')
                    ->options(collect(OrderSource::cases())
                        ->mapWithKeys(fn (OrderSource $source): array => [$source->value => $source->label()])
                        ->all()),
            ])
            ->recordActions([
                ViewAction::make(),
                SaleActions::fulfill(),
                SaleActions::reschedule(),
                SaleActions::cancel(),
            ])
            ->toolbarActions([]);
    }
}
