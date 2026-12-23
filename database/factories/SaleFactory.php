<?php

namespace Database\Factories;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Sale>
 */
class SaleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'reference_no' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(fake()->unique()->numerify('####')),
            'customer_id' => User::factory()->customer(),
            'customer_name' => null,
            'processed_by' => null,
            'order_source' => OrderSource::CustomerPortal,
            'status' => SaleStatus::Pending,
            'scheduled_date' => now()->addDay()->toDateString(),
            'total_amount' => 0,
        ];
    }

    /**
     * Indicate that the sale was fulfilled.
     */
    public function completed(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => SaleStatus::Completed,
            'completed_at' => now(),
        ]);
    }

    /**
     * Indicate that the sale was cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => SaleStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Cancelled',
        ]);
    }
}
