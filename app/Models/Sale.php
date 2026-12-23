<?php

namespace App\Models;

use App\Enums\OrderSource;
use App\Enums\SaleStatus;
use Database\Factories\SaleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sale extends Model
{
    /** @use HasFactory<SaleFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'reference_no',
        'customer_id',
        'customer_name',
        'processed_by',
        'order_source',
        'status',
        'scheduled_date',
        'cancellation_reason',
        'notes',
        'total_amount',
        'completed_at',
        'cancelled_at',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'order_source' => OrderSource::class,
            'status' => SaleStatus::class,
            'scheduled_date' => 'date',
            'total_amount' => 'decimal:2',
            'completed_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    /**
     * The registered grocery customer, when the order is linked to one.
     *
     * @return BelongsTo<User, $this>
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * The staff member or admin who encoded or fulfilled the sale.
     *
     * @return BelongsTo<User, $this>
     */
    public function processor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * The ordered line items.
     *
     * @return HasMany<SaleItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    /**
     * Display name of the buyer: the store name for registered customers.
     */
    public function buyerName(): string
    {
        return $this->customer?->business_name
            ?: $this->customer?->name
            ?: $this->customer_name
            ?: 'Walk-in Customer';
    }
}
