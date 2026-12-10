<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Restaurant;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Collection;

/**
 * Session-backed shopping cart. A cart only ever holds items from ONE restaurant.
 * Prices are never stored here: they are always re-read from the database.
 */
class Cart
{
    public const MAX_QTY = 20;

    private const KEY = 'cart';

    private ?Collection $resolved = null;

    public function __construct(private Session $session)
    {
    }

    private function data(): array
    {
        return $this->session->get(self::KEY, ['restaurant_id' => null, 'items' => []]);
    }

    private function save(array $data): void
    {
        $this->resolved = null;
        if (empty($data['items'])) {
            $this->session->forget(self::KEY);

            return;
        }
        $this->session->put(self::KEY, $data);
    }

    public function restaurantId(): ?int
    {
        return $this->data()['restaurant_id'];
    }

    public function isEmpty(): bool
    {
        return empty($this->data()['items']);
    }

    /** Number of units in the cart (for the navbar badge). */
    public function count(): int
    {
        return (int) array_sum($this->data()['items']);
    }

    public function quantityOf(MenuItem $item): int
    {
        return $this->data()['items'][$item->id] ?? 0;
    }

    public function conflictsWith(MenuItem $item): bool
    {
        return ! $this->isEmpty() && $this->restaurantId() !== (int) $item->restaurant_id;
    }

    public function add(MenuItem $item, int $quantity = 1): void
    {
        $data = $this->data();
        if ($this->conflictsWith($item)) {
            throw new \LogicException('Cart already contains items from another restaurant.');
        }
        $data['restaurant_id'] = (int) $item->restaurant_id;
        $data['items'][$item->id] = min(self::MAX_QTY, ($data['items'][$item->id] ?? 0) + $quantity);
        $this->save($data);
    }

    public function setQuantity(MenuItem $item, int $quantity): void
    {
        $data = $this->data();
        if (! isset($data['items'][$item->id])) {
            return;
        }
        if ($quantity <= 0) {
            unset($data['items'][$item->id]);
        } else {
            $data['items'][$item->id] = min(self::MAX_QTY, $quantity);
        }
        $this->save($data);
    }

    public function remove(MenuItem $item): void
    {
        $this->setQuantity($item, 0);
    }

    public function clear(): void
    {
        $this->save(['restaurant_id' => null, 'items' => []]);
    }

    public function restaurant(): ?Restaurant
    {
        return $this->restaurantId() ? Restaurant::find($this->restaurantId()) : null;
    }

    /**
     * Cart lines with fresh DB data (single query, no N+1).
     * Each line: ['item' => MenuItem, 'quantity' => int, 'line_total' => float].
     */
    public function lines(): Collection
    {
        if ($this->resolved) {
            return $this->resolved;
        }

        $items = $this->data()['items'];
        if (! $items) {
            return $this->resolved = collect();
        }

        $models = MenuItem::whereIn('id', array_keys($items))->get()->keyBy('id');

        return $this->resolved = collect($items)
            ->map(function ($qty, $id) use ($models) {
                $item = $models->get($id);

                return $item ? [
                    'item' => $item,
                    'quantity' => (int) $qty,
                    'line_total' => round((float) $item->price * $qty, 2),
                ] : null;
            })
            ->filter()
            ->values();
    }

    public function subtotal(): float
    {
        return round($this->lines()->sum('line_total'), 2);
    }
}
