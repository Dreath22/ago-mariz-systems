<?php

namespace Tests\Feature;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Filament\Resources\Sales\Pages\CreateSale;
use App\Filament\Resources\Sales\Pages\ListSales;
use App\Filament\Resources\Sales\Pages\ViewSale;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SaleResourceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-22 10:00:00');
    }

    public function test_customer_cannot_view_or_create_sales_in_the_admin_panel(): void
    {
        $customer = User::factory()->customer()->create();

        $this->assertFalse($customer->can('viewAny', Sale::class));
        $this->assertFalse($customer->can('create', Sale::class));
        $this->assertFalse($customer->canAccessPanel(Filament::getPanel('admin')));
    }

    public function test_staff_see_pending_completed_and_cancelled_tabs(): void
    {
        $staff = User::factory()->staff()->create();
        $pending = Sale::factory()->create(['reference_no' => 'ORD-PENDING-1']);
        $completed = Sale::factory()->completed()->create(['reference_no' => 'ORD-COMPLETE-1']);
        $cancelled = Sale::factory()->cancelled()->create(['reference_no' => 'ORD-CANCEL-1']);

        $this->actingAs($staff);

        Livewire::test(ListSales::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$pending])
            ->assertCanNotSeeTableRecords([$completed, $cancelled])
            ->set('activeTab', 'completed')
            ->assertCanSeeTableRecords([$completed])
            ->assertCanNotSeeTableRecords([$pending, $cancelled])
            ->set('activeTab', 'cancelled')
            ->assertCanSeeTableRecords([$cancelled])
            ->assertCanNotSeeTableRecords([$pending, $completed]);
    }

    public function test_staff_can_record_a_pending_walk_in_order_without_deducting_stock(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'selling_price' => 240, 'min_order_quantity' => 1]);
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 100,
        ]);

        $this->actingAs($staff);

        Livewire::test(CreateSale::class)
            ->fillForm([
                'order_source' => OrderSource::WalkIn->value,
                'save_mode' => 'pending',
                'customer_id' => null,
                'customer_name' => 'Walk-in Buyer',
                'scheduled_date' => '2026-12-24',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 20],
                ],
                'notes' => 'Pickup at 8:00 AM',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $sale = Sale::query()->firstOrFail();

        $this->assertSame('Walk-in Buyer', $sale->customer_name);
        $this->assertSame(OrderSource::WalkIn, $sale->order_source);
        $this->assertSame(SaleStatus::Pending, $sale->status);
        $this->assertSame('2026-12-24', $sale->scheduled_date->toDateString());
        $this->assertSame($staff->id, $sale->processed_by);
        $this->assertSame(1, $sale->items()->count());
        $this->assertSame('20.00', $sale->items()->firstOrFail()->quantity);
        $this->assertSame('100.00', $batch->refresh()->remaining_quantity);
    }

    public function test_staff_can_record_an_immediate_walk_in_sale_that_deducts_fefo_stock(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        $earliest = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-24',
            'remaining_quantity' => 10,
        ]);
        $later = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 20,
        ]);

        $this->actingAs($staff);

        Livewire::test(CreateSale::class)
            ->fillForm([
                'order_source' => OrderSource::Phone->value,
                'save_mode' => 'complete',
                'customer_id' => null,
                'customer_name' => 'Phone Buyer',
                'scheduled_date' => '2026-12-22',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 15],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $sale = Sale::query()->firstOrFail();

        $this->assertSame(SaleStatus::Completed, $sale->status);
        $this->assertSame(OrderSource::Phone, $sale->order_source);
        $this->assertSame('2026-12-22', $sale->scheduled_date->toDateString());
        $this->assertSame('0.00', $earliest->refresh()->remaining_quantity);
        $this->assertSame('15.00', $later->refresh()->remaining_quantity);
        $this->assertDatabaseCount('sale_item_batch_allocations', 2);
    }

    public function test_staff_can_link_a_registered_customer_to_a_messenger_order(): void
    {
        $staff = User::factory()->staff()->create();
        $customer = User::factory()->customer()->create(['business_name' => 'J&M Grocery Store']);
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $this->actingAs($staff);

        Livewire::test(CreateSale::class)
            ->fillForm([
                'order_source' => OrderSource::Messenger->value,
                'save_mode' => 'pending',
                'customer_id' => $customer->id,
                'customer_name' => null,
                'scheduled_date' => '2026-12-24',
                'items' => [
                    ['product_id' => $product->id, 'quantity' => 10],
                ],
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $sale = Sale::query()->firstOrFail();

        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('J&M Grocery Store', $sale->buyerName());
        $this->assertSame(OrderSource::Messenger, $sale->order_source);
        $this->assertSame('J&M Grocery Store', $sale->customer_name);
    }

    public function test_view_page_shows_the_read_only_fefo_picking_guide(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'min_order_quantity' => 1]);
        $earliest = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-20261224-01',
            'expiration_date' => '2026-12-24',
            'remaining_quantity' => 30,
        ]);
        $later = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-20261228-01',
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);
        $expired = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-20261221-01',
            'expiration_date' => '2026-12-21',
            'remaining_quantity' => 15,
        ]);

        $sale = Sale::factory()->create([
            'scheduled_date' => '2026-12-24',
            'customer_name' => 'Walk-in Buyer',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 45,
            'unit_price' => 240,
            'subtotal' => 10800,
        ]);

        $this->actingAs($staff);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->assertOk()
            ->assertSee('FEFO Batch Picking Guide')
            ->assertSee('BATCH-20261224-01')
            ->assertSee('BATCH-20261228-01')
            ->assertSee('BATCH-20261221-01')
            ->assertSee('Blocked batch');

        $this->assertSame('30.00', $earliest->refresh()->remaining_quantity);
        $this->assertSame('50.00', $later->refresh()->remaining_quantity);
        $this->assertSame('15.00', $expired->refresh()->remaining_quantity);
    }

    public function test_staff_can_fulfil_a_pending_order_from_the_view_page(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create(['scheduled_date' => '2026-12-24']);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 15,
            'unit_price' => 240,
            'subtotal' => 3600,
        ]);

        $this->actingAs($staff);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->callAction('fulfill')
            ->assertNotified();

        $this->assertSame(SaleStatus::Completed, $sale->refresh()->status);
        $this->assertSame('35.00', $batch->refresh()->remaining_quantity);
    }

    public function test_staff_can_reschedule_and_cancel_a_pending_order_from_the_view_page(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create(['scheduled_date' => '2026-12-24']);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 10,
            'unit_price' => 240,
            'subtotal' => 2400,
        ]);

        $this->actingAs($staff);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->callAction('reschedule', [
                'scheduled_date' => '2026-12-26',
                'reason' => 'Truck moved',
            ])
            ->assertNotified();

        $this->assertSame('2026-12-26', $sale->refresh()->scheduled_date->toDateString());

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->callAction('cancel', [
                'cancellation_reason' => 'Customer changed mind',
            ])
            ->assertNotified();

        $this->assertSame(SaleStatus::Cancelled, $sale->refresh()->status);
        $this->assertSame('Customer changed mind', $sale->cancellation_reason);
    }

    public function test_staff_cannot_void_a_completed_sale_but_admin_can(): void
    {
        $staff = User::factory()->staff()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create(['scheduled_date' => '2026-12-24']);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 20,
            'unit_price' => 240,
            'subtotal' => 4800,
        ]);

        $this->actingAs($staff);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->callAction('fulfill')
            ->assertNotified();

        $this->assertSame('30.00', $batch->refresh()->remaining_quantity);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->assertActionHidden('cancel')
            ->assertActionHidden('fulfill');

        $this->actingAs($admin);

        Livewire::test(ViewSale::class, ['record' => $sale->getKey()])
            ->assertActionVisible('cancel')
            ->callAction('cancel', [
                'cancellation_reason' => 'Wrong items delivered',
            ])
            ->assertNotified();

        $this->assertSame(SaleStatus::Cancelled, $sale->refresh()->status);
        $this->assertSame('50.00', $batch->refresh()->remaining_quantity);
    }
}
