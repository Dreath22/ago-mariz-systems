<?php

namespace App\Filament\Resources\ProductBatches\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProductBatchForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('product_id')
                    ->label('Product')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('batch_code')
                    ->label('Batch code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('initial_quantity')
                    ->label('Initial quantity')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->step(0.01),
                TextInput::make('remaining_quantity')
                    ->label('Remaining quantity')
                    ->numeric()
                    ->minValue(0)
                    ->required()
                    ->step(0.01),
                DatePicker::make('production_date')
                    ->label('Production date')
                    ->required(),
                DatePicker::make('expiration_date')
                    ->label('Expiration date')
                    ->required(),
            ]);
    }
}
