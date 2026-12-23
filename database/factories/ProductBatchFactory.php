<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ProductBatch>
 */
class ProductBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'batch_code' => strtoupper(fake()->unique()->bothify('BATCH-####-??')),
            'initial_quantity' => 100.00,
            'remaining_quantity' => 100.00,
            'production_date' => now()->subDay()->toDateString(),
            'expiration_date' => now()->addDays(10)->toDateString(),
        ];
    }

    /**
     * Indicate that the batch is already expired.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes): array => [
            'production_date' => now()->subDays(10)->toDateString(),
            'expiration_date' => now()->subDay()->toDateString(),
        ]);
    }

    /**
     * Indicate that the batch expires in the given number of days.
     */
    public function expiringIn(int $days): static
    {
        return $this->state(fn (array $attributes): array => [
            'production_date' => now()->subDays(2)->toDateString(),
            'expiration_date' => now()->addDays($days)->toDateString(),
        ]);
    }

    /**
     * Indicate that the batch has no stock left.
     */
    public function depleted(): static
    {
        return $this->state(fn (array $attributes): array => [
            'remaining_quantity' => 0,
        ]);
    }
}
