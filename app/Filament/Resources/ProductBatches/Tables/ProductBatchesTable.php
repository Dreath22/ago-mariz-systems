<?php

namespace App\Filament\Resources\ProductBatches\Tables;

use App\Models\ProductBatch;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductBatchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('expiration_date', 'asc')
            ->columns([
                TextColumn::make('batch_code')
                    ->label('Batch code')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('product.name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->state(fn (ProductBatch $record): string => $record->status()->label())
                    ->color(fn (ProductBatch $record): string => $record->status()->color()),
                TextColumn::make('remaining_quantity')
                    ->label('Remaining')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                TextColumn::make('initial_quantity')
                    ->label('Initial')
                    ->numeric(decimalPlaces: 2)
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('production_date')
                    ->label('Production date')
                    ->date()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('expiration_date')
                    ->label('Expiration date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('product')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
