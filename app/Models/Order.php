<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    public const PLACED = 'placed';
    public const PREPARING = 'preparing';
    public const OUT_FOR_DELIVERY = 'out_for_delivery';
    public const DELIVERED = 'delivered';
    public const CANCELLED = 'cancelled';

    /** Ordered flow of a normal order. */
    public const FLOW = [self::PLACED, self::PREPARING, self::OUT_FOR_DELIVERY, self::DELIVERED];

    public const LABELS = [
        self::PLACED => 'Placed',
        self::PREPARING => 'Preparing',
        self::OUT_FOR_DELIVERY => 'Out for delivery',
        self::DELIVERED => 'Delivered',
        self::CANCELLED => 'Cancelled',
    ];

    protected $fillable = [
        'number', 'status', 'subtotal', 'delivery_fee', 'total', 'payment_method',
        'delivery_address', 'phone', 'notes', 'placed_at', 'preparing_at',
        'out_for_delivery_at', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'delivery_fee' => 'decimal:2',
            'total' => 'decimal:2',
            'placed_at' => 'datetime',
            'preparing_at' => 'datetime',
            'out_for_delivery_at' => 'datetime',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function statusLabel(): string
    {
        return self::LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function nextStatus(): ?string
    {
        $i = array_search($this->status, self::FLOW, true);

        return ($i === false || $i === count(self::FLOW) - 1) ? null : self::FLOW[$i + 1];
    }

    public function isFinal(): bool
    {
        return in_array($this->status, [self::DELIVERED, self::CANCELLED], true);
    }

    public function isCancellableByOwner(): bool
    {
        return in_array($this->status, [self::PLACED, self::PREPARING], true);
    }

    public function isCancellableByCustomer(): bool
    {
        return $this->status === self::PLACED;
    }

    /** Move to a new status and stamp the matching timestamp column. */
    public function transitionTo(string $status): void
    {
        $this->status = $status;
        $this->{$status.'_at'} = now();
        $this->save();
    }

    /** Timestamps for the tracker, keyed by step. */
    public function stepTimes(): array
    {
        return [
            self::PLACED => $this->placed_at,
            self::PREPARING => $this->preparing_at,
            self::OUT_FOR_DELIVERY => $this->out_for_delivery_at,
            self::DELIVERED => $this->delivered_at,
        ];
    }

    public function estimatedArrival()
    {
        if ($this->isFinal()) {
            return null;
        }

        return $this->placed_at?->copy()->addMinutes($this->restaurant->delivery_time ?? 30);
    }
}
