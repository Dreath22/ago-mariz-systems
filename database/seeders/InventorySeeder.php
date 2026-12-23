<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Database\Seeder;

class InventorySeeder extends Seeder
{
    /**
     * Seed the four homemade products with sample dated batches.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Homemade Pork Longganisa', 'sku' => 'LON-001', 'selling_price' => 240.00],
            ['name' => 'Sweet Pork Tocino', 'sku' => 'TOC-001', 'selling_price' => 265.00],
            ['name' => 'Beef Tapa', 'sku' => 'TAP-001', 'selling_price' => 330.00],
            ['name' => 'Pork Siomai', 'sku' => 'SIO-001', 'selling_price' => 180.00],
        ];

        foreach ($products as $productData) {
            $product = Product::updateOrCreate(
                ['sku' => $productData['sku']],
                [
                    'name' => $productData['name'],
                    'unit' => 'kg',
                    'selling_price' => $productData['selling_price'],
                    'min_order_quantity' => 1.00,
                    'expiry_warning_days' => 3,
                    'is_active' => true,
                ],
            );

            $batches = [
                ['suffix' => '01', 'days' => 10, 'remaining' => 120.00],
                ['suffix' => '02', 'days' => 2, 'remaining' => 45.00],
                ['suffix' => '03', 'days' => 5, 'remaining' => 0.00],
                ['suffix' => '04', 'days' => -1, 'remaining' => 15.00],
            ];

            foreach ($batches as $batch) {
                $expirationDate = now()->addDays($batch['days']);

                ProductBatch::updateOrCreate(
                    ['batch_code' => 'BATCH-'.$expirationDate->format('Ymd').'-'.$product->sku.'-'.$batch['suffix']],
                    [
                        'product_id' => $product->id,
                        'initial_quantity' => 120.00,
                        'remaining_quantity' => $batch['remaining'],
                        'production_date' => $expirationDate->copy()->subDays(7)->toDateString(),
                        'expiration_date' => $expirationDate->toDateString(),
                    ],
                );
            }
        }
    }
}
