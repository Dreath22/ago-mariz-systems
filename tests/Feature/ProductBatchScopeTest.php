<?php

namespace Tests\Feature;

use App\Enums\BatchStatus;
use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductBatchScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo('2026-12-22 10:00:00');
    }

    public function test_eligible_for_date_excludes_expired_and_depleted_batches(): void
    {
        $product = Product::factory()->create();

        $eligible = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-23',
            'remaining_quantity' => 25,
        ]);
        $expiringOnTargetDate = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-22',
            'remaining_quantity' => 25,
        ]);
        $alreadyExpired = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-21',
            'remaining_quantity' => 25,
        ]);
        $depleted = ProductBatch::factory()->for($product)->create([
            'expiration_date' => '2026-12-30',
            'remaining_quantity' => 0,
        ]);

        $ids = ProductBatch::query()
            ->eligibleForDate('2026-12-22')
            ->pluck('id');

        $this->assertTrue($ids->contains($eligible->id));
        $this->assertFalse($ids->contains($expiringOnTargetDate->id));
        $this->assertFalse($ids->contains($alreadyExpired->id));
        $this->assertFalse($ids->contains($depleted->id));
    }

    public function test_expiring_soon_boundary_follows_each_products_expiry_warning_days(): void
    {
        $threeDayProduct = Product::factory()->create(['expiry_warning_days' => 3]);
        $fiveDayProduct = Product::factory()->create(['expiry_warning_days' => 5]);

        $insideThreeDays = ProductBatch::factory()->for($threeDayProduct)->expiringIn(3)->create();
        $outsideThreeDays = ProductBatch::factory()->for($threeDayProduct)->expiringIn(4)->create();

        $insideFiveDays = ProductBatch::factory()->for($fiveDayProduct)->expiringIn(5)->create();
        $outsideFiveDays = ProductBatch::factory()->for($fiveDayProduct)->expiringIn(6)->create();

        $expired = ProductBatch::factory()->for($threeDayProduct)->expiringIn(0)->create();
        $depleted = ProductBatch::factory()->for($threeDayProduct)->expiringIn(1)->depleted()->create();

        $ids = ProductBatch::query()->expiringSoon()->pluck('id');

        $this->assertTrue($ids->contains($insideThreeDays->id));
        $this->assertFalse($ids->contains($outsideThreeDays->id));
        $this->assertTrue($ids->contains($insideFiveDays->id));
        $this->assertFalse($ids->contains($outsideFiveDays->id));
        $this->assertFalse($ids->contains($expired->id));
        $this->assertFalse($ids->contains($depleted->id));
    }

    public function test_expired_scope_includes_batches_expiring_today_or_earlier(): void
    {
        $product = Product::factory()->create();

        $yesterday = ProductBatch::factory()->for($product)->create(['expiration_date' => '2026-12-21']);
        $today = ProductBatch::factory()->for($product)->create(['expiration_date' => '2026-12-22']);
        $tomorrow = ProductBatch::factory()->for($product)->create(['expiration_date' => '2026-12-23']);

        $ids = ProductBatch::query()->expired()->pluck('id');

        $this->assertTrue($ids->contains($yesterday->id));
        $this->assertTrue($ids->contains($today->id));
        $this->assertFalse($ids->contains($tomorrow->id));
    }

    public function test_batch_status_reports_active_expiring_soon_expired_and_depleted(): void
    {
        $product = Product::factory()->create(['expiry_warning_days' => 3]);

        $active = ProductBatch::factory()->for($product)->expiringIn(4)->create();
        $expiringSoon = ProductBatch::factory()->for($product)->expiringIn(3)->create();
        $expired = ProductBatch::factory()->for($product)->expiringIn(0)->create();
        $depleted = ProductBatch::factory()->for($product)->expiringIn(5)->depleted()->create();

        $this->assertSame(BatchStatus::Active, $active->status());
        $this->assertSame(BatchStatus::ExpiringSoon, $expiringSoon->status());
        $this->assertSame(BatchStatus::Expired, $expired->status());
        $this->assertSame(BatchStatus::Depleted, $depleted->status());

        $this->assertSame('Expiring Soon', $expiringSoon->status()->label());
        $this->assertSame('danger', $expired->status()->color());
    }
}
