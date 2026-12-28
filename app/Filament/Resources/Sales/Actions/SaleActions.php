<?php

namespace App\Filament\Resources\Sales\Actions;

use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Services\FefoSalesService;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class SaleActions
{
    public static function fulfill(): Action
    {
        return Action::make('fulfill')
            ->label('Approve & Fulfill (FEFO)')
            ->icon(Heroicon::OutlinedCheckCircle)
            ->color('success')
            ->requiresConfirmation()
            ->modalHeading('Confirm FEFO picking and complete sale')
            ->modalDescription('Stock will be deducted from earliest-expiring eligible batches and the sale will be marked completed.')
            ->visible(fn (Sale $record): bool => (bool) auth()->user()?->can('fulfill', $record))
            ->action(function (Sale $record): void {
                $actor = auth()->user();

                if (! $actor || ! $actor->can('fulfill', $record)) {
                    abort(403);
                }

                try {
                    app(FefoSalesService::class)->completeSale($record, $actor);

                    Notification::make()
                        ->title('Sale completed')
                        ->body('FEFO stock was deducted and batch allocations were recorded.')
                        ->success()
                        ->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Cannot fulfil order')
                        ->body(self::firstError($exception))
                        ->danger()
                        ->send();
                }
            });
    }

    public static function reschedule(): Action
    {
        return Action::make('reschedule')
            ->label('Reschedule Date')
            ->icon(Heroicon::OutlinedCalendarDays)
            ->color('warning')
            ->modalHeading('Reschedule order')
            ->fillForm(fn (Sale $record): array => [
                'scheduled_date' => $record->scheduled_date->toDateString(),
                'reason' => null,
            ])
            ->schema([
                DatePicker::make('scheduled_date')
                    ->label('New pickup/delivery date')
                    ->required()
                    ->minDate(today()),
                Textarea::make('reason')
                    ->label('Reason (optional)')
                    ->rows(2),
            ])
            ->visible(fn (Sale $record): bool => (bool) auth()->user()?->can('reschedule', $record))
            ->action(function (array $data, Sale $record): void {
                $actor = auth()->user();

                if (! $actor || ! $actor->can('reschedule', $record)) {
                    abort(403);
                }

                try {
                    app(FefoSalesService::class)->rescheduleOrder(
                        $record,
                        Carbon::parse($data['scheduled_date']),
                        $data['reason'] ?? null,
                    );

                    Notification::make()
                        ->title('Order rescheduled')
                        ->body('The new date passed the fresh-stock check.')
                        ->success()
                        ->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Cannot reschedule order')
                        ->body(self::firstError($exception))
                        ->danger()
                        ->send();
                }
            });
    }

    public static function cancel(): Action
    {
        return Action::make('cancel')
            ->label(fn (Sale $record): string => $record->status === SaleStatus::Completed ? 'Void Sale' : 'Cancel Order')
            ->icon(Heroicon::OutlinedXCircle)
            ->color('danger')
            ->modalHeading(fn (Sale $record): string => $record->status === SaleStatus::Completed ? 'Void completed sale' : 'Cancel pending order')
            ->modalDescription(fn (Sale $record): string => $record->status === SaleStatus::Completed
                ? 'Voiding restores every deducted batch quantity back to stock.'
                : 'Pending stock was never deducted, so no stock is restored.')
            ->schema([
                Textarea::make('cancellation_reason')
                    ->label('Reason')
                    ->required()
                    ->rows(2),
            ])
            ->visible(fn (Sale $record): bool => (bool) auth()->user()?->can('cancel', $record))
            ->action(function (array $data, Sale $record): void {
                $actor = auth()->user();

                if (! $actor || ! $actor->can('cancel', $record)) {
                    abort(403);
                }

                try {
                    app(FefoSalesService::class)->cancelOrder($record, $actor, (string) $data['cancellation_reason']);

                    Notification::make()
                        ->title($record->status === SaleStatus::Completed ? 'Sale voided' : 'Order cancelled')
                        ->success()
                        ->send();
                } catch (ValidationException $exception) {
                    Notification::make()
                        ->title('Cannot update order')
                        ->body(self::firstError($exception))
                        ->danger()
                        ->send();
                }
            });
    }

    private static function firstError(ValidationException $exception): string
    {
        return (string) (collect($exception->errors())->flatten()->first() ?? 'The action could not be completed.');
    }
}
