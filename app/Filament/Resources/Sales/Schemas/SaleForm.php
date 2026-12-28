<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Enums\OrderSource;
use App\Models\Product;
use App\Models\User;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class SaleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order channel')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('order_source')
                                ->label('Order channel')
                                ->options(collect([OrderSource::WalkIn, OrderSource::Messenger, OrderSource::Phone])
                                    ->mapWithKeys(fn (OrderSource $source): array => [$source->value => $source->label()])
                                    ->all())
                                ->default(OrderSource::WalkIn->value)
                                ->required(),
                            Radio::make('save_mode')
                                ->label('Save as')
                                ->options([
                                    'pending' => 'Save as Pending Order',
                                    'complete' => 'Complete Sale Now (deduct FEFO stock)',
                                ])
                                ->default('pending')
                                ->inline()
                                ->required()
                                ->live(),
                            Select::make('customer_id')
                                ->label('Registered customer (optional)')
                                ->options(fn (): array => User::query()
                                    ->where('role', 'customer')
                                    ->orderBy('business_name')
                                    ->orderBy('name')
                                    ->get()
                                    ->mapWithKeys(fn (User $user): array => [$user->id => $user->business_name ?: $user->name])
                                    ->all())
                                ->searchable()
                                ->live()
                                ->placeholder('Walk-in / unregistered buyer'),
                            TextInput::make('customer_name')
                                ->label('Buyer / store name')
                                ->required(fn (Get $get): bool => blank($get('customer_id')))
                                ->visible(fn (Get $get): bool => blank($get('customer_id')))
                                ->maxLength(255),
                            DatePicker::make('scheduled_date')
                                ->label('Target pickup/delivery date')
                                ->default(today())
                                ->minDate(today())
                                ->required(fn (Get $get): bool => $get('save_mode') !== 'complete')
                                ->visible(fn (Get $get): bool => $get('save_mode') !== 'complete'),
                        ]),
                    ]),
                Section::make('Order items')
                    ->description('Stock is checked against batches that are still fresh for the target date.')
                    ->schema([
                        Repeater::make('items')
                            ->label('Products')
                            ->schema([
                                Select::make('product_id')
                                    ->label('Product')
                                    ->options(fn (): array => Product::query()
                                        ->where('is_active', true)
                                        ->orderBy('name')
                                        ->get()
                                        ->mapWithKeys(fn (Product $product): array => [$product->id => "{$product->name} ({$product->unit})"])
                                        ->all())
                                    ->searchable()
                                    ->required(),
                                TextInput::make('quantity')
                                    ->label('Quantity')
                                    ->numeric()
                                    ->step(0.01)
                                    ->minValue(0.01)
                                    ->required(),
                            ])
                            ->columns(2)
                            ->minItems(1)
                            ->defaultItems(1)
                            ->addActionLabel('Add product line')
                            ->columnSpanFull(),
                        Textarea::make('notes')
                            ->label('Delivery instructions / notes')
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
