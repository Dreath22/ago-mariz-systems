<?php

namespace App\Filament\Resources\Sales\Pages;

use App\Enums\OrderSource;
use App\Filament\Resources\Sales\SaleResource;
use App\Models\Sale;
use App\Models\User;
use App\Services\FefoSalesService;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CreateSale extends CreateRecord
{
    protected static string $resource = SaleResource::class;

    public function getTitle(): string
    {
        return 'Record Walk-In / Messenger / Phone Order';
    }

    protected function handleRecordCreation(array $data): Model
    {
        /** @var User $actor */
        $actor = auth()->user();

        $customer = filled($data['customer_id'] ?? null)
            ? User::query()->find($data['customer_id'])
            : null;

        $sale = app(FefoSalesService::class)->createStaffOrder(
            actor: $actor,
            source: OrderSource::from((string) $data['order_source']),
            customer: $customer,
            customerName: $data['customer_name'] ?? null,
            scheduledDate: Carbon::parse($data['scheduled_date'] ?? today()),
            items: $data['items'] ?? [],
            notes: $data['notes'] ?? null,
            completeImmediately: ($data['save_mode'] ?? 'pending') === 'complete',
        );

        return $sale;
    }

    protected function getRedirectUrl(): string
    {
        /** @var Sale $sale */
        $sale = $this->record;

        return SaleResource::getUrl('view', ['record' => $sale]);
    }
}
