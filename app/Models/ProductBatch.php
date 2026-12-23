<?php

namespace App\Models;

use App\Enums\BatchStatus;
use Carbon\Carbon;
use Carbon\CarbonInterface;
use Database\Factories\ProductBatchFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductBatch extends Model
{
    /** @use HasFactory<ProductBatchFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'product_id',
        'batch_code',
        'initial_quantity',
        'remaining_quantity',
        'production_date',
        'expiration_date',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'initial_quantity' => 'decimal:2',
            'remaining_quantity' => 'decimal:2',
            'production_date' => 'date',
            'expiration_date' => 'date',
        ];
    }

    /**
     * The product this batch belongs to.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Batches that can still be sold for a target date: not expired and not empty.
     *
     * @param  Builder<ProductBatch>  $query
     * @return Builder<ProductBatch>
     */
    public function scopeEligibleForDate(Builder $query, CarbonInterface|string $date): Builder
    {
        $targetDate = $date instanceof CarbonInterface ? $date : Carbon::parse($date);

        return $query
            ->whereDate('expiration_date', '>', $targetDate->toDateString())
            ->where('remaining_quantity', '>', 0);
    }

    /**
     * Active batches inside their product's expiry warning window.
     *
     * @param  Builder<ProductBatch>  $query
     * @return Builder<ProductBatch>
     */
    public function scopeExpiringSoon(Builder $query): Builder
    {
        $today = Carbon::today();

        return $query
            ->whereDate('product_batches.expiration_date', '>', $today->toDateString())
            ->where('product_batches.remaining_quantity', '>', 0)
            ->where(function (Builder $query) use ($today): void {
                $warningDaysOptions = Product::query()
                    ->distinct()
                    ->pluck('expiry_warning_days');

                if ($warningDaysOptions->isEmpty()) {
                    $query->whereRaw('1 = 0');

                    return;
                }

                foreach ($warningDaysOptions as $warningDays) {
                    $cutoff = $today->copy()->addDays((int) $warningDays)->toDateString();

                    $query->orWhere(function (Builder $query) use ($cutoff, $warningDays): void {
                        $query->whereIn(
                            'product_batches.product_id',
                            Product::query()
                                ->where('expiry_warning_days', $warningDays)
                                ->select('id'),
                        )->whereDate('product_batches.expiration_date', '<=', $cutoff);
                    });
                }
            });
    }

    /**
     * Batches past their expiration date.
     *
     * @param  Builder<ProductBatch>  $query
     * @return Builder<ProductBatch>
     */
    public function scopeExpired(Builder $query): Builder
    {
        return $query->whereDate('expiration_date', '<=', Carbon::today()->toDateString());
    }

    /**
     * Active, Expiring Soon, Expired, or Depleted, based on dates and quantities.
     */
    public function status(): BatchStatus
    {
        $today = Carbon::today();

        if ($this->expiration_date->lessThanOrEqualTo($today)) {
            return BatchStatus::Expired;
        }

        if ((float) $this->remaining_quantity <= 0) {
            return BatchStatus::Depleted;
        }

        $warningDays = $this->product?->expiry_warning_days ?? 3;

        if ($this->expiration_date->lessThanOrEqualTo($today->copy()->addDays((int) $warningDays))) {
            return BatchStatus::ExpiringSoon;
        }

        return BatchStatus::Active;
    }
}
