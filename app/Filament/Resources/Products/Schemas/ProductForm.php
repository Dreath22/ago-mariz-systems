<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                TextInput::make('sku')
                    ->label('SKU')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                TextInput::make('unit')
                    ->required()
                    ->default('kg')
                    ->maxLength(50),
                TextInput::make('selling_price')
                    ->label('Selling price')
                    ->numeric()
                    ->prefix('₱')
                    ->minValue(0)
                    ->required()
                    ->step(0.01),
                TextInput::make('min_order_quantity')
                    ->label('Minimum order quantity')
                    ->numeric()
                    ->default(1)
                    ->minValue(0)
                    ->required()
                    ->step(0.01),
                TextInput::make('expiry_warning_days')
                    ->label('Expiry warning (days)')
                    ->helperText('Batches expiring within this many days show as Expiring Soon.')
                    ->numeric()
                    ->integer()
                    ->default(3)
                    ->minValue(0)
                    ->required(),
                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
