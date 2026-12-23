<?php

namespace Tests\Feature;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\User;
use App\Services\FefoSalesService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class FefoSalesServiceTest extends TestCase
{
    use RefreshDatabase;

    private FefoSalesService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-22 10:00:00');
        $this->service = app(FefoSalesService::class);
    }

    public function test_available_stock_counts_only_fresh_batches_for_the_target_date(): void
    {
        $product = Product::factory()->create();

        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-23',
            'remaining_quantity' => 20,
        ]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-22',
            'remaining_quantity' => 15,
        ]);
        ProductBatch::factory()->for($product)->depleted()->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 0,
        ]);

        $this->assertSame(20.0, $this->service->availableStock($product, '2026-12-22'));
        $this->assertSame(0.0, $this->service->availableStock($product, '2026-12-23'));
    }

    public function test_customer_can_place_a_pending_order_without_deducting_stock(): void
    {
        $customer = User::factory()->customer()->create(['business_name' => 'J&M Grocery Store']);
        $product = Product::factory()->create(['selling_price' => 240, 'min_order_quantity' => 5]);
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 100,
        ]);

        $sale = $this->service->createPendingOrder(
            customer: $customer,
            scheduledDate: Carbon::parse('2026-12-24'),
            items: [['product_id' => $product->id, 'quantity' => 80]],
            notes: 'Pickup at 8:00 AM via multicab',
        );

        $this->assertSame('ORD-20261222-0001', $sale->reference_no);
        $this->assertSame(SaleStatus::Pending, $sale->status);
        $this->assertSame(OrderSource::CustomerPortal, $sale->order_source);
        $this->assertSame($customer->id, $sale->customer_id);
        $this->assertSame('2026-12-24', $sale->scheduled_date->toDateString());
        $this->assertSame('19200.00', $sale->total_amount);
        $this->assertSame('Pickup at 8:00 AM via multicab', $sale->notes);

        $item = $sale->items->first();
        $this->assertSame('80.00', $item->quantity);
        $this->assertSame('240.00', $item->unit_price);
        $this->assertSame('19200.00', $item->subtotal);

        $this->assertSame('100.00', $batch->refresh()->remaining_quantity);
    }

    public function test_order_is_blocked_when_stock_for_the_scheduled_date_is_short(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 50,
        ]);

        try {
            $this->service->createPendingOrder($customer, Carbon::parse('2026-12-24'), [
                ['product_id' => $product->id, 'quantity' => 60],
            ]);
            $this->fail('Expected a validation error for short stock.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('Only 50.00 kg', $exception->errors()['order'][0]);
        }

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_order_requires_minimum_quantity_and_a_date_of_today_or_later(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['min_order_quantity' => 10]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-30',
            'remaining_quantity' => 100,
        ]);

        try {
            $this->service->createPendingOrder($customer, Carbon::parse('2026-12-24'), [
                ['product_id' => $product->id, 'quantity' => 5],
            ]);
            $this->fail('Expected a minimum quantity error.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('minimum order', $exception->errors()['order'][0]);
        }

        try {
            $this->service->createPendingOrder($customer, Carbon::parse('2026-12-21'), [
                ['product_id' => $product->id, 'quantity' => 10],
            ]);
            $this->fail('Expected a past date error.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('scheduled_date', $exception->errors());
        }

        $this->assertDatabaseCount('sales', 0);
    }

    public function test_preview_allocates_earliest_expiry_first_and_is_read_only(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create();

        $later = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 40,
        ]);
        $earliest = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-24',
            'remaining_quantity' => 30,
        ]);
        $expired = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-22',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-23',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 50,
            'unit_price' => 100,
            'subtotal' => 5000,
        ]);

        $preview = $this->service->previewFefoAllocation($sale);

        $this->assertCount(1, $preview);
        $this->assertSame(0.0, $preview[0]['shortage']);
        $this->assertSame([$earliest->id, $later->id], array_map(fn (array $pick): int => $pick['batch']->id, $preview[0]['picks']));
        $this->assertSame([30.0, 20.0], array_map(fn (array $pick): float => $pick['quantity'], $preview[0]['picks']));
        $this->assertCount(1, $preview[0]['blocked']);
        $this->assertSame($expired->id, $preview[0]['blocked'][0]->id);

        $this->assertSame('30.00', $earliest->refresh()->remaining_quantity);
        $this->assertSame('40.00', $later->refresh()->remaining_quantity);
        $this->assertSame('50.00', $expired->refresh()->remaining_quantity);
    }

    public function test_completing_a_sale_deducts_fefo_batches_with_spillover_and_records_allocations(): void
    {
        $customer = User::factory()->customer()->create();
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create();

        $expired = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-22',
            'remaining_quantity' => 100,
        ]);
        $firstBatch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-24',
            'remaining_quantity' => 30,
        ]);
        $secondBatch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-23',
        ]);
        $item = SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 45,
            'unit_price' => 100,
            'subtotal' => 4500,
        ]);

        $completed = $this->service->completeSale($sale, $staff);

        $this->assertSame(SaleStatus::Completed, $completed->status);
        $this->assertNotNull($completed->completed_at);
        $this->assertSame($staff->id, $completed->processed_by);

        $this->assertSame('0.00', $firstBatch->refresh()->remaining_quantity);
        $this->assertSame('35.00', $secondBatch->refresh()->remaining_quantity);
        $this->assertSame('100.00', $expired->refresh()->remaining_quantity);

        $allocations = $item->allocations()->orderBy('id')->get();
        $this->assertCount(2, $allocations);
        $this->assertSame($firstBatch->id, $allocations[0]->product_batch_id);
        $this->assertSame('30.00', $allocations[0]->quantity_deducted);
        $this->assertSame($secondBatch->id, $allocations[1]->product_batch_id);
        $this->assertSame('15.00', $allocations[1]->quantity_deducted);
    }

    public function test_completing_with_insufficient_stock_rolls_back_all_deductions(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create();

        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 20,
        ]);

        $sale = Sale::factory()->create(['scheduled_date' => '2026-12-24']);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 30,
            'unit_price' => 100,
            'subtotal' => 3000,
        ]);

        try {
            $this->service->completeSale($sale, $staff);
            $this->fail('Expected a shortage validation error.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('fulfillment', $exception->errors());
        }

        $this->assertSame('20.00', $batch->refresh()->remaining_quantity);
        $this->assertDatabaseCount('sale_item_batch_allocations', 0);
        $this->assertSame(SaleStatus::Pending, $sale->refresh()->status);
    }

    public function test_completed_sale_cannot_be_completed_again(): void
    {
        $staff = User::factory()->staff()->create();
        $product = Product::factory()->create();
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create(['scheduled_date' => '2026-12-24']);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 10,
            'unit_price' => 100,
            'subtotal' => 1000,
        ]);

        $this->service->completeSale($sale, $staff);

        $this->expectException(ValidationException::class);
        $this->service->completeSale($sale->refresh(), $staff);
    }

    public function test_rescheduling_checks_fresh_stock_for_the_new_date_and_logs_the_change(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create();
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-26',
            'remaining_quantity' => 100,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-23',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 50,
            'unit_price' => 100,
            'subtotal' => 5000,
        ]);

        $rescheduled = $this->service->rescheduleOrder($sale, Carbon::parse('2026-12-24'), 'Delivery truck moved');

        $this->assertSame('2026-12-24', $rescheduled->scheduled_date->toDateString());
        $this->assertStringContainsString('Rescheduled from Dec 23, 2026 to Dec 24, 2026', $rescheduled->notes);
        $this->assertStringContainsString('Reason: Delivery truck moved', $rescheduled->notes);

        try {
            $this->service->rescheduleOrder($rescheduled, Carbon::parse('2026-12-27'));
            $this->fail('Expected a validation error for expired stock on the new date.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('Cannot move to Dec 27, 2026', $exception->errors()['reschedule'][0]);
        }

        $this->assertSame('2026-12-24', $rescheduled->refresh()->scheduled_date->toDateString());
    }

    public function test_updating_pending_order_items_checks_fresh_stock_for_the_new_date(): void
    {
        $customer = User::factory()->customer()->create();
        $product = Product::factory()->create(['name' => 'Homemade Pork Longganisa', 'min_order_quantity' => 5]);
        $otherProduct = Product::factory()->create(['name' => 'Pork Tocino', 'min_order_quantity' => 1]);

        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-23',
            'remaining_quantity' => 100,
        ]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 120,
        ]);
        ProductBatch::factory()->for($otherProduct)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 20,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-23',
            'total_amount' => 30000,
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 150,
            'unit_price' => 200,
            'subtotal' => 30000,
        ]);

        try {
            $this->service->updatePendingOrder($sale, Carbon::parse('2026-12-24'), [
                ['product_id' => $product->id, 'quantity' => 150],
            ]);
            $this->fail('Expected a validation error for short stock on the new date.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('Only 120.00 kg of Homemade Pork Longganisa is available for Dec 24, 2026.', $exception->errors()['reschedule'][0]);
        }

        $this->assertSame('2026-12-23', $sale->refresh()->scheduled_date->toDateString());
        $this->assertSame(1, $sale->items()->count());

        $updated = $this->service->updatePendingOrder($sale, Carbon::parse('2026-12-24'), [
            ['product_id' => $product->id, 'quantity' => 100],
            ['product_id' => $otherProduct->id, 'quantity' => 10],
        ], 'Reduced to match fresh stock');

        $this->assertSame('2026-12-24', $updated->scheduled_date->toDateString());
        $this->assertSame(2, $updated->items()->count());
        $this->assertStringContainsString('Order updated from Dec 23, 2026 to Dec 24, 2026', $updated->notes);
        $this->assertStringContainsString('Reason: Reduced to match fresh stock', $updated->notes);

        $expectedTotal = 100 * (float) $product->selling_price + 10 * (float) $otherProduct->selling_price;
        $this->assertSame(number_format($expectedTotal, 2, '.', ''), $updated->total_amount);
    }

    public function test_completed_order_cannot_be_edited(): void
    {
        $product = Product::factory()->create(['min_order_quantity' => 1]);
        ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->completed()->create(['scheduled_date' => '2026-12-24']);

        $this->expectException(ValidationException::class);
        $this->service->updatePendingOrder($sale, Carbon::parse('2026-12-24'), [
            ['product_id' => $product->id, 'quantity' => 10],
        ]);
    }

    public function test_customer_can_only_cancel_their_own_pending_order(): void
    {
        $owner = User::factory()->customer()->create();
        $otherCustomer = User::factory()->customer()->create();
        $product = Product::factory()->create();
        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $owner->id,
            'scheduled_date' => '2026-12-24',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 10,
            'unit_price' => 100,
            'subtotal' => 1000,
        ]);

        try {
            $this->service->cancelOrder($sale, $otherCustomer, 'Not mine');
            $this->fail('Expected an authorization error.');
        } catch (AuthorizationException) {
            $this->assertSame(SaleStatus::Pending, $sale->refresh()->status);
        }

        $cancelled = $this->service->cancelOrder($sale, $owner, 'Ordered by mistake');

        $this->assertSame(SaleStatus::Cancelled, $cancelled->status);
        $this->assertSame('Ordered by mistake', $cancelled->cancellation_reason);
        $this->assertNotNull($cancelled->cancelled_at);
        $this->assertSame('50.00', $batch->refresh()->remaining_quantity);
    }

    public function test_only_admin_can_void_a_completed_sale_and_stock_is_restored(): void
    {
        $customer = User::factory()->customer()->create();
        $staff = User::factory()->staff()->create();
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $batch = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-28',
            'remaining_quantity' => 50,
        ]);

        $sale = Sale::factory()->create([
            'customer_id' => $customer->id,
            'scheduled_date' => '2026-12-24',
        ]);
        SaleItem::factory()->for($sale)->create([
            'product_id' => $product->id,
            'quantity' => 15,
            'unit_price' => 100,
            'subtotal' => 1500,
        ]);

        $completed = $this->service->completeSale($sale, $staff);
        $this->assertSame('35.00', $batch->refresh()->remaining_quantity);

        try {
            $this->service->cancelOrder($completed, $staff, 'Void attempt');
            $this->fail('Expected staff to be blocked from voiding.');
        } catch (AuthorizationException) {
            $this->assertSame(SaleStatus::Completed, $completed->refresh()->status);
        }

        try {
            $this->service->cancelOrder($completed, $customer, 'Void attempt');
            $this->fail('Expected customer to be blocked from voiding.');
        } catch (AuthorizationException) {
            $this->assertSame(SaleStatus::Completed, $completed->refresh()->status);
        }

        $voided = $this->service->cancelOrder($completed, $admin, 'Wrong items delivered');

        $this->assertSame(SaleStatus::Cancelled, $voided->status);
        $this->assertSame('Wrong items delivered', $voided->cancellation_reason);
        $this->assertSame('50.00', $batch->refresh()->remaining_quantity);
        $this->assertDatabaseCount('sale_item_batch_allocations', 1);
    }
}
