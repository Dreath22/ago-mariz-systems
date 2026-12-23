<?php

namespace Tests\Feature;

use App\Enums\SaleStatus;
use App\Livewire\CatalogOrder;
use App\Livewire\OrderHistory;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PortalOrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-22 10:00:00');
    }

    public function test_guests_are_redirected_to_login_from_portal_pages(): void
    {
        $this->get('/portal')->assertRedirect('/login');
        $this->get('/portal/orders')->assertRedirect('/login');
    }

    public function test_staff_and_admin_are_redirected_to_the_admin_panel(): void
    {
        $staff = User::factory()->staff()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($staff)->get('/portal')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/portal/orders')->assertRedirect('/admin');
    }

    public function test_customer_sees_catalog_with_fresh_stock_for_the_selected_date(): void
    {
        $customer = User::factory()->customer()->create(['business_name' => 'J&M Grocery Store']);
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'selling_price' => 240, 'min_order_quantity' => 5]);

        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 80,
        ]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-21',
            'remaining_quantity' => 100,
        ]);

        $this->actingAs($customer)->get('/portal')
            ->assertOk()
            ->assertSee('Bulk Order Catalog')
            ->assertSee('Homemade Pork Longganisa')
            ->assertSee('80.00 kg available')
            ->assertDontSee('180.00 kg available');

        $this->actingAs($customer);

        Livewire::test(CatalogOrder::class)
            ->assertSee('80.00 kg available')
            ->set('scheduledDate', '2026-12-28')
            ->assertSee('Out of fresh stock for this date');
    }

    public function test_customer_can_submit_an_order_and_view_the_receipt(): void
    {
        $customer = User::factory()->customer()->create(['business_name' => 'J&M Grocery Store']);
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'selling_price' => 240, 'min_order_quantity' => 5]);
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 80,
        ]);

        $this->actingAs($customer);

        Livewire::test(CatalogOrder::class)
            ->set('quantities', [$product->id => 20])
            ->set('scheduledDate', '2026-12-24')
            ->set('notes', 'Pickup at 8:00 AM via multicab')
            ->call('submit')
            ->assertHasNoErrors()
            ->assertRedirect();

        $sale = Sale::query()->firstOrFail();

        $this->assertSame('ORD-20261222-0001', $sale->reference_no);
        $this->assertSame(SaleStatus::Pending, $sale->status);
        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('2026-12-24', $sale->scheduled_date->toDateString());
        $this->assertSame('4800.00', $sale->total_amount);
        $this->assertSame('80.00', $batch->refresh()->remaining_quantity);

        $this->get(route('portal.orders.show', $sale))
            ->assertOk()
            ->assertSee($sale->reference_no)
            ->assertSee('J&M Grocery Store')
            ->assertSee('Homemade Pork Longganisa')
            ->assertSee('4,800.00')
            ->assertSee('Pickup at 8:00 AM via multicab')
            ->assertSee('Pending');
    }

    public function test_customer_cannot_order_more_than_available_or_use_a_past_date(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 80,
        ]);

        $this->actingAs($customer);

        Livewire::test(CatalogOrder::class)
            ->set('quantities', [$product->id => 90])
            ->set('scheduledDate', '2026-12-24')
            ->call('submit')
            ->assertHasErrors('order');

        Livewire::test(CatalogOrder::class)
            ->set('quantities', [$product->id => 10])
            ->set('scheduledDate', '2026-12-21')
            ->call('submit')
            ->assertHasErrors('scheduledDate');

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_customer_can_reschedule_and_cancel_own_pending_order_through_the_portal(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-24',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 10,
            'unit_price' => 240,
            'subtotal' => 2400,
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderHistory::class)
            ->assertSee($sale->reference_no)
            ->call('openReschedule', $sale->id)
            ->set('newDate', '2026-12-26')
            ->set('rescheduleReason', 'Truck schedule moved')
            ->call('saveReschedule')
            ->assertHasNoErrors();

        $sale->refresh();
        $this->assertSame('2026-12-26', $sale->scheduled_date->toDateString());
        $this->assertStringContainsString('Order updated from Dec 24, 2026 to Dec 26, 2026', $sale->notes);

        Livewire::test(OrderHistory::class)
            ->call('openReschedule', $sale->id)
            ->set('newDate', '2026-12-29')
            ->call('saveReschedule')
            ->assertHasErrors('reschedule');

        $this->assertSame('2026-12-26', $sale->refresh()->scheduled_date->toDateString());

        Livewire::test(OrderHistory::class)
            ->call('openCancel', $sale->id)
            ->set('cancelReason', 'Changed plan')
            ->call('confirmCancel')
            ->assertHasNoErrors();

        $sale->refresh();
        $this->assertSame(SaleStatus::Cancelled, $sale->status);
        $this->assertSame('Changed plan', $sale->cancellation_reason);
    }

    public function test_customer_can_edit_items_and_date_of_own_pending_order_from_the_portal(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'selling_price' => 240, 'min_order_quantity' => 5]);
        $extra = Product::factory()->create(['name' => 'Pork Tocino', 'selling_price' => 260, 'min_order_quantity' => 1]);

        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-23',
            'remaining_quantity' => 100,
        ]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 120,
        ]);
        ProductBatch::factory()->for($extra)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 30,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-23',
            'total_amount' => 36000,
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 150,
            'unit_price' => 240,
            'subtotal' => 36000,
        ]);

        $this->actingAs($customer);

        Livewire::test(OrderHistory::class)
            ->call('openReschedule', $sale->id)
            ->assertSet('editItems', [$product->id => '150'])
            ->set('newDate', '2026-12-24')
            ->call('saveReschedule')
            ->assertHasErrors('reschedule');

        $this->assertSame('2026-12-23', $sale->refresh()->scheduled_date->toDateString());
        $this->assertSame('36000.00', $sale->total_amount);

        Livewire::test(OrderHistory::class)
            ->call('openReschedule', $sale->id)
            ->set('newDate', '2026-12-24')
            ->set('editItems', [$product->id => '100'])
            ->set('productToAdd', $extra->id)
            ->call('addProduct')
            ->set('editItems.'.$extra->id, '10')
            ->call('saveReschedule')
            ->assertHasNoErrors();

        $sale->refresh();
        $this->assertSame('2026-12-24', $sale->scheduled_date->toDateString());
        $this->assertSame('26600.00', $sale->total_amount);
        $this->assertSame(2, $sale->items()->count());
        $this->assertStringContainsString('Order updated from Dec 23, 2026 to Dec 24, 2026', $sale->notes);
    }

    public function test_completed_orders_cannot_be_rescheduled_or_cancelled_from_the_portal(): void
    {
        $customer = User::factory()->customer()->create();
        $sale = Sale::factory()->completed()->create(['customer_id' => $customer->id]);

        $this->actingAs($customer);

        Livewire::test(OrderHistory::class)
            ->call('openReschedule', $sale->id)
            ->assertForbidden();

        Livewire::test(OrderHistory::class)
            ->call('openCancel', $sale->id)
            ->assertForbidden();

        $this->assertSame(SaleStatus::Completed, $sale->refresh()->status);
    }

    public function test_customer_cannot_view_another_customers_receipt(): void
    {
        $owner = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();
        $sale = Sale::factory()->create(['customer_id' => $owner->id]);

        $this->actingAs($other)
            ->get(route('portal.orders.show', $sale))
            ->assertForbidden();

        $this->actingAs($owner)
            ->get(route('portal.orders.show', $sale))
            ->assertOk();
    }

    public function test_order_history_lists_only_the_signed_in_customers_orders(): void
    {
        $owner = User::factory()->customer()->create();
        $other = User::factory()->customer()->create();
        $ownSale = Sale::factory()->create(['customer_id' => $owner->id, 'reference_no' => 'ORD-20261222-0001']);
        $otherSale = Sale::factory()->create(['customer_id' => $other->id, 'reference_no' => 'ORD-20261222-0002']);

        $this->actingAs($owner)
            ->get('/portal/orders')
            ->assertOk()
            ->assertSee($ownSale->reference_no)
            ->assertDontSee($otherSale->reference_no);
    }
}
