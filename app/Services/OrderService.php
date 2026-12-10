<?php

namespace App\Services;

use App\Models\MenuItem;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Place an order from the cart inside a single transaction.
     * Prices, availability and restaurant state are re-validated against the database
     * (never trusted from the client or the session).
     *
     * @param  array{delivery_address:string, phone:string, notes?:?string, payment_method:string}  $data
     *
     * @throws ValidationException
     */
    public function place(User $user, Cart $cart, array $data): Order
    {
        return DB::transaction(function () use ($user, $cart, $data) {
            $requested = $cart->lines()->mapWithKeys(fn ($l) => [$l['item']->id => $l['quantity']]);

            if ($requested->isEmpty() || ! $cart->restaurantId()) {
                throw ValidationException::withMessages(['cart' => 'Your cart is empty.']);
            }

            // Lock the rows we are about to read so price/availability can't change mid-order.
            $restaurant = Restaurant::whereKey($cart->restaurantId())->lockForUpdate()->first();
            $menuItems = MenuItem::whereIn('id', $requested->keys())->lockForUpdate()->get()->keyBy('id');

            if (! $restaurant || ! $restaurant->is_active) {
                throw ValidationException::withMessages(['cart' => 'This restaurant is not available right now.']);
            }
            if (! $restaurant->isOpenNow()) {
                throw ValidationException::withMessages(['cart' => "{$restaurant->name} is closed right now (open {$restaurant->hoursLabel()})."]);
            }

            $subtotal = 0;
            $lines = [];
            foreach ($requested as $id => $qty) {
                $item = $menuItems->get($id);
                if (! $item || (int) $item->restaurant_id !== (int) $restaurant->id || ! $item->is_available) {
                    throw ValidationException::withMessages([
                        'cart' => ($item?->name ?? 'An item').' is no longer available. Please update your cart.',
                    ]);
                }
                $lineTotal = round((float) $item->price * $qty, 2);
                $subtotal += $lineTotal;
                $lines[] = [
                    'menu_item_id' => $item->id,
                    'name' => $item->name,
                    'price' => $item->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            if ($subtotal < (float) $restaurant->min_order) {
                throw ValidationException::withMessages([
                    'cart' => 'The minimum order for '.$restaurant->name.' is $'.number_format((float) $restaurant->min_order, 2).'.',
                ]);
            }

            $fee = (float) $restaurant->delivery_fee;

            $order = new Order([
                'number' => $this->generateNumber(),
                'status' => Order::PLACED,
                'subtotal' => round($subtotal, 2),
                'delivery_fee' => $fee,
                'total' => round($subtotal + $fee, 2),
                'payment_method' => 'cod',
                'delivery_address' => $data['delivery_address'],
                'phone' => $data['phone'],
                'notes' => $data['notes'] ?? null,
                'placed_at' => now(),
            ]);
            $order->user_id = $user->id;
            $order->restaurant_id = $restaurant->id;
            $order->save();
            $order->items()->createMany($lines);

            $cart->clear();

            return $order;
        });
    }

    private function generateNumber(): string
    {
        do {
            $number = 'FD-'.random_int(100000, 999999);
        } while (Order::where('number', $number)->exists());

        return $number;
    }
}
