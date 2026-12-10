<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Restaurant extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'cuisine', 'description', 'address', 'phone', 'image',
        'delivery_fee', 'min_order', 'delivery_time', 'opens_at', 'closes_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_fee' => 'decimal:2',
            'min_order' => 'decimal:2',
            'delivery_time' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Restaurant $restaurant) {
            if (! $restaurant->slug) {
                $base = Str::slug($restaurant->name) ?: 'restaurant';
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $restaurant->slug = $slug;
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class)->orderBy('sort_order')->orderBy('id');
    }

    public function menuItems(): HasMany
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function isOpenNow(?Carbon $at = null): bool
    {
        if (! $this->is_active) {
            return false;
        }

        $at ??= now();
        $time = $at->format('H:i:s');
        $opens = $this->normalizeTime($this->opens_at);
        $closes = $this->normalizeTime($this->closes_at);

        if ($opens === $closes) {
            return true; // 24h
        }

        return $opens < $closes
            ? ($time >= $opens && $time < $closes)
            : ($time >= $opens || $time < $closes); // overnight hours
    }

    public function hoursLabel(): string
    {
        return Carbon::createFromFormat('H:i:s', $this->normalizeTime($this->opens_at))->format('g:i A')
            .' – '.Carbon::createFromFormat('H:i:s', $this->normalizeTime($this->closes_at))->format('g:i A');
    }

    private function normalizeTime(?string $value): string
    {
        $value = (string) $value;

        return strlen($value) === 5 ? $value.':00' : $value;
    }

    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn () => static::resolveImage($this->image));
    }

    public static function resolveImage(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        return str_starts_with($path, 'images/') ? asset($path) : Storage::disk('public')->url($path);
    }

    /** Average rating from withAvg('reviews', 'rating') or null. */
    public function rating(): ?float
    {
        $avg = $this->reviews_avg_rating ?? null;

        return $avg !== null ? round((float) $avg, 1) : null;
    }
}
