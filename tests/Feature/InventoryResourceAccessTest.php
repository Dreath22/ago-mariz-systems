<?php

namespace Tests\Feature;

use App\Filament\Resources\ProductBatches\Pages\CreateProductBatch;
use App\Filament\Resources\ProductBatches\Pages\ListProductBatches;
use App\Filament\Resources\Products\Pages\CreateProduct;
use App\Filament\Resources\Products\Pages\ListProducts;
use App\Models\Product;
use App\Models\ProductBatch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class InventoryResourceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_create_products(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin);

        Livewire::test(ListProducts::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$product]);

        Livewire::test(CreateProduct::class)
            ->fillForm([
                'name' => 'Homemade Longganisa',
                'sku' => 'LON-001',
                'unit' => 'kg',
                'selling_price' => 240,
                'min_order_quantity' => 1,
                'expiry_warning_days' => 3,
                'is_active' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('products', [
            'name' => 'Homemade Longganisa',
            'sku' => 'LON-001',
        ]);
    }

    public function test_staff_cannot_open_or_create_products(): void
    {
        $staff = User::factory()->staff()->create();

        $this->actingAs($staff)->get('/admin/products')->assertForbidden();
        $this->actingAs($staff)->get('/admin/products/create')->assertForbidden();
    }

    public function test_customer_cannot_open_inventory_resources(): void
    {
        $customer = User::factory()->customer()->create();

        $this->actingAs($customer)->get('/admin/products')->assertRedirect('/portal');
        $this->actingAs($customer)->get('/admin/product-batches')->assertRedirect('/portal');
    }

    public function test_batch_list_is_sorted_by_earliest_expiration_with_status_badges(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $expired = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-OLD',
            'expiration_date' => now()->subDay()->toDateString(),
        ]);
        $expiringSoon = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-NEXT',
            'expiration_date' => now()->addDays(2)->toDateString(),
        ]);
        $active = ProductBatch::factory()->for($product)->create([
            'batch_code' => 'BATCH-LATER',
            'expiration_date' => now()->addDays(10)->toDateString(),
        ]);

        $this->actingAs($admin);

        Livewire::test(ListProductBatches::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$expired, $expiringSoon, $active], inOrder: true)
            ->assertTableColumnStateSet('status', 'Expired', $expired)
            ->assertTableColumnStateSet('status', 'Expiring Soon', $expiringSoon)
            ->assertTableColumnStateSet('status', 'Active', $active)
            ->assertTableColumnStateNotSet('status', 'Depleted', $active);
    }

    public function test_admin_can_create_a_batch(): void
    {
        $admin = User::factory()->admin()->create();
        $product = Product::factory()->create();

        $this->actingAs($admin);

        Livewire::test(CreateProductBatch::class)
            ->fillForm([
                'product_id' => $product->id,
                'batch_code' => 'BATCH-20261222-01',
                'initial_quantity' => 120,
                'remaining_quantity' => 120,
                'production_date' => '2026-12-22',
                'expiration_date' => '2026-12-28',
            ])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('product_batches', [
            'product_id' => $product->id,
            'batch_code' => 'BATCH-20261222-01',
        ]);
    }

    public function test_staff_can_view_batches_but_cannot_create_or_edit_them(): void
    {
        $staff = User::factory()->staff()->create();
        $batch = ProductBatch::factory()->create();

        $this->actingAs($staff);

        Livewire::test(ListProductBatches::class)
            ->assertOk()
            ->assertCanSeeTableRecords([$batch]);

        $this->get('/admin/product-batches/create')->assertForbidden();
        $this->get("/admin/product-batches/{$batch->id}/edit")->assertForbidden();

        $this->assertTrue($staff->can('view', $batch));
        $this->assertFalse($staff->can('update', $batch));
        $this->assertFalse($staff->can('delete', $batch));
    }

    public function test_admin_can_edit_a_batch_expiration_date(): void
    {
        $admin = User::factory()->admin()->create();
        $batch = ProductBatch::factory()->create(['expiration_date' => '2026-12-30']);

        $this->actingAs($admin);

        $this->get("/admin/product-batches/{$batch->id}/edit")->assertOk();
        $this->assertTrue($admin->can('update', $batch));
    }
}
