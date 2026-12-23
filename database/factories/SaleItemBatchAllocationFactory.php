<?php

namespace Database\Factories;

use App\Models\ProductBatch;
use App\Models\SaleItem;
use App\Models\SaleItemBatchAllocation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SaleItemBatchAllocation>
 */
class SaleItemBatchAllocationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'sale_item_id' => SaleItem::factory(),
            'product_batch_id' => ProductBatch::factory(),
            'quantity_deducted' => 10.00,
        ];
    }
}
