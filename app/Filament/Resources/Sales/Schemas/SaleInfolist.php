<?php

namespace App\Filament\Resources\Sales\Schemas;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Services\FefoSalesService;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\View;
use Filament\Schemas\Schema;

class SaleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order details')
                    ->schema([
                        Grid::make(3)->schema([
                            TextEntry::make('reference_no')
                                ->label('Reference'),
                            TextEntry::make('buyer_name')
                                ->label('Buyer')
                                ->state(fn (Sale $record): string => $record->buyerName()),
                            TextEntry::make('order_source')
                                ->label('Channel')
                                ->badge()
                                ->formatStateUsing(fn (OrderSource|string $state): string => $state instanceof OrderSource ? $state->label() : OrderSource::from($state)->label())
                                ->color(fn (OrderSource|string $state): string => $state instanceof OrderSource ? $state->color() : OrderSource::from($state)->color()),
                            TextEntry::make('status')
                                ->badge()
                                ->formatStateUsing(fn (SaleStatus|string $state): string => $state instanceof SaleStatus ? $state->label() : SaleStatus::from($state)->label())
                                ->color(fn (SaleStatus|string $state): string => $state instanceof SaleStatus ? $state->color() : SaleStatus::from($state)->color()),
                            TextEntry::make('scheduled_date')
                                ->label('Scheduled date')
                                ->date('M j, Y'),
                            TextEntry::make('total_amount')
                                ->label('Total amount')
                                ->formatStateUsing(fn (mixed $state): string => '₱'.number_format((float) $state, 2)),
                            TextEntry::make('processor.name')
                                ->label('Processed by')
                                ->placeholder('—'),
                            TextEntry::make('completed_at')
                                ->label('Completed at')
                                ->dateTime()
                                ->placeholder('—'),
                            TextEntry::make('cancelled_at')
                                ->label('Cancelled at')
                                ->dateTime()
                                ->placeholder('—'),
                            TextEntry::make('cancellation_reason')
                                ->label('Cancellation / void reason')
                                ->placeholder('—'),
                        ]),
                        TextEntry::make('notes')
                            ->label('Notes & reschedule log')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
                Section::make('Ordered items')
                    ->schema([
                        RepeatableEntry::make('items')
                            ->label('')
                            ->schema([
                                TextEntry::make('product.name')
                                    ->label('Product'),
                                TextEntry::make('quantity')
                                    ->label('Quantity')
                                    ->numeric(decimalPlaces: 2),
                                TextEntry::make('unit_price')
                                    ->label('Unit price')
                                    ->formatStateUsing(fn (mixed $state): string => '₱'.number_format((float) $state, 2)),
                                TextEntry::make('subtotal')
                                    ->label('Subtotal')
                                    ->formatStateUsing(fn (mixed $state): string => '₱'.number_format((float) $state, 2)),
                                RepeatableEntry::make('allocations')
                                    ->label('Deducted batches (FEFO audit)')
                                    ->schema([
                                        TextEntry::make('batch.batch_code')
                                            ->label('Batch code'),
                                        TextEntry::make('batch.expiration_date')
                                            ->label('Expires')
                                            ->date('M j, Y'),
                                        TextEntry::make('quantity_deducted')
                                            ->label('Quantity deducted')
                                            ->numeric(decimalPlaces: 2),
                                    ])
                                    ->columns(3)
                                    ->columnSpanFull(),
                            ])
                            ->columns(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('FEFO Batch Picking Guide — Pull Earliest Expiring Batches First')
                    ->description('Read-only picking preview. Stock is deducted only when you click Approve & Fulfill (FEFO).')
                    ->visible(fn (Sale $record): bool => $record->status === SaleStatus::Pending)
                    ->schema([
                        View::make('filament.sales.fefo-picking-guide')
                            ->viewData(fn (Sale $record): array => [
                                'preview' => app(FefoSalesService::class)->previewFefoAllocation($record),
                            ]),
                    ]),
            ]);
    }
}
